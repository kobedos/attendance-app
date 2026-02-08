<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'device_serial',
        'date',
        'time_in',
        'time_out',
        'status',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}