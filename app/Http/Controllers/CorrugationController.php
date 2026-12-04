<?php

namespace App\Http\Controllers;

use App\Models\CorrugationRun;
use App\Models\CustomErpCard;
use App\Models\PaperReel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CorrugationController extends Controller
{
    public function index(): View
    {
        $runs = CorrugationRun::with([
            'plainPaperReel1',
            'flutingWavyReel1',
            'plainPaperReel2',
            'flutingWavyReel2',
            'topPlainPaperReel',
        ])->latest()->paginate(25);

        // Consolidated single query for all corrugation sums & counts (cached for 30s)
        $corrStats = Cache::remember('corr_stats_summary', 30, function () {
            return CorrugationRun::selectRaw("
                COALESCE(SUM(nalis_produced), 0) as total_nalis,
                COALESCE(SUM(completed_sheets_produced), 0) as total_sheets,
                COALESCE(SUM(total_rolls_produced), 0) as total_rolls,
                COALESCE(SUM(CASE WHEN board_type = 'DOUBLE_WALL' THEN completed_sheets_produced ELSE 0 END), 0) as double_wall,
                COALESCE(SUM(CASE WHEN board_type = 'SINGLE_WALL' THEN completed_sheets_produced ELSE 0 END), 0) as single_wall,
                COALESCE(SUM(CASE WHEN board_type = 'TRIPLE_WALL' THEN completed_sheets_produced ELSE 0 END), 0) as triple_wall,
                COALESCE(SUM(total_paper_weight_kg), 0) as total_paper_kg,
                COALESCE(SUM(waste_trim_kg), 0) as total_waste_kg,
                COUNT(*) as total_count
            ")->first();
        });

        $totalNalisProduced = (int) ($corrStats->total_nalis ?? 0);
        $totalSheetsProduced = (int) ($corrStats->total_sheets ?? 0);
        $totalRollsProduced = (int) ($corrStats->total_rolls ?? 0);
        $doubleWallSheets = (int) ($corrStats->double_wall ?? 0);
        $singleWallSheets = (int) ($corrStats->single_wall ?? 0);
        $tripleWallSheets = (int) ($corrStats->triple_wall ?? 0);
        $totalPaperWeightKg = (float) ($corrStats->total_paper_kg ?? 0);
        $totalWasteTrimKg = (float) ($corrStats->total_waste_kg ?? 0);

        // Fetch available/in-stock reels once, then filter in-memory
        $allReels = PaperReel::whereIn('status', ['IN_STOCK', 'AVAILABLE'])
            ->where('remaining_weight_kg', '>', 0)
            ->orderBy('paper_grade')
            ->orderBy('deckle_size_inches')
            ->get();
        $plainReels = $allReels->filter(fn($r) => in_array($r->paper_grade, ['TESTLINER', 'CMP_ULTRA']));
        $flutingReels = $allReels->filter(fn($r) => in_array($r->paper_grade, ['SUPER_FLUTING', 'CMP_ULTRA']));
        $inStockReelsCount = $allReels->count();
        $inStockReelsWeightKg = (float) $allReels->sum('remaining_weight_kg');

        // Standard Deckle Sizes (10.0" to 50.0" in 0.5" increments)
        $deckleSizes = PaperReel::availableDeckleSizes();

        // Custom ERP Cards for Corrugations
        $customCards = CustomErpCard::forPage('corrugations');

        $nextCode = 'COR-'.str_pad((string) ((int)($corrStats->total_count ?? 0) + 1), 4, '0', STR_PAD_LEFT);

        return view('production.corrugations', compact(
            'runs',
            'totalNalisProduced',
            'totalSheetsProduced',
            'totalRollsProduced',
            'doubleWallSheets',
            'singleWallSheets',
            'tripleWallSheets',
            'totalPaperWeightKg',
            'totalWasteTrimKg',
            'plainReels',
            'flutingReels',
            'allReels',
            'inStockReelsCount',
            'inStockReelsWeightKg',
            'deckleSizes',
            'customCards',
            'nextCode'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        foreach (['plain_paper_reel_1_id', 'fluting_wavy_reel_1_id', 'plain_paper_reel_2_id', 'fluting_wavy_reel_2_id', 'top_plain_paper_reel_id'] as $fk) {
            if ($request->has($fk) && empty($request->input($fk))) {
                $request->merge([$fk => null]);
            }
        }

        $validated = $request->validate([
            'run_code' => 'required|string|max:50|unique:corrugation_runs,run_code',
            'board_type' => 'required|in:SINGLE_FACE,SINGLE_WALL,DOUBLE_WALL,TRIPLE_WALL',
            'deckle_size_inches' => 'required|numeric|min:5|max:60',
            'sheet_size' => 'nullable|string|max:100',
            'nalis_produced' => 'nullable|integer|min:0',
            'completed_sheets_produced' => 'nullable|integer|min:0',
            'reel_1_rolls_produced' => 'nullable|integer|min:0',
            'reel_2_rolls_produced' => 'nullable|integer|min:0',
            'deduct_reels_from_stock' => 'nullable|boolean',
            'plain_paper_reel_1_id' => 'nullable|exists:paper_reels,id',
            'fluting_wavy_reel_1_id' => 'nullable|exists:paper_reels,id',
            'plain_paper_reel_2_id' => 'nullable|exists:paper_reels,id',
            'fluting_wavy_reel_2_id' => 'nullable|exists:paper_reels,id',
            'top_plain_paper_reel_id' => 'nullable|exists:paper_reels,id',
            'total_paper_weight_kg' => 'nullable|numeric|min:0',
            'waste_trim_kg' => 'nullable|numeric|min:0',
            'operator_name' => 'nullable|string|max:100',
            'shift' => 'required|in:DAY,NIGHT',
            'notes' => 'nullable|string',
            'custom_fields' => 'nullable|array',
            'custom_grid' => 'nullable|array',
        ]);

        $boardType = $validated['board_type'];
        $sheets = (int) ($validated['completed_sheets_produced'] ?? 0);
        $nalis = (int) ($validated['nalis_produced'] ?? 0);
        $r1Rolls = (int) ($validated['reel_1_rolls_produced'] ?? 0);
        $r2Rolls = (int) ($validated['reel_2_rolls_produced'] ?? 0);
        $totalRolls = $r1Rolls + $r2Rolls;
        $deductStock = $request->boolean('deduct_reels_from_stock', true);

        // Auto-calculate Nalis if user entered sheets and left Nalis empty
        if ($nalis === 0 && $sheets > 0) {
            $nalis = match ($boardType) {
                'SINGLE_FACE' => $sheets,
                'SINGLE_WALL' => $sheets,
                'DOUBLE_WALL' => $sheets * 2,
                'TRIPLE_WALL' => $sheets * 3,
                default => $sheets,
            };
        }

        $plyMap = [
            'SINGLE_FACE' => 2,
            'SINGLE_WALL' => 3,
            'DOUBLE_WALL' => 5,
            'TRIPLE_WALL' => 7,
        ];

        $reelIds = array_values(array_filter([
            !empty($validated['plain_paper_reel_1_id']) ? (int) $validated['plain_paper_reel_1_id'] : null,
            !empty($validated['fluting_wavy_reel_1_id']) ? (int) $validated['fluting_wavy_reel_1_id'] : null,
            !empty($validated['plain_paper_reel_2_id']) ? (int) $validated['plain_paper_reel_2_id'] : null,
            !empty($validated['fluting_wavy_reel_2_id']) ? (int) $validated['fluting_wavy_reel_2_id'] : null,
            !empty($validated['top_plain_paper_reel_id']) ? (int) $validated['top_plain_paper_reel_id'] : null,
        ]));

        DB::transaction(function () use ($validated, $boardType, $plyMap, $nalis, $sheets, $r1Rolls, $r2Rolls, $totalRolls, $deductStock, $reelIds) {
            $paperWeight = (float) ($validated['total_paper_weight_kg'] ?? 0.0);
            if ($paperWeight <= 0 && !empty($reelIds)) {
                $paperWeight = (float) PaperReel::whereIn('id', $reelIds)->sum('remaining_weight_kg');
            }

            CorrugationRun::create([
                'run_code' => $validated['run_code'],
                'board_type' => $boardType,
                'flute_ply_count' => $plyMap[$boardType] ?? 5,
                'plain_paper_reel_1_id' => !empty($validated['plain_paper_reel_1_id']) ? (int) $validated['plain_paper_reel_1_id'] : null,
                'fluting_wavy_reel_1_id' => !empty($validated['fluting_wavy_reel_1_id']) ? (int) $validated['fluting_wavy_reel_1_id'] : null,
                'plain_paper_reel_2_id' => !empty($validated['plain_paper_reel_2_id']) ? (int) $validated['plain_paper_reel_2_id'] : null,
                'fluting_wavy_reel_2_id' => !empty($validated['fluting_wavy_reel_2_id']) ? (int) $validated['fluting_wavy_reel_2_id'] : null,
                'top_plain_paper_reel_id' => !empty($validated['top_plain_paper_reel_id']) ? (int) $validated['top_plain_paper_reel_id'] : null,
                'deckle_size_inches' => (float) $validated['deckle_size_inches'],
                'total_paper_weight_kg' => $paperWeight,
                'waste_trim_kg' => (float) ($validated['waste_trim_kg'] ?? 0.0),
                'nalis_produced' => $nalis,
                'completed_sheets_produced' => $sheets,
                'reel_1_rolls_produced' => $r1Rolls,
                'reel_2_rolls_produced' => $r2Rolls,
                'total_rolls_produced' => $totalRolls,
                'deduct_reels_from_stock' => $deductStock,
                'sheet_size' => $validated['sheet_size'] ?? null,
                'operator_name' => !empty($validated['operator_name']) ? trim($validated['operator_name']) : 'Master Corrugator',
                'shift' => $validated['shift'],
                'status' => 'COMPLETED',
                'notes' => $validated['notes'] ?? null,
                'custom_fields' => $validated['custom_fields'] ?? null,
                'custom_grid' => $validated['custom_grid'] ?? null,
            ]);

            // Deduct/remove mounted reels from Reels Stock
            if ($deductStock && !empty($reelIds)) {
                PaperReel::whereIn('id', $reelIds)->update([
                    'status' => 'CONSUMED',
                    'remaining_weight_kg' => 0,
                ]);
            }
        });

        Cache::forget('corr_stats_summary');
        return redirect()->route('production.corrugations')->with('success', "Corrugation Run {$validated['run_code']} recorded ({$totalRolls} Rolls, {$nalis} Nalis, {$sheets} Sheets). Selected reels deducted from stock.");
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $run = CorrugationRun::findOrFail($id);

        $validated = $request->validate([
            'board_type' => 'required|in:SINGLE_FACE,SINGLE_WALL,DOUBLE_WALL,TRIPLE_WALL',
            'deckle_size_inches' => 'required|numeric|min:15|max:50',
            'sheet_size' => 'nullable|string|max:100',
            'nalis_produced' => 'nullable|integer|min:0',
            'completed_sheets_produced' => 'nullable|integer|min:0',
            'total_paper_weight_kg' => 'nullable|numeric|min:0',
            'waste_trim_kg' => 'nullable|numeric|min:0',
            'operator_name' => 'nullable|string|max:100',
            'shift' => 'required|in:DAY,NIGHT',
            'notes' => 'nullable|string',
        ]);

        $boardType = $validated['board_type'];
        $sheets = (int) ($validated['completed_sheets_produced'] ?? 0);
        $nalis = (int) ($validated['nalis_produced'] ?? 0);

        if ($nalis === 0 && $sheets > 0) {
            $nalis = match ($boardType) {
                'SINGLE_FACE' => $sheets,
                'SINGLE_WALL' => $sheets,
                'DOUBLE_WALL' => $sheets * 2,
                'TRIPLE_WALL' => $sheets * 3,
                default => $sheets,
            };
        }

        $plyMap = [
            'SINGLE_FACE' => 2,
            'SINGLE_WALL' => 3,
            'DOUBLE_WALL' => 5,
            'TRIPLE_WALL' => 7,
        ];

        $run->update([
            'board_type' => $boardType,
            'flute_ply_count' => $plyMap[$boardType] ?? 5,
            'deckle_size_inches' => (float) $validated['deckle_size_inches'],
            'total_paper_weight_kg' => (float) ($validated['total_paper_weight_kg'] ?? 0.0),
            'waste_trim_kg' => (float) ($validated['waste_trim_kg'] ?? 0.0),
            'nalis_produced' => $nalis,
            'completed_sheets_produced' => $sheets,
            'sheet_size' => $validated['sheet_size'] ?? null,
            'operator_name' => !empty($validated['operator_name']) ? trim($validated['operator_name']) : 'Master Corrugator',
            'shift' => $validated['shift'],
            'notes' => $validated['notes'] ?? null,
        ]);

        Cache::forget('corr_stats_summary');
        return redirect()->route('production.corrugations')->with('success', "Corrugation Run {$run->run_code} updated successfully.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $run = CorrugationRun::findOrFail($id);
        $code = $run->run_code;

        DB::transaction(function () use ($run) {
            if ($run->deduct_reels_from_stock) {
                $reelIds = array_values(array_filter([
                    $run->plain_paper_reel_1_id,
                    $run->fluting_wavy_reel_1_id,
                    $run->plain_paper_reel_2_id,
                    $run->fluting_wavy_reel_2_id,
                    $run->top_plain_paper_reel_id,
                ]));
                if (!empty($reelIds)) {
                    PaperReel::whereIn('id', $reelIds)->where('status', 'CONSUMED')->get()->each(function ($reel) {
                        $reel->update([
                            'status' => 'IN_STOCK',
                            'remaining_weight_kg' => $reel->initial_weight_kg,
                        ]);
                    });
                }
            }
            $run->delete();
        });

        Cache::forget('corr_stats_summary');
        return redirect()->route('production.corrugations')->with('success', "Corrugation Run {$code} deleted and linked reels restored to stock.");
    }
}
