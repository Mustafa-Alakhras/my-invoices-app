<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $fillable = [
        'section_name',
        'description',
        'created_by'
    ];
    public function Product()
    {
        return $this->hasMany(Product::class);
    }
    public function Invice()
    {
        return $this->hasMany(Invoice::class);
    }
}
