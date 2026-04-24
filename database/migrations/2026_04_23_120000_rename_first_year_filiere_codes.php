<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    private array $map = [
        'DEV1' => 'DEV',
        'DES1' => 'DES',
        'ID1' => 'ID',
        'AI1' => 'AI',
    ];

    public function up(): void
    {
        foreach ($this->map as $from => $to) {
            DB::table('filieres')->where('code', $from)->update(['code' => $to]);
        }
    }

    public function down(): void
    {
        foreach ($this->map as $from => $to) {
            DB::table('filieres')->where('code', $to)->update(['code' => $from]);
        }
    }
};
