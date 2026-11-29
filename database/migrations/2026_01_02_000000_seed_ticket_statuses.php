<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Status tiket adalah data referensi: aplikasi bergantung pada status "Baru"
 * setiap kali tiket dibuat. Karena itu status diisi lewat migration, bukan
 * hanya lewat seeder demo, agar `php artisan migrate` saja sudah cukup.
 */
return new class extends Migration {
    private array $statuses = [
        ['name' => 'Baru', 'color' => 'blue'],
        ['name' => 'Diproses', 'color' => 'amber'],
        ['name' => 'Selesai', 'color' => 'green'],
        ['name' => 'Ditutup', 'color' => 'slate'],
    ];

    public function up(): void
    {
        foreach ($this->statuses as $status) {
            if (! DB::table('statuses')->where('name', $status['name'])->exists()) {
                DB::table('statuses')->insert($status);
            }
        }
    }

    public function down(): void
    {
        // Hanya hapus status yang tidak sedang dipakai tiket.
        DB::table('statuses')
            ->whereIn('name', array_column($this->statuses, 'name'))
            ->whereNotIn('id', DB::table('tickets')->select('status_id'))
            ->delete();
    }
};
