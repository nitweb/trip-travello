<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourPackageConfirmation extends Model
{
    protected $guarded = [];

    public function tourPackage()
    {
        return $this->belongsTo(TourPackage::class, 'tour_package_id', 'id');
    }
}
