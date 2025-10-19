
@extends('index')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4 text-center">صفحه پرداخت</h2>

        <!-- اینجا می‌توانید اطلاعات سبد خرید و جزئیات پرداخت را نمایش دهید -->
        <p>در اینجا اطلاعات سبد خرید و پرداخت شما نمایش داده خواهد شد.</p>

        <!-- فرم پرداخت -->
        <form action="{{ route('payment.process') }}" method="POST">
            @csrf
            <button class="btn btn-success">پرداخت</button>
        </form>
    </div>
@endsection
