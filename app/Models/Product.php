<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'image',
        'description',
    ];

    /**
     * Setiap produk dimiliki oleh satu kategori.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Buat link WhatsApp berisi pesan tanya produk.
     */
    public function whatsappLink(): string
    {
        $message = 'Halo Kak Evaa, saya mau tanya tentang '.$this->name;

        return config('services.whatsapp.url').'?text='.rawurlencode($message);
    }
}
