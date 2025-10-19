<?php
namespace App\Http\Controllers;
use App\Models\Note;
use Illuminate\Http\Request;
class NoteCommentController extends Controller{
    public function store(Request $request, Note $note){
        $request->validate(['comment'=>['required','string','max:2000']]);
        $note->comments()->create([
            'text'=>$request->comment,
            'user_id'=>auth('clients')->id(),
        ]);
        return back()->with('success','نظر شما ثبت شد.');
    }
}
