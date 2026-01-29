<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Screen extends Model
{
    /** @use HasFactory<\Database\Factories\ScreenFactory> */
    use HasFactory;
    protected $fillable = ['user_id','name', 'uuid', 'is_active'];
    protected $with = [
    	"timeSlots"
    ];
    protected static function booted()
    {
        static::creating(fn ($screen) => $screen->uuid = Str::uuid());
    }
    public function user(){
    	return $this->belongsTo(User::class);
    }
    public function timeSlots()
    {
        return $this->hasMany(TimeSlot::class);
    }
}
