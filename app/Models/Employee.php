<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    //

    protected $guarded = [];

    public function languages(){

        return $this->belongsToMany(Language::class)->withTimestamps();
    }
}
