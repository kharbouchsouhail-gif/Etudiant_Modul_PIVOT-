<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use function PHPUnit\Framework\returnArgument;

class Etudiant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'age',
    ];


    protected $casts = [ // les entre sous form a string il faut convertire en type native php
        "age" => "integer" // integer float bouble boolesn array string 
    ];

    public function modul()
    {
        return $this->belongsToMany(Modul::class)
            ->withPivot("note")
            ->withTimestamps();
    }
}
