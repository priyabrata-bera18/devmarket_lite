<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'parent_id',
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
        'parent_id' => 'integer',
        'approved_at' => 'datetime',
    ];

    /**
     * Parent category (Main Category).
     */
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * Child categories (Subcategories).
     */
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    /**
     * Approved child subcategories.
     */
    public function approvedChildren()
    {
        return $this->hasMany(Category::class, 'parent_id')
            ->where('status', 'approved')
            ->orderBy('name', 'asc');
    }

    /**
     * Check if this category is a Main Category (root level).
     */
    public function isParent(): bool
    {
        return is_null($this->parent_id);
    }

    /**
     * Check if this category is a Subcategory.
     */
    public function isSubcategory(): bool
    {
        return !is_null($this->parent_id);
    }

    /**
     * Scope for Main Categories only (parent_id IS NULL).
     */
    public function scopeMain($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope for Subcategories only (parent_id IS NOT NULL).
     */
    public function scopeSubcategories($query)
    {
        return $query->whereNotNull('parent_id');
    }

    /**
     * Scope for approved categories.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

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

    /**
     * Direct projects attached to this category (subcategory).
     */
    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function creator()
    {
        return $this->belongsTo(Registration::class, 'created_by');
    }
}
