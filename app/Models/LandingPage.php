<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class LandingPage extends Model
{
    use HasFactory;

    protected $table    = 'landing_page';
    protected $fillable = ['name','email', 'phone', 'location', 'msg'];

}
