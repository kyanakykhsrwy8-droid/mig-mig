<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Comment extends Model{
    protected $fillable=['note_id','user_id','text'];
    public function note(){return $this->belongsTo(Note::class);}
    public function user(){return $this->belongsTo(Client::class,'user_id');}
}
