<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    public function mainImage()
    {
        return $this->hasOne(Media::class, 'object_id', 'id')
            ->where('object_type', 'training');
    }
}
