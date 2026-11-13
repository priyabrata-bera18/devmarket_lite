<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'status',
        'created_by',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    /**
     * Get the full URL to the category image if present.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image)) {
            return null;
        }

        // Direct URL or external link
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        // Check if inside public/uploads/categories/
        if (file_exists(public_path('uploads/categories/' . $this->image))) {
            return asset('uploads/categories/' . $this->image);
        }

        // Check if public path already contains uploads/ or is a relative path in public/
        if (file_exists(public_path($this->image))) {
            return asset($this->image);
        }

        return asset('uploads/categories/' . $this->image);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function creator()
    {
        return $this->belongsTo(Registration::class, 'created_by');
    }
}
