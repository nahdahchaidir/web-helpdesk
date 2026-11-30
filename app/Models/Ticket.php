<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Ticket extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function replies()
    {
        return $this->hasMany(Reply::class)->oldest();
    }

    public function latestReply(): HasOne
    {
        return $this->hasOne(Reply::class)->latestOfMany();
    }

    /**
     * Petugas boleh mengubah dan menghapus semua tiket. Pelapor hanya boleh
     * mengubah atau menghapus tiket miliknya selama statusnya masih Baru,
     * karena setelah ditangani petugas riwayat penanganannya harus tetap utuh.
     */
    public function canBeModifiedBy(User $user): bool
    {
        if ($user->role === 'petugas') {
            return true;
        }

        return $this->user_id === $user->id && $this->status?->name === 'Baru';
    }

    /**
     * Kode tiket berformat TKT-yymmdd-XXXX. Kode dibuat ulang jika kebetulan
     * sudah dipakai, agar tidak melanggar unique index pada kolom code.
     */
    public static function generateCode(): string
    {
        do {
            $code = 'TKT-'.now()->format('ymd').'-'.Str::upper(Str::random(4));
        } while (static::where('code', $code)->exists());

        return $code;
    }
}
