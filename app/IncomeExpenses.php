<?php

namespace App;
use App\Category;
use Illuminate\Database\Eloquent\Model;

class IncomeExpenses extends Model
{
    public function category()
    {
        return $this->hasOne(Category::class,'id', 'category_id');
    }

}
