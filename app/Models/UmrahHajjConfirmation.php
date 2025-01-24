<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UmrahHajjConfirmation extends Model
{
    protected $guarded = [];

    public function umrahHajj()
    {
        return $this->belongsTo(UmrahHajj::class, 'umrah_hajj_id', 'id');
    }
}
