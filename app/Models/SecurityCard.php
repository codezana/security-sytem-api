<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecurityCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'phone',
        'uncle_names',
        'aunt_names',
        'national_card_number',
        'residence_card_number',
        'photo_path',
        'personal_info',
        'ethnicity',
        'region',
        'neighborhood',
        'street',
        'house',
        'floor',
        'code',
        'location_id',
        'created_by',
    ];

    protected $casts = [
        'uncle_names' => 'array',
        'aunt_names' => 'array',
        'personal_info' => 'array',
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function formRequests()
    {
        return $this->hasMany(FormRequest::class, 'card_id');
    }

    public function historyLogs()
    {
        return $this->hasMany(HistoryLog::class, 'card_id');
    }
}
