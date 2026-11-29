<?php
namespace Database\Seeders;
use App\Models\{Category, Reply, Status, Ticket, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Status sudah diisi oleh migration (data referensi); seeder hanya memastikan ada.
        $statuses = collect([['Baru', 'blue'], ['Diproses', 'amber'], ['Selesai', 'green'], ['Ditutup', 'slate']])
            ->map(fn ($s) => Status::firstOrCreate(['name' => $s[0]], ['color' => $s[1]]));
        $cats = collect(['Akademik', 'Fasilitas', 'Jaringan & Internet', 'Administrasi', 'Keuangan'])
            ->map(fn ($n) => Category::create(['name' => $n]));

        $petugas = User::create(['name' => 'Rina Petugas', 'email' => 'petugas@contoh.test', 'role' => 'petugas', 'password' => Hash::make('password')]);
        $users = collect([['Andi Mahasiswa', 'user@contoh.test'], ['Sari Lestari', 'sari@contoh.test'], ['Budi Santoso', 'budi@contoh.test']])
            ->map(fn ($u) => User::create(['name' => $u[0], 'email' => $u[1], 'password' => Hash::make('password')]));

        $subjects = [
            'WiFi gedung B sering terputus', 'AC ruang kuliah 204 tidak dingin', 'KRS tidak bisa disimpan',
            'Nilai mata kuliah belum muncul', 'Surat keterangan aktif belum diproses', 'Proyektor ruang 301 rusak',
            'Tagihan UKT ganda', 'Akun SIKOLA tidak bisa login', 'Kursi laboratorium patah',
            'Permintaan legalisir ijazah', 'Lampu koridor lantai 2 mati', 'Pembayaran belum terverifikasi',
        ];
        foreach ($subjects as $i => $s) {
            $t = Ticket::create([
                'code' => 'TKT-2611-'.str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'user_id' => $users[$i % 3]->id,
                'category_id' => $cats[$i % 5]->id,
                'status_id' => $statuses[$i % 4]->id,
                'subject' => $s,
                'description' => "Mohon bantuan penanganan: {$s}. Masalah ini sudah berlangsung beberapa hari dan mengganggu aktivitas.",
                'priority' => ['rendah', 'sedang', 'tinggi'][$i % 3],
            ]);
            if ($i % 4 > 0) Reply::create(['ticket_id' => $t->id, 'user_id' => $petugas->id, 'body' => 'Terima kasih atas laporannya. Kami sedang menindaklanjuti.']);
        }
    }
}
