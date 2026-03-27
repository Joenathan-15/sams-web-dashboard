<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // ✅ BENAR
use Illuminate\Database\Eloquent\Model;
class Salary extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'amount',
        'period',
        'status'
    ];

    protected $casts = [
        'period' => 'date'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
