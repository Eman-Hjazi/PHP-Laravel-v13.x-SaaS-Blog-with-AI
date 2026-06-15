<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name','slug'])]
class Tag extends Model
{
    public $timestamps = false;
    public function posts(){
        return $this->belongsToMany(Post::class);
    }
}
