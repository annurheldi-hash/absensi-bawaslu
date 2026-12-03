<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturan', function (Blueprint $table) {
            // Tambahkan kolom setelah radius_default (pastikan kolom radius_default ada)
            $table->boolean('ignore_distance')->default(false)->after('radius_default');
        });
    }

    public function down(): void
    {
        Schema::table('pengaturan', function (Blueprint $table) {
            $table->dropColumn('ignore_distance');
        });
    }
};