<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'card_id',
        'requested_by',
        'from_location',
        'status',
        'note',
    ];

    public function card()
    {
        return $this->belongsTo(SecurityCard::class);
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function fromLocation()
    {
        return $this->belongsTo(Location::class, 'from_location');
    }
}
