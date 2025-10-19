<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Note extends Model
{
    use HasFactory;


    protected $fillable = ['user_id','title','subject','body','file_path'];


    public function User()
    {
        return $this->belongsTo(User::class);
    }


    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }


    public function likes()
    {
        return $this->hasMany(Like::class);
    }


    public function isLikedBy($user)
    {
        if(!$user) return false;
        return $this->likes()->where('user_id',$user->id)->exists();
    }


    public function likesCount()
    {
        return $this->likes()->count();
    }
}
