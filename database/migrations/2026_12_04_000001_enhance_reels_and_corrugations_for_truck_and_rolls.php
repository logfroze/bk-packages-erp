<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('paper_reels')) {
            Schema::table('paper_reels', function (Blueprint $table) {
                if (!Schema::hasColumn('paper_reels', 'vehicle_number')) {
                    $table->string('vehicle_number', 50)->nullable();
                }
                if (!Schema::hasColumn('paper_reels', 'supplier_name')) {
                    $table->string('supplier_name', 150)->nullable();
                }
                if (!Schema::hasColumn('paper_reels', 'supplier_city')) {
                    $table->string('supplier_city', 100)->nullable();
                }
                if (!Schema::hasColumn('paper_reels', 'notes')) {
                    $table->text('notes')->nullable();
                }
            });
        }

        if (Schema::hasTable('corrugation_runs')) {
            Schema::table('corrugation_runs', function (Blueprint $table) {
                if (!Schema::hasColumn('corrugation_runs', 'reel_1_rolls_produced')) {
                    $table->integer('reel_1_rolls_produced')->default(0);
                }
                if (!Schema::hasColumn('corrugation_runs', 'reel_2_rolls_produced')) {
                    $table->integer('reel_2_rolls_produced')->default(0);
                }
                if (!Schema::hasColumn('corrugation_runs', 'total_rolls_produced')) {
                    $table->integer('total_rolls_produced')->default(0);
                }
                if (!Schema::hasColumn('corrugation_runs', 'deduct_reels_from_stock')) {
                    $table->boolean('deduct_reels_from_stock')->default(true);
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('paper_reels')) {
            Schema::table('paper_reels', function (Blueprint $table) {
                $table->dropColumn(['vehicle_number', 'supplier_name', 'supplier_city', 'notes']);
            });
        }

        if (Schema::hasTable('corrugation_runs')) {
            Schema::table('corrugation_runs', function (Blueprint $table) {
                $table->dropColumn(['reel_1_rolls_produced', 'reel_2_rolls_produced', 'total_rolls_produced', 'deduct_reels_from_stock']);
            });
        }
    }
};
