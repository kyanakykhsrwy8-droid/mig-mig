<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SupportMessage extends Model{
    protected $fillable=['client_id','admin_id','room','role','message'];
    public function client(){return $this->belongsTo(Client::class);}
}
