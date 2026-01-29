<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
class Slide extends Model implements HasMedia
{
    /** @use HasFactory<\Database\Factories\SlideFactory> */
    use HasFactory,
    InteractsWithMedia;

    protected $fillable = [
        'time_slot_id',
        'name',
        'type',
        'duration',
        'transition',
        'order',
        'is_active'
    ];

    public function timeSlot()
    {
        return $this->belongsTo(TimeSlot::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('media')->singleFile();
    }
}
