<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourPackage extends Model
{
    protected $guarded = [];

    public function galleries()
    {
        return $this->hasMany(TourPackageGallery::class, 'tour_package_id', 'id');
    }

    public function policies()
    {
        return $this->hasMany(TourPolicy::class, 'tour_package_id', 'id');
    }
}
