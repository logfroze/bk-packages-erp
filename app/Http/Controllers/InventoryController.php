<?php

namespace App\Http\Controllers;

use App\Models\CartonProduct;
use App\Models\PaperReel;
use App\Models\Party;
use App\Models\PrintedTopSheet;
use App\Models\RawMaterial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->get('tab', 'cartons');

        // Cached lookup data to eliminate roundtrip latency from Singapore DB
        $cartons = Cache::remember('all_cartons_with_client', 60, fn() => CartonProduct::with('client')->orderBy('box_title')->get());
        $cartonsByParty = $cartons->groupBy(fn($c) => $c->client?->name ?? 'Unassigned Client');

        $rawMaterials = Cache::remember('all_raw_materials', 60, fn() => RawMaterial::orderBy('name')->get());
        $paperReels = PaperReel::with(['rawMaterial', 'supplier'])->latest('id')->get();
        $inStockReels = $paperReels->filter(fn($r) => in_array($r->status, ['IN_STOCK', 'AVAILABLE']) && (float)$r->remaining_weight_kg > 0);
        $totalReelsKg = $inStockReels->sum('remaining_weight_kg');
        $reelsByDeckle = $inStockReels->groupBy(fn($r) => (string) ($r->deckle_size_inches ?: '33.0'));

        // Build Excel-style Reels Stock Matrix grouped by Quality -> Size
        $reelsMatrix = [];
        foreach (PaperReel::availablePaperGrades() as $gradeKey => $gradeLabel) {
            $gradeReels = $inStockReels->where('paper_grade', $gradeKey);
            $sizeRows = $gradeReels->groupBy(fn($r) => number_format((float)$r->deckle_size_inches, 2))
                ->sortKeysUsing(fn($a, $b) => (float)$a <=> (float)$b)
                ->map(function ($group, $sizeKey) {
                    $cleanSize = rtrim(rtrim($sizeKey, '0'), '.');
                    return [
                        'size_label' => $cleanSize . '"',
                        'size_num' => (float)$sizeKey,
                        'qty' => $group->count(),
                        'reels' => $group->values(),
                        'total_weight' => $group->sum('remaining_weight_kg'),
                    ];
                })->values();

            $reelsMatrix[$gradeKey] = [
                'label' => $gradeLabel,
                'rows' => $sizeRows,
                'total_qty' => $gradeReels->count(),
                'total_weight' => $gradeReels->sum('remaining_weight_kg'),
            ];
        }

        $printedTopSheets = PrintedTopSheet::with(['cartonProduct', 'supplier'])->orderBy('item_name')->get();
        $totalTopSheetsPieces = $printedTopSheets->sum('stock_pieces');

        $customers = Cache::remember('customers_sorted', 60, fn() => Party::where('type', 'CUSTOMER')->orderBy('name')->get());
        $suppliers = Cache::remember('suppliers_sorted', 60, fn() => Party::where('type', 'SUPPLIER')->orWhere('classification', 'PAPER_MILL')->orderBy('name')->get());

        $deckleSizes = PaperReel::availableDeckleSizes();
        $paperGrades = PaperReel::availablePaperGrades();
        $sourcingCities = ['Faisalabad', 'Multan', 'Lahore', 'Rahim Yar Khan', 'Jumber', 'Okara'];

        return view('inventory.index', compact(
            'tab',
            'cartons',
            'cartonsByParty',
            'rawMaterials',
            'paperReels',
            'inStockReels',
            'totalReelsKg',
            'reelsByDeckle',
            'reelsMatrix',
            'printedTopSheets',
            'totalTopSheetsPieces',
            'customers',
            'suppliers',
            'deckleSizes',
            'paperGrades',
            'sourcingCities'
        ));
    }

    private function resolveRawMaterialId(?int $requestedId, string $paperGrade): int
    {
        if ($requestedId) {
            return $requestedId;
        }
        $keyword = match ($paperGrade) {
            'SUPER_FLUTING' => 'Fluting',
            'CMP_ULTRA' => 'CMP',
            default => 'Testliner',
        };
        $rm = RawMaterial::where('name', 'ILIKE', "%{$keyword}%")->first() ?? RawMaterial::first();
        if (!$rm) {
            $rm = RawMaterial::create([
                'name' => 'Kraft & Fluting Paper Reels',
                'unit' => 'KG',
                'total_stock_qty' => 0,
            ]);
        }
        return $rm->id;
    }

    public function storeReel(Request $request): RedirectResponse
    {
        if ($request->has('supplier_id') && empty($request->input('supplier_id'))) {
            $request->merge(['supplier_id' => null]);
        }
        if ($request->has('raw_material_id') && empty($request->input('raw_material_id'))) {
            $request->merge(['raw_material_id' => null]);
        }

        $validated = $request->validate([
            'reel_number' => 'nullable|string|max:60|unique:paper_reels,reel_number',
            'raw_material_id' => 'nullable|exists:raw_materials,id',
            'supplier_id' => 'nullable|exists:parties,id',
            'supplier_name' => 'nullable|string|max:150',
            'supplier_city' => 'nullable|string|max:100',
            'vehicle_number' => 'nullable|string|max:50',
            'received_date' => 'nullable|date',
            'paper_grade' => 'required|string|in:TESTLINER,SUPER_FLUTING,CMP_ULTRA',
            'deckle_size_inches' => 'required|numeric|min:5|max:60',
            'initial_weight_kg' => 'required|numeric|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        $grade = $validated['paper_grade'];
        $rawMaterialId = $this->resolveRawMaterialId(
            !empty($validated['raw_material_id']) ? (int) $validated['raw_material_id'] : null,
            $grade
        );

        $reelNum = !empty($validated['reel_number'])
            ? strtoupper(trim($validated['reel_number']))
            : $this->generateUniqueReelNumber($grade, (float)$validated['deckle_size_inches']);

        DB::transaction(function () use ($validated, $rawMaterialId, $reelNum, $grade) {
            PaperReel::create([
                'reel_number' => $reelNum,
                'raw_material_id' => $rawMaterialId,
                'supplier_id' => !empty($validated['supplier_id']) ? (int) $validated['supplier_id'] : null,
                'supplier_name' => !empty($validated['supplier_name']) ? trim($validated['supplier_name']) : null,
                'supplier_city' => !empty($validated['supplier_city']) ? trim($validated['supplier_city']) : null,
                'vehicle_number' => !empty($validated['vehicle_number']) ? strtoupper(trim($validated['vehicle_number'])) : null,
                'paper_grade' => $grade,
                'deckle_size_inches' => (float) $validated['deckle_size_inches'],
                'initial_weight_kg' => (float) $validated['initial_weight_kg'],
                'remaining_weight_kg' => (float) $validated['initial_weight_kg'],
                'received_date' => !empty($validated['received_date']) ? $validated['received_date'] : now()->toDateString(),
                'status' => 'IN_STOCK',
                'notes' => $validated['notes'] ?? null,
            ]);

            RawMaterial::where('id', $rawMaterialId)
                ->increment('total_stock_qty', (float) $validated['initial_weight_kg']);
        });

        $redirectRoute = $request->input('redirect_to') === 'corrugations'
            ? redirect()->route('production.corrugations')
            : redirect()->route('inventory.index', ['tab' => 'reels']);

        return $redirectRoute->with('success', "Paper Reel {$reelNum} ({$validated['initial_weight_kg']} KG) added to Reels Stock.");
    }

    public function storeReelBatch(Request $request): RedirectResponse
    {
        if ($request->has('supplier_id') && empty($request->input('supplier_id'))) {
            $request->merge(['supplier_id' => null]);
        }

        $validated = $request->validate([
            'supplier_id' => 'nullable|exists:parties,id',
            'supplier_name' => 'nullable|string|max:150',
            'supplier_city' => 'nullable|string|max:100',
            'vehicle_number' => 'nullable|string|max:50',
            'received_date' => 'nullable|date',
            'notes' => 'nullable|string|max:500',
            'reels' => 'required|array|min:1',
            'reels.*.paper_grade' => 'required|string|in:TESTLINER,SUPER_FLUTING,CMP_ULTRA',
            'reels.*.deckle_size_inches' => 'required|numeric|min:5|max:60',
            'reels.*.weight_kg' => 'required|numeric|min:1',
            'reels.*.reel_number' => 'nullable|string|max:60',
        ]);

        $count = 0;
        $totalKg = 0;

        DB::transaction(function () use ($validated, &$count, &$totalKg) {
            foreach ($validated['reels'] as $item) {
                $grade = $item['paper_grade'];
                $size = (float) $item['deckle_size_inches'];
                $weight = (float) $item['weight_kg'];
                $rawMaterialId = $this->resolveRawMaterialId(null, $grade);

                $reelNum = !empty($item['reel_number'])
                    ? strtoupper(trim($item['reel_number']))
                    : $this->generateUniqueReelNumber($grade, $size);

                // Ensure uniqueness if user entered duplicate or rapid batch
                while (PaperReel::where('reel_number', $reelNum)->exists()) {
                    $reelNum = $this->generateUniqueReelNumber($grade, $size);
                }

                PaperReel::create([
                    'reel_number' => $reelNum,
                    'raw_material_id' => $rawMaterialId,
                    'supplier_id' => !empty($validated['supplier_id']) ? (int) $validated['supplier_id'] : null,
                    'supplier_name' => !empty($validated['supplier_name']) ? trim($validated['supplier_name']) : null,
                    'supplier_city' => !empty($validated['supplier_city']) ? trim($validated['supplier_city']) : null,
                    'vehicle_number' => !empty($validated['vehicle_number']) ? strtoupper(trim($validated['vehicle_number'])) : null,
                    'paper_grade' => $grade,
                    'deckle_size_inches' => $size,
                    'initial_weight_kg' => $weight,
                    'remaining_weight_kg' => $weight,
                    'received_date' => !empty($validated['received_date']) ? $validated['received_date'] : now()->toDateString(),
                    'status' => 'IN_STOCK',
                    'notes' => $validated['notes'] ?? null,
                ]);

                RawMaterial::where('id', $rawMaterialId)->increment('total_stock_qty', $weight);
                $count++;
                $totalKg += $weight;
            }
        });

        $veh = !empty($validated['vehicle_number']) ? ' (Truck ' . strtoupper(trim($validated['vehicle_number'])) . ')' : '';
        $redirectRoute = $request->input('redirect_to') === 'corrugations'
            ? redirect()->route('production.corrugations')
            : redirect()->route('inventory.index', ['tab' => 'reels']);

        return $redirectRoute->with('success', "{$count} Reels ({$totalKg} KG){$veh} added to Reels Stock.");
    }

    private function generateUniqueReelNumber(string $grade, float $size): string
    {
        $prefix = match ($grade) {
            'SUPER_FLUTING' => 'SF',
            'CMP_ULTRA' => 'CMP',
            default => 'TL',
        };
        $sizeTag = str_replace('.', '', rtrim(rtrim(number_format($size, 1), '0'), '.'));
        return $prefix . '-' . $sizeTag . '-' . strtoupper(substr(uniqid(), -5));
    }

    public function updateReel(Request $request, PaperReel $reel): RedirectResponse
    {
        if ($request->has('supplier_id') && empty($request->input('supplier_id'))) {
            $request->merge(['supplier_id' => null]);
        }
        if ($request->has('raw_material_id') && empty($request->input('raw_material_id'))) {
            $request->merge(['raw_material_id' => null]);
        }

        $validated = $request->validate([
            'reel_number' => 'required|string|unique:paper_reels,reel_number,' . $reel->id,
            'raw_material_id' => 'nullable|exists:raw_materials,id',
            'supplier_id' => 'nullable|exists:parties,id',
            'supplier_name' => 'nullable|string|max:150',
            'supplier_city' => 'nullable|string|max:100',
            'vehicle_number' => 'nullable|string|max:50',
            'received_date' => 'nullable|date',
            'paper_grade' => 'nullable|string',
            'deckle_size_inches' => 'nullable|numeric|min:5|max:60',
            'initial_weight_kg' => 'required|numeric|min:1',
            'remaining_weight_kg' => 'required|numeric|min:0',
            'status' => 'required|string',
        ]);

        $rawMaterialId = $this->resolveRawMaterialId(
            !empty($validated['raw_material_id']) ? (int) $validated['raw_material_id'] : $reel->raw_material_id,
            $validated['paper_grade'] ?? $reel->paper_grade
        );
        $diff = (float)$validated['remaining_weight_kg'] - (float)$reel->remaining_weight_kg;

        DB::transaction(function () use ($reel, $validated, $diff, $rawMaterialId) {
            $reel->update([
                'reel_number' => strtoupper(trim($validated['reel_number'])),
                'raw_material_id' => $rawMaterialId,
                'supplier_id' => !empty($validated['supplier_id']) ? (int) $validated['supplier_id'] : null,
                'supplier_name' => isset($validated['supplier_name']) ? trim($validated['supplier_name']) : $reel->supplier_name,
                'supplier_city' => isset($validated['supplier_city']) ? trim($validated['supplier_city']) : $reel->supplier_city,
                'vehicle_number' => isset($validated['vehicle_number']) ? strtoupper(trim($validated['vehicle_number'])) : $reel->vehicle_number,
                'received_date' => !empty($validated['received_date']) ? $validated['received_date'] : $reel->received_date,
                'paper_grade' => $validated['paper_grade'] ?? $reel->paper_grade,
                'deckle_size_inches' => $validated['deckle_size_inches'] ?? $reel->deckle_size_inches,
                'initial_weight_kg' => $validated['initial_weight_kg'],
                'remaining_weight_kg' => $validated['remaining_weight_kg'],
                'status' => $validated['status'],
            ]);

            if ($diff != 0) {
                RawMaterial::where('id', $rawMaterialId)->increment('total_stock_qty', $diff);
            }
        });

        return redirect()->route('inventory.index', ['tab' => 'reels'])
            ->with('success', "Paper Reel [{$reel->reel_number}] updated successfully.");
    }

    public function destroyReel(PaperReel $reel): RedirectResponse
    {
        $reelNum = $reel->reel_number;
        DB::transaction(function () use ($reel) {
            RawMaterial::where('id', $reel->raw_material_id)->decrement('total_stock_qty', min($reel->remaining_weight_kg, RawMaterial::find($reel->raw_material_id)->total_stock_qty ?? 0));
            $reel->delete();
        });

        return redirect()->route('inventory.index', ['tab' => 'reels'])
            ->with('success', "Paper Reel [{$reelNum}] deleted.");
    }

    public function storeCarton(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:parties,id',
            'box_title' => 'required|string|max:255',
            'ply_type' => 'required|string',
            'flute_type' => 'required|string',
            'unit_selling_price' => 'required|numeric|min:0',
            'stock_pieces' => 'nullable|integer|min:0',
        ]);

        $sku = 'CTN-' . strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $validated['box_title']), 0, 5)) . '-' . rand(100, 999);

        CartonProduct::create([
            'sku' => $sku,
            'client_id' => $validated['client_id'],
            'box_title' => $validated['box_title'],
            'ply_type' => $validated['ply_type'],
            'flute_type' => $validated['flute_type'],
            'unit_selling_price' => $validated['unit_selling_price'],
            'stock_pieces' => $validated['stock_pieces'] ?? 0,
        ]);

        Cache::forget('all_cartons_with_client');

        return redirect()->route('inventory.index', ['tab' => 'cartons'])
            ->with('success', "New carton specification '{$validated['box_title']}' created.");
    }

    public function updateCarton(Request $request, CartonProduct $carton): RedirectResponse
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:parties,id',
            'box_title' => 'required|string|max:255',
            'ply_type' => 'required|string',
            'flute_type' => 'required|string',
            'unit_selling_price' => 'required|numeric|min:0',
            'stock_pieces' => 'required|integer|min:0',
        ]);

        $carton->update([
            'client_id' => $validated['client_id'],
            'box_title' => $validated['box_title'],
            'ply_type' => $validated['ply_type'],
            'flute_type' => $validated['flute_type'],
            'unit_selling_price' => $validated['unit_selling_price'],
            'stock_pieces' => $validated['stock_pieces'],
        ]);

        Cache::forget('all_cartons_with_client');

        return redirect()->route('inventory.index', ['tab' => 'cartons'])
            ->with('success', "Carton spec '{$carton->box_title}' updated successfully.");
    }

    public function destroyCarton(CartonProduct $carton): RedirectResponse
    {
        $title = $carton->box_title;
        $carton->delete();

        Cache::forget('all_cartons_with_client');

        return redirect()->route('inventory.index', ['tab' => 'cartons'])
            ->with('success', "Carton spec '{$title}' deleted.");
    }

    public function storeTopSheet(Request $request): RedirectResponse
    {
        if ($request->has('carton_product_id') && empty($request->input('carton_product_id'))) {
            $request->merge(['carton_product_id' => null]);
        }
        if ($request->has('supplier_id') && empty($request->input('supplier_id'))) {
            $request->merge(['supplier_id' => null]);
        }

        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'carton_product_id' => 'nullable|exists:carton_products,id',
            'supplier_id' => 'nullable|exists:parties,id',
            'supplier_name' => 'nullable|string|max:150',
            'sourcing_city' => 'required|string|max:100',
            'stock_pieces' => 'required|integer|min:0',
            'minimum_threshold' => 'nullable|integer|min:0',
            'unit_cost' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:100',
            'received_date' => 'nullable|date',
            'notes' => 'nullable|string|max:500',
        ]);

        $count = PrintedTopSheet::max('id') + 1;
        $code = 'TS-' . str_pad((string) $count, 4, '0', STR_PAD_LEFT);

        PrintedTopSheet::create([
            'item_code' => $code,
            'item_name' => trim($validated['item_name']),
            'carton_product_id' => !empty($validated['carton_product_id']) ? (int) $validated['carton_product_id'] : null,
            'supplier_id' => !empty($validated['supplier_id']) ? (int) $validated['supplier_id'] : null,
            'supplier_name' => !empty($validated['supplier_name']) ? trim($validated['supplier_name']) : null,
            'sourcing_city' => $validated['sourcing_city'],
            'stock_pieces' => (int) $validated['stock_pieces'],
            'minimum_threshold' => $validated['minimum_threshold'] ?? 500,
            'unit_cost' => $validated['unit_cost'] ?? 0.00,
            'location' => $validated['location'] ?? 'Top Sheet Bay 1',
            'received_date' => $validated['received_date'] ?? now()->toDateString(),
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('inventory.index', ['tab' => 'top-sheets'])
            ->with('success', "Pre-Printed Top Sheet '{$validated['item_name']}' added ({$validated['stock_pieces']} Pcs).");
    }

    public function adjustTopSheetStock(Request $request, PrintedTopSheet $topSheet): RedirectResponse
    {
        $validated = $request->validate([
            'adjustment_type' => 'required|in:ADD,SUBTRACT,SET',
            'pieces' => 'required|integer|min:0',
            'notes' => 'nullable|string|max:255',
        ]);

        $qty = (int) $validated['pieces'];
        $old = $topSheet->stock_pieces;
        $new = $old;

        if ($validated['adjustment_type'] === 'ADD') {
            $new = $old + $qty;
        } elseif ($validated['adjustment_type'] === 'SUBTRACT') {
            $new = max(0, $old - $qty);
        } else {
            $new = $qty;
        }

        $topSheet->update([
            'stock_pieces' => $new,
            'notes' => $validated['notes'] ? $topSheet->notes . ' | ' . $validated['notes'] : $topSheet->notes,
        ]);

        return redirect()->route('inventory.index', ['tab' => 'top-sheets'])
            ->with('success', "Top Sheet '{$topSheet->item_name}' stock updated: {$old} -> {$new} Pcs.");
    }
}
