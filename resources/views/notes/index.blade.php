@php use Illuminate\Support\Str; @endphp

@extends('index')

@section('content')
    <div class="container py-4">

        <h2 class="mb-3 text-center">📚 تبادل جزوه و بحث دانشجویی</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- فرم ارسال جزوه --}}
        @auth('clients')
            <form action="{{ route('notes.store') }}" method="POST" enctype="multipart/form-data" class="card p-3 mb-4">
                @csrf
                <h5>ارسال جزوه جدید</h5>
                <div class="mb-3">
                    <label>عنوان جزوه</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>توضیحات</label>
                    <textarea name="description" rows="3" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label>فایل جزوه (PDF, ZIP, DOCX, PPTX)</label>
                    <input type="file" name="file" class="form-control">
                </div>
                <button class="btn btn-success">📤 ارسال جزوه</button>
            </form>
        @else
            <div class="alert alert-info">
                برای ارسال جزوه لطفاً <a href="{{ route('login') }}">وارد شوید</a>.
            </div>
        @endauth


        {{-- لیست جزوه‌ها --}}
        @foreach($notes as $note)
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">{{ $note->title }}</h5>
                    <p class="card-text">{{ $note->subject }}</p>

                    {{-- اگر فایل آپلود شده وجود دارد --}}
                    @if($note->file_path)
                        <div class="mb-3">
                            <a href="{{ asset('storage/' . $note->file_path) }}"
                               class="btn btn-outline-primary btn-sm"
                               target="_blank">
                                📄 دانلود جزوه
                            </a>
                        </div>
                    @endif

                    {{-- اگر عکس هم دارد (مثلاً تصویر جزوه) --}}
                    @if($note->file_path)
                        @php $url = Storage::url($note->file_path); @endphp
                        <div class="mb-3">
                            <a href="{{ $url }}" class="btn btn-outline-primary btn-sm" target="_blank">📄 دانلود جزوه</a>
                        </div>

                        @if(Str::endsWith(Str::lower($note->file_path), ['.jpg','.jpeg','.png','.gif']))
                            <img src="{{ $url }}" alt="note image" class="img-fluid rounded mt-2">
                        @endif
                    @endif


                    {{-- فرم نظر دادن --}}
                    <form action="{{ route('notes.comment', $note->id) }}" method="POST" class="mt-3">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="comment" class="form-control" placeholder="نظر خود را بنویسید..." required>
                            <button class="btn btn-success">ارسال نظر</button>
                        </div>
                    </form>

                    {{-- نمایش نظرات --}}
                    @if($note->comments && $note->comments->count() > 0)
                        <ul class="list-group list-group-flush mt-3">
                            @foreach($note->comments as $comment)
                                <li class="list-group-item">
                                    <strong>{{ $comment->user->name ?? 'کاربر' }}:</strong>
                                    {{ $comment->text }}
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
    @endforeach
