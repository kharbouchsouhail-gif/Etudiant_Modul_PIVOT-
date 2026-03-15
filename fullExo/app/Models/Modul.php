<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modul extends Model
{
    use HasFactory;

    protected $fillabe = [

        "title",
        "descreption",
        "coiffetion"
    ];

    protected $casts = [
        "coiffetion" => "integer"
    ];

    public function etudiant()
    {
        return $this->belongsToMany(Etudiant::class)
            ->withPivot("note")
            ->withTimestamps();
    }

}
