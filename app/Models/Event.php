<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Participant;


class Event extends Model
{
    protected $fillable = [
        'title',
        'description',
        'event_date',
        'price',
        'quota',
        'event_category_id',
    ];

    public function category()
    {
        return $this->belongsTo(EventCategory::class, 'event_category_id');
    }
    public function participants()
    {
        return $this->hasMany(Participant::class);
    }
}
