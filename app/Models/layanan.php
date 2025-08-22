<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    protected $guarded = [];

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class);
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class);
    }

    // Cascade delete ke FAQ
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($layanan) {
            $layanan->faqs()->delete();
        });
    }
}
