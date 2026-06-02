<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portofolio extends Model
{
    use HasFactory;

    protected $table = 'portofolio';
    public $timestamps = true;

    protected $fillable = [
        'title',
        'description',
        'category',
        'conversion_improvement',
        'checkout_time_reduction',
        'project_duration_metric',
        'client_name',
        'year',
        'scope',
        'industry',
        'duration',
        'overview',
        'deliverables',
        'hero_image',
        'portfolio_image',
    ];

    protected $casts = [
        'deliverables' => 'array',
    ];
}
