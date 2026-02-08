<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AccessLog;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'serial',       // newly added back
        'model',
        'location',
        'ip_address',
        'status',
    ];

    /**
     * Relationship: A device has many access logs
     *
     * Assuming AccessLog references devices by 'device_serial'
     */
    public function logs()
    {
        return $this->hasMany(AccessLog::class, 'device_serial', 'serial');
    }
}