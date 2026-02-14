<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DevisModel extends Model
{
    
    use HasFactory;
    protected $fillable = ['name' , 'telephone' , 'email' , 'code_postal' , 'traveau'];
    

}
