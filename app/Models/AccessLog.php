<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccessLog extends Model
{
    protected $table = 'access_logs';

    protected $fillable = [
        'employee_id',
        'person_name',
        'device_name',
        'device_serial',
        'access_date_time',
        'access_date',
        'access_time',
        'authentication_result',
    ];

    public $timestamps = false; // table has no created_at / updated_at

    /**
     * Get the device associated with this access log.
     */
    public function device()
    {
        return $this->belongsTo(Device::class, 'device_serial', 'serial');
    }
}