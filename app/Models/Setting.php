<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $table = 'pengaturan'; 

    protected $fillable = [
        'jam_masuk',
        'jam_pulang',
        'toleransi_keterlambatan',
        'radius_default',
        'wfo_days',
        'wfh_days',
        'ignore_distance', // (Jika ada)
    ];


    protected $casts = [
        'wfo_days' => 'array',
        'wfh_days' => 'array',
    ];
}