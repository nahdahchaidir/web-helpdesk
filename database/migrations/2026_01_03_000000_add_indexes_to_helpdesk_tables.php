<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SQLite (dan PostgreSQL) tidak otomatis membuat index untuk kolom foreign key.
 * Index di bawah mengikuti query yang benar-benar dijalankan aplikasi:
 * - daftar tiket pelapor: WHERE user_id = ? ORDER BY created_at DESC
 * - daftar tiket petugas: ORDER BY created_at DESC
 * - filter & hitungan dashboard: WHERE status_id = ? / WHERE category_id = ?
 * - tanggapan per tiket: WHERE ticket_id = ? ORDER BY created_at
 * - cascade delete dari users ke replies: WHERE user_id = ?
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $t) {
            $t->index(['user_id', 'created_at']);
            $t->index('status_id');
            $t->index('category_id');
            $t->index('created_at');
        });
        Schema::table('replies', function (Blueprint $t) {
            $t->index(['ticket_id', 'created_at']);
            $t->index('user_id');
        });
        Schema::table('statuses', function (Blueprint $t) {
            $t->unique('name');
        });
    }

    public function down(): void
    {
        Schema::table('statuses', fn (Blueprint $t) => $t->dropUnique(['name']));
        Schema::table('replies', function (Blueprint $t) {
            $t->dropIndex(['ticket_id', 'created_at']);
            $t->dropIndex(['user_id']);
        });
        Schema::table('tickets', function (Blueprint $t) {
            $t->dropIndex(['user_id', 'created_at']);
            $t->dropIndex(['status_id']);
            $t->dropIndex(['category_id']);
            $t->dropIndex(['created_at']);
        });
    }
};
