<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'feature_icon',
        'service_type',
        'title',
        'summary',
        'description',
        'image',
    ];

    public function parent()
    {
        return $this->belongsTo(Service::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Service::class, 'parent_id');
    }
    
    public function getBreadcrumbTitle()
    {
        if ($this->parent) {
            return $this->parent->getBreadcrumbTitle() . ' -> ' . $this->title;
        }
        return $this->title;
    }
}
