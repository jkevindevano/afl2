<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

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
     * URL gambar produk, baik gambar bawaan maupun hasil upload admin.
     */
    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->image, 'products/')) {
            return Storage::disk('public')->url($this->image);
        }

        return asset('mydesign/images/'.$this->image);
    }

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
