<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BloodDonation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'donor_name',
        'blood_type',
        'quantity_ml',
        'bags',
        'status',
        'donation_date',
        'expiry_date',
        'hospital',
        'notes'
    ];

    protected $casts = [
        'donation_date' => 'date',
        'expiry_date' => 'date',
    ];

    // Scopes for easy querying
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopeUsed($query)
    {
        return $query->where('status', 'used');
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired');
    }

    public function scopeByBloodType($query, $bloodType)
    {
        return $query->where('blood_type', $bloodType);
    }
}