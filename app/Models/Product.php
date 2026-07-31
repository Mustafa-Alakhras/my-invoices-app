<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'product_name',
        'section_name',
        'description',
        'section_id'
    ];
    public function Section()
    {
        return $this->belongsTo(Section::class);
    }
}
