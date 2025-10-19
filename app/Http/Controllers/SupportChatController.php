<?php
namespace App\Http\Controllers;
use App\Models\SupportMessage;
use Illuminate\Http\Request;
class SupportChatController extends Controller{
    public function index(){return view('support.chat');}
    public function fetch(Request $request){
        $room=$request->input('room','general');
        $messages=SupportMessage::where('room',$room)->latest('id')->limit(50)->get()->reverse()->values();
        return response()->json(['ok'=>true,'messages'=>$messages]);
    }
    public function send(Request $request){
        $data=$request->validate(['room'=>'nullable|string|max:100','message'=>'required|string|max:4000']);
        $msg=SupportMessage::create([
            'client_id'=>auth('clients')->id(),
            'admin_id'=>auth('web')->id(),
            'room'=>$data['room']??'general',
            'role'=>auth('web')->check()?'support':'client',
            'message'=>$data['message'],
        ]);
        return response()->json(['ok'=>true,'message'=>$msg]);
    }
}
