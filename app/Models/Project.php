<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'developer_id',
        'category_id',
        'title',
        'slug',
        'description',
        'price',
        'currency',
        'thumbnail',
        'demo_url',
        'source_zip',
        'source_zip_disk',
        'source_zip_size_bytes',
        'status',
        'rejection_reason',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'source_zip_size_bytes' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function developer()
    {
        return $this->belongsTo(Registration::class, 'developer_id');
    }

    public function analysis()
    {
        return $this->hasOne(ProjectAnalysis::class);
    }

    public function b2Upload()
    {
        return $this->hasOne(B2MultipartUpload::class)->latestOfMany();
    }

    public function b2Uploads()
    {
        return $this->hasMany(B2MultipartUpload::class);
    }

    public function technologies()
    {
        return $this->belongsToMany(Technology::class, 'project_technology')
            ->withTimestamps();
    }

    public function images()
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order', 'asc');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProjectImage::class)->where('is_primary', true);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function downloads()
    {
        return $this->hasMany(ProjectDownload::class);
    }

    public function reviews()
    {
        return $this->hasMany(ProjectReview::class);
    }

    public function visibleReviews()
    {
        return $this->hasMany(ProjectReview::class)->where('is_hidden', false);
    }

    /**
     * Accessor or helper for retrieving the primary gallery image model or falling back to first image.
     */
    public function getPrimaryGalleryImageAttribute()
    {
        if ($this->relationLoaded('images')) {
            return $this->images->firstWhere('is_primary', true) ?? $this->images->first();
        }
        return $this->primaryImage()->first() ?? $this->images()->first();
    }

    /**
     * Get primary thumbnail URL, checking primary gallery image first, then thumbnail column.
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        $primaryImg = $this->primary_gallery_image;
        $path = $primaryImg ? $primaryImg->image_path : $this->thumbnail;

        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'uploads/projects/')) {
            return asset($path);
        }

        return asset('uploads/projects/' . $path);
    }
}
