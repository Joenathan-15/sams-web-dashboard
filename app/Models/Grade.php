<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'level', 'allowance', 'rate_per_hour', 'overtime_rate_per_hour'];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
