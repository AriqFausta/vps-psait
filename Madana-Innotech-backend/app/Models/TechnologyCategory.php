<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TechnologyCategory extends Model
{
    use HasFactory;

    protected $table = 'technology_categories';
    public $timestamps = true;

    protected $fillable = ['name', 'description', 'order'];

    /**
     * Get the technologies for the category.
     */
    public function technologies(): HasMany
    {
        return $this->hasMany(Technology::class)->orderBy('order');
    }
}
