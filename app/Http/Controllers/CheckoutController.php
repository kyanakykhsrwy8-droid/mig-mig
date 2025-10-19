<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CartItem;   // اگر سبد خریدت با DB است

class CheckoutController extends Controller
{
    public function index()
    {
        $items = CartItem::where('user_id', Auth::id())->with('course')->get();
        $total = $items->sum(function ($i) {
            return $i->price * $i->quantity;
        });
        return view('checkout.index', compact('items','total'));
    }

    public function process(Request $request)
    {
        // اینجا معمولاً به درگاه می‌روی؛ فعلاً شبیه‌سازی پرداخت موفق:
        $items = CartItem::where('user_id', Auth::id())->get();
        if ($items->isEmpty()) {
            return back()->with('error', 'سبد خرید خالی است.');
        }

        // TODO: اگر خواستی Order بسازی، اینجا ثبت کن

        // خالی کردن سبد بعد از پرداخت
        CartItem::where('user_id', Auth::id())->delete();

        return redirect()->route('cart.index')->with('success', 'پرداخت با موفقیت انجام شد.');
    }
}
