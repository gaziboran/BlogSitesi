<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'parent_id', 'description', 'image'];

    // Recursive parent ilişkisi
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Recursive children ilişkisi
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Slug otomatik oluşturma
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($category) {
            $category->slug = Str::slug($category->name);
        });
        static::updating(function ($category) {
            $category->slug = Str::slug($category->name);
        });
    }

    public function categoryContents()
    {
        return $this->hasMany(CategoryContent::class);
    }
} 