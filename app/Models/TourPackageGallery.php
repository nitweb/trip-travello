<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourPackageGallery extends Model
{
    protected $guarded = [];

    public function tourPackage()
    {
        return $this->belongsTo(TourPackage::class);
    }
}
