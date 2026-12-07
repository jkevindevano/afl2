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
     * Image URL for both seeded images and admin uploads.
     */
    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->image, 'products/')) {
            return Storage::disk('public')->url($this->image);
        }

        return asset('mydesign/images/'.$this->image);
    }

    /**
     * Each product belongs to one category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Build a WhatsApp link with a product question message.
     */
    public function whatsappLink(): string
    {
        $message = 'Hi Evaa, I would like to ask about '.$this->name;

        return config('services.whatsapp.url').'?text='.rawurlencode($message);
    }
}
