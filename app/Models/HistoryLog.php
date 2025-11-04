<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoryLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'card_id',
        'old_code',
        'new_code',
        'old_location_id',
        'new_location_id',
        'changed_by',
    ];

    public function card()
    {
        return $this->belongsTo(SecurityCard::class);
    }

    public function oldLocation()
    {
        return $this->belongsTo(Location::class, 'old_location_id');
    }

    public function newLocation()
    {
        return $this->belongsTo(Location::class, 'new_location_id');
    }

    public function changer()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
