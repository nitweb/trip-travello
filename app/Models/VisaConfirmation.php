<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisaConfirmation extends Model
{
    protected $guarded = [];

    public function visa()
    {
        return $this->belongsTo(Visa::class, 'visa_id', 'id');
    }
}
