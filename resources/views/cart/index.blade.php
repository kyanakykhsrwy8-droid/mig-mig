

@extends('index')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4 text-center">سبد خرید</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($cartItems->isEmpty())
            <div class="alert alert-info">سبد خرید شما خالی است.</div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>عنوان دوره</th>
                        <th>تعداد</th>
                        <th>قیمت</th>
                        <th>عملیات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($cartItems as $cartItem)
                        <tr>
                            <td>{{ $cartItem->course->title }}</td>
                            <td>{{ $cartItem->quantity }}</td>
                            <td>{{ number_format($cartItem->price * $cartItem->quantity) }} تومان</td>
                            <td>
                                <a href="{{ route('cart.remove', $cartItem->course->id) }}" class="btn btn-danger btn-sm">حذف</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('cart.clear') }}" class="btn btn-warning">خالی کردن سبد خرید</a>
                    <a href="{{ route('checkout') }}" class="btn btn-success">پرداخت</a>
                </div>
            </div>
        @endif
    </div>
@endsection
