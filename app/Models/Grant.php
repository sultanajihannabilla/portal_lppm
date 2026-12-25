<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grant extends Model
{
    // kolom yang boleh diisi dari form
    protected $fillable = ['title', 'type', 'funder', 'amount', 'deadline', 'description'];
}