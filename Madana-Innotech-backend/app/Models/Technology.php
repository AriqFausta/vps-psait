<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Technology extends Model
{
    use HasFactory;

    protected $table = 'technologies';
    public $timestamps = true;

    protected $fillable = ['technology_category_id', 'name', 'icon', 'order'];

    /**
     * Get the category that owns the technology.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(TechnologyCategory::class, 'technology_category_id');
    }
}
