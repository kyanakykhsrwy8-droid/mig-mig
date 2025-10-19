<?php
namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Comment;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NoteController extends Controller
{
    public function __construct()
    {
        // اگر کاربران‌ات با گارد clients وارد می‌شوند، همین را بگذار:
        $this->middleware('auth:clients')->except(['index']);
    }

    public function index(Request $request)
    {
        $notes = Note::with(['user','comments.user','likes'])->latest()->paginate(9);
        return view('notes.index', compact('notes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'subject' => 'nullable|string', // ← هم‌نام با Blade
            'file_path'        => 'nullable|file|mimes:pdf,doc,docx,png,jpg,jpeg,gif,zip,ppt,pptx|max:10240'
        ]);

        $path = $request->hasFile('file')
            ? $request->file('file')->store('notes_files', 'public')  // خروجی مثل notes_files/....
            : null;

        Note::create([
            'user_id'     => auth('clients')->id(),  // ← همان گارد فرم
            'title'       => $data['title'],
            'subject' => $data['subject'] ?? null, // ← ستون درست
            'file_path'        => $path,                         // ← ستون درست
        ]);

        return redirect()->route('notes.index')->with('success','جزوه با موفقیت ارسال شد.');
    }

    public function comment(Request $request, Note $note)
    {
        $request->validate(['comment' => 'required|string|max:2000']); // ← نام ورودی فرم
        $comment = comment::create([
            'user_id' => auth('clients')->id(),
            'note_id' => $note->id,
            'text'    => $request->comment,  // ← ستون درست در جدول comments
        ]);
        return back();
    }

    public function toggleLike(Request $request, Note $note)
    {
        $userId = auth('clients')->id();
        $existing = Like::where('note_id',$note->id)->where('user_id',$userId)->first();
        $existing ? $existing->delete() : Like::create(['note_id'=>$note->id,'user_id'=>$userId]);
        return back();
    }

    public function download(Note $note)
    {
        if (!$note->file_path || !Storage::disk('public')->exists($note->file_path)) {
            return back()->with('error','فایل یافت نشد');
        }
        return Storage::disk('public')->download($note->file);
    }

    public function destroy(Note $note)
    {
        $this->authorize('delete', $note);
        if($note->file_path){ Storage::disk('public')->delete($note->file_path); }
        $note->delete();
        return back()->with('success','جزوه حذف شد');
    }
}
