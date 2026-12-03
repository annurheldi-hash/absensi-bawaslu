<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('users', 'pengguna');
        Schema::rename('attendances', 'absensi');
        Schema::rename('face_embeddings', 'data_wajah');
        Schema::rename('offices', 'kantor');
        Schema::rename('settings', 'pengaturan');
    }

    public function down(): void
    {
        Schema::rename('pengguna', 'users');
        Schema::rename('absensi', 'attendances');
        Schema::rename('data_wajah', 'face_embeddings');
        Schema::rename('kantor', 'offices');
        Schema::rename('pengaturan', 'settings');
    }
};