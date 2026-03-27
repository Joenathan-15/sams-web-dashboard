<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'unit'];

    public function stock()
    {
        return $this->hasOne(StashStock::class);
    }

    public function logs()
    {
        return $this->hasMany(StashLog::class);
    }
}
