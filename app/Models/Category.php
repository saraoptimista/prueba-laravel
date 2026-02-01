<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('code')->unique();
    $table->string('name');
    $table->timestamps();
});



class Category extends Model
{
    protected $fillable = ['code','name'];

    public function products() {
        return $this->hasMany(Product::class);
    }
}

