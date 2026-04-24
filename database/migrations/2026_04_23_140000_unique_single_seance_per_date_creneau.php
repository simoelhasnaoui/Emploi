<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * One timetable cell = one séance : (date, créneau) unique.
     */
    public function up(): void
    {
        // Remove overlapping rows keeping the smallest id per (date, creneau)
        $dupGroups = DB::table('seances')
            ->selectRaw('date, creneau, COUNT(*) as c')
            ->groupBy('date', 'creneau')
            ->having('c', '>', 1)
            ->get();

        foreach ($dupGroups as $row) {
            $ids = DB::table('seances')
                ->where('date', $row->date)
                ->where('creneau', $row->creneau)
                ->orderBy('id')
                ->pluck('id');

            $keep = $ids->shift();
            if ($ids->isNotEmpty()) {
                DB::table('seances')->whereIn('id', $ids)->delete();
            }
        }

        Schema::table('seances', function (Blueprint $table) {
            $existing = array_column(Schema::getIndexes('seances'), 'name');
            if (! in_array('unique_date_creneau_seance', $existing, true)) {
                $table->unique(['date', 'creneau'], 'unique_date_creneau_seance');
            }
        });
    }

    public function down(): void
    {
        Schema::table('seances', function (Blueprint $table) {
            $existing = array_column(Schema::getIndexes('seances'), 'name');
            if (in_array('unique_date_creneau_seance', $existing, true)) {
                $table->dropUnique('unique_date_creneau_seance');
            }
        });
    }
};
