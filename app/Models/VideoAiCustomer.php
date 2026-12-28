<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Akun pelanggan Video AI: masuk pakai nomor WhatsApp + kata sandi
 * atau akun Google (google_id + email; whatsapp/password boleh kosong).
 * Terpisah dari login admin (token .env) dan dari user website utama.
 */
class VideoAiCustomer extends Model
{
    protected $table = 'video_ai_customers';

    protected $guarded = [];

    protected $hidden = ['password'];

    protected $casts = [
        'last_login_at' => 'datetime',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(VideoAiOrder::class, 'customer_id')->latest();
    }

    /** Pelanggan yang sedang login dari sesi, atau null bila tamu. */
    public static function current(): ?self
    {
        $id = session('video_ai_customer_id');

        return $id ? static::find($id) : null;
    }
}
