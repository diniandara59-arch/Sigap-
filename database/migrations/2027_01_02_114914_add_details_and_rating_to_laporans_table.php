<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->string('alamat_detail')->nullable()->after('rt_id');
            $table->string('foto_after')->nullable()->after('foto');
            $table->unsignedTinyInteger('rating')->nullable()->after('status');
            $table->text('ulasan_rating')->nullable()->after('rating');
        });
    }

    public function down(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->dropColumn(['alamat_detail', 'foto_after', 'rating', 'ulasan_rating']);
        });
    }
};
