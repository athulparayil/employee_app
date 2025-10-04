<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    //

    protected $guarded = [];

    public function employees(){

        return $this->belongsToMany(Employee::class)->withTimestamps();
    }
}
