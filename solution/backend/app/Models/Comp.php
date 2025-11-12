<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comp extends Model
{
    protected $table = 'comps';
    protected $fillable = [
        'name',
        'description'
    ];
    public $timestamps = false;
}
