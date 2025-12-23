<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bed extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'room_id',
        'patient_id',
        'status',
        'alloted_time',
        'discharge_time',
        'bed_number',
    ];

    protected $casts = [
        'alloted_time' => 'datetime',
        'discharge_time' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function stays()
    {
        return $this->hasMany(Stay::class);
    }
}
