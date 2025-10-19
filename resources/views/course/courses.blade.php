@extends('index')

@section('content')
    @php use Illuminate\Support\Str; @endphp

    <div class="container pt-4 pb-5">
        <h2 class="text-center mb-4">دوره ها</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if($courses->isEmpty())
            <div class="alert alert-info">هنوز دوره‌ای ثبت نشده است.</div>
        @else
            <div class="row g-4">
                @foreach($courses as $course)
                    @php
                        // مقدار خام از DB
                        $raw = $course->image;

                        // اگر هنوز JSON از حالت Multiple Images باشد → اولین آیتم را بگیر
                        if (is_string($raw) && Str::startsWith($raw, '[')) {
                            $arr = json_decode($raw, true);
                            $raw = $arr[0] ?? null;
                        }

                        // بک‌اسلش ویندوز → اسلش
                        if ($raw) $raw = str_replace('\\', '/', $raw);

                        // اگر URL کامل است همان را بگذار؛ وگرنه از Voyager/Storage بساز
                        if ($raw && Str::startsWith($raw, ['http://','https://'])) {
                            $src = $raw;
                        } else {
                            $src = $raw
                                ? (class_exists('\TCG\Voyager\Voyager') ? Voyager::image($raw) : Storage::url($raw))
                                : null;
                        }

                        // تصویر نهایی یا جایگزین
                        $imgSrc = $src ?: asset('images/placeholder.png');

                        // برچسب سطح دوره (با فرض اینکه level یکی از beginner/intermediate/advanced یا 1/2/3 است)
                        $levelMap = [
                            'beginner' => 'ابتدایی', 'intermediate' => 'متوسط', 'advanced' => 'پیشرفته',
                            '1' => 'ابتدایی', '2' => 'متوسط', '3' => 'پیشرفته'
                        ];
                        $levelLabel = $levelMap[(string)$course->level] ?? $course->level;
                    @endphp

                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="card h-100 shadow-sm border-0">
                            <a href="{{ route('single_course', $course->slug) }}" class="text-decoration-none">
                                <img src="{{ $imgSrc }}" class="card-img-top course-cover" alt="course image"
                                     onerror="this.src='{{ asset('images/placeholder.png') }}'">
                            </a>

                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-purple bg-opacity-10 text-purple">
                                    {{ $levelLabel }}
                                </span>

                                    @if(method_exists($course,'isFree') ? $course->isFree() : ((string)($course->price ?? '0') === '0'))
                                        <span class="text-success fw-bold">رایگان</span>
                                    @else
                                        <span class="text-muted">{{ number_format($course->price ?? 0) }} تومان</span>
                                    @endif
                                </div>

                                <h5 class="card-title fw-semibold mb-2">
                                    <a href="{{ route('single_course', $course->slug) }}" class="text-dark text-decoration-none">
                                        {{ $course->title }}
                                    </a>
                                </h5>

                                <div class="d-flex gap-3 small text-secondary">
                                <span title="تعداد ویدیو">
                                    <i class="bi bi-collection-play"></i>
                                    {{ (int)($course->video_count ?? 0) }} ویدیو
                                </span>
                                    @if(!empty($course->hour))
                                        <span title="مدت زمان">
                                        <i class="bi bi-clock-history"></i>
                                        {{ $course->hour }}
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div class="card-footer bg-white border-0 pt-0 pb-3">
                                <a href="{{ route('single_course', $course->slug) }}" class="btn btn-sm btn-primary w-100">
                                    مشاهده جزئیات
                                </a>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="{{ route('single_course', $course->slug) }}">{{ $course->title }}</a>
                                </h5>
                                <p class="card-text">قیمت: {{ number_format($course->price) }} تومان</p>

                                <form action="{{ route('cart.add', $course->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-primary btn-sm">افزودن به سبد خرید</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $courses->links() }}
            </div>
        @endif
    </div>
@endsection

@push('styles')
    <style>
        .course-cover{
            width:100%;
            height:200px;
            object-fit:cover;
            border-top-left-radius:.5rem;
            border-top-right-radius:.5rem;
            background:#f7f7f7;
        }
        .bg-purple{ background-color:#6f42c1 !important; }
        .text-purple{ color:#6f42c1 !important; }
        .bg-opacity-10{ opacity:.1; }
    </style>
@endpush
