<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDocument extends Model
{
    use HasFactory;

    protected $fillable = ['order_id', 'type', 'path', 'original_name', 'mime_type'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function getUrlAttribute()
    {
        return asset('storage/' . $this->path);
    }
}
