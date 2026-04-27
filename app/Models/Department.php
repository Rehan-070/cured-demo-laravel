<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Studentd;

class Department extends Model
{
    use HasFactory;
    protected $fillable=['department'];


    public function students(){
        return $this->hasMany(Studentd::class);
    }
}
