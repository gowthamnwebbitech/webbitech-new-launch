<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DynamicPage extends Model
{
    use HasFactory;

    public function page_category()
    {
        return $this->hasOne(PageCategory::class,'id','location_id');
    }
    
    public function category()
    {
        return $this->hasOne(PageCategory::class,'id','category_id');
    }

    public function page_details()
    {
        return $this->hasMany(PageDetails::class,'page_id','id');
    }

    public function faqs()
    {
        return $this->hasMany(FAQ::class,'page_id','id');
    }

    public function what_we()
    {
        return $this->hasMany(WhatWe::class,'page_id','id');
    }

    public function testimonials()
    {
        return $this->hasMany(Testimonial::class,'category_id','category_id');
    }

    public function portfolios()
    {
        return $this->hasMany(PortFolio::class,'category_id','category_id')->limit(3);
    }

    public function pricing()
    {
        return $this->hasMany(Pricing::class,'category_id','category_id');
    }

}
