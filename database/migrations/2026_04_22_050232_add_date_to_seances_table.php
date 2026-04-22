<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

return new class extends Migration {
    public function up(): void
    {
        // 1. Add column if it doesn't exist
        if (!Schema::hasColumn('seances', 'date')) {
            Schema::table('seances', function (Blueprint $table) {
                $table->date('date')->nullable()->after('matiere');
            });
        }

        // Data migration: assign all existing séances to the current week
        $monday = Carbon::now()->startOfWeek();
        $mapping = [
            'Lundi' => $monday->toDateString(),
            'Mardi' => $monday->copy()->addDay()->toDateString(),
            'Mercredi' => $monday->copy()->addDays(2)->toDateString(),
            'Jeudi' => $monday->copy()->addDays(3)->toDateString(),
            'Vendredi' => $monday->copy()->addDays(4)->toDateString(),
            'Samedi' => $monday->copy()->addDays(5)->toDateString(),
        ];

        foreach ($mapping as $dayName => $dateVal) {
            DB::table('seances')->where('jour', $dayName)->whereNull('date')->update(['date' => $dateVal]);
        }

        // Fill remaining NULLs if any (safety)
        DB::table('seances')->whereNull('date')->update(['date' => Carbon::now()->toDateString()]);

        // 2. Add new unique constraints and drop old ones
        Schema::table('seances', function (Blueprint $table) {
            $table->date('date')->nullable(false)->change();
            
            // Check if new indexes exist before adding (to avoid duplicate errors if partly migrated)
            $existingIndexes = Schema::getIndexes('seances');
            $idxNames = array_column($existingIndexes, 'name');

            if (!in_array('unique_groupe_date_creneau', $idxNames)) {
                $table->unique(['groupe_id', 'date', 'creneau'], 'unique_groupe_date_creneau');
            }
            if (!in_array('unique_formateur_date_creneau', $idxNames)) {
                $table->unique(['formateur_id', 'date', 'creneau'], 'unique_formateur_date_creneau');
            }
            if (!in_array('unique_salle_date_creneau', $idxNames)) {
                $table->unique(['salle_id', 'date', 'creneau'], 'unique_salle_date_creneau');
            }

            // Drop old ones if they still exist
            if (in_array('unique_groupe_creneau', $idxNames)) {
                $table->dropUnique('unique_groupe_creneau');
            }
            if (in_array('unique_formateur_creneau', $idxNames)) {
                $table->dropUnique('unique_formateur_creneau');
            }
            if (in_array('unique_salle_creneau', $idxNames)) {
                $table->dropUnique('unique_salle_creneau');
            }
        });
    }

    public function down(): void
    {
        Schema::table('seances', function (Blueprint $table) {
            // Re-create old indexes if they don't exist
            $existingIndexes = Schema::getIndexes('seances');
            $idxNames = array_column($existingIndexes, 'name');

            if (!in_array('unique_groupe_creneau', $idxNames)) {
                $table->unique(['groupe_id', 'jour', 'creneau'], 'unique_groupe_creneau');
            }
            if (!in_array('unique_formateur_creneau', $idxNames)) {
                $table->unique(['formateur_id', 'jour', 'creneau'], 'unique_formateur_creneau');
            }
            if (!in_array('unique_salle_creneau', $idxNames)) {
                $table->unique(['salle_id', 'jour', 'creneau'], 'unique_salle_creneau');
            }

            // Drop new ones
            if (in_array('unique_groupe_date_creneau', $idxNames)) {
                $table->dropUnique('unique_groupe_date_creneau');
            }
            if (in_array('unique_formateur_date_creneau', $idxNames)) {
                $table->dropUnique('unique_formateur_date_creneau');
            }
            if (in_array('unique_salle_date_creneau', $idxNames)) {
                $table->dropUnique('unique_salle_date_creneau');
            }

            if (Schema::hasColumn('seances', 'date')) {
                $table->dropColumn('date');
            }
        });
    }
};
