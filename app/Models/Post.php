<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status',
        'title',
        'content',
    ];

     // Optional: define relationship to User
     public function user()
     {
         return $this->belongsTo(User::class);
     }
     
     public function comments()
     {
         return $this->hasMany(Comment::class);
     }
     
     public function tags()
     {
         return $this->belongsToMany(Tag::class, 'post_tag');
     }
     
}
