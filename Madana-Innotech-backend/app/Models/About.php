<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;

    protected $table = 'about';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'description1',
        'description2',
        'years_excellence',
        'badge_label',
        'image',
    ];
}