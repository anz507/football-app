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

    public function trainingCategory()
    {
        return $this->belongsTo(TrainingCategory::class, 'training_category_id', 'id');
    }
}
