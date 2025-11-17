<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'summary', 'description', 'price', 'duration_hours', 'is_active'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function addons()
    {
        return $this->belongsToMany(Addon::class, 'addon_package');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (!$model->slug && $model->name) {
                $model->slug = \Str::slug($model->name);
            }
        });
    }
}
