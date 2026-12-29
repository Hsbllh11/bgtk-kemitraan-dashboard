<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tendiks', function (Blueprint $table) {
            $table->unique(
                ['tahun', 'ptk_id', 'npsn'],
                'tendiks_tahun_ptk_npsn_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('tendiks', function (Blueprint $table) {
            $table->dropUnique('tendiks_tahun_ptk_npsn_unique');
        });
    }
};