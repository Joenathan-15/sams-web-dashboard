<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'badge_number',
        'grade_id',
        'status',
        'last_duty_at',
        'created_by'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function salaries()
    {
        return $this->hasMany(Salary::class);
    }

    public function permits()
    {
        return $this->hasMany(Permit::class);
    }

    public function resignations()
    {
        return $this->hasMany(Resignation::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}
