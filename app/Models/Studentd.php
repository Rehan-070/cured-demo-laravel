<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Department;

class Studentd extends Model
{
    use HasFactory;
    protected $fillable=['first_name','last_name','mobile','dep'];

     public function departments(){
        return $this->belongsTo(Department::class);
    } 
}
