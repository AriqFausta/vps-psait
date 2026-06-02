<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $table = 'site_settings';
    public $timestamps = false;

    protected $fillable = [
        'site_name',
        'site_title',
        'site_description',
        'logo_text',
        'footer_text',
        'tagline',
        'footer_copy',
        'show_hero',
        'show_about',
        'show_services',
        'show_portfolio',
        'show_contact',
        'admin_name',
        'admin_email',
    ];
}