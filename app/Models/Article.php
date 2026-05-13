<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    public function author(){
        return $this->belongsTo(User::class);
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }
    public function tag(){
        return $this->belongsToMany(Tag::class);
    }
    protected $fillable = ['title', 'description','image','category_id','author_id'];
    protected $guarded = ['id'];

}
