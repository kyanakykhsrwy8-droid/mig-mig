<?php
// app/Http/Controllers/CartController.php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
// نمایش سبد خرید
public function index()
{
$cartItems = CartItem::where('user_id', Auth::id())->get();
return view('cart.index', compact('cartItems'));
}

// اضافه کردن محصول به سبد خرید
public function addToCart($courseId)
{
$course = Course::findOrFail($courseId);

// چک کردن اینکه محصول قبلاً در سبد خرید وجود داشته باشد یا نه
$existingCartItem = CartItem::where('user_id', Auth::id())
->where('course_id', $courseId)
->first();

if ($existingCartItem) {
// اگر وجود داشت، تعداد را افزایش بده
$existingCartItem->quantity++;
$existingCartItem->save();
} else {
// اگر محصول جدید است، آن را اضافه کن
CartItem::create([
'user_id' => Auth::id(),
'course_id' => $courseId,
'quantity' => 1,
'price' => $course->price,
]);
}

return redirect()->route('cart.index')->with('success', 'دوره به سبد خرید اضافه شد.');
}

// حذف محصول از سبد خرید
public function removeFromCart($courseId)
{
$cartItem = CartItem::where('user_id', Auth::id())
->where('course_id', $courseId)
->first();

if ($cartItem) {
$cartItem->delete();
}

return redirect()->route('cart.index')->with('success', 'دوره از سبد خرید حذف شد.');
}

// حذف تمام اقلام از سبد خرید
public function clearCart()
{
CartItem::where('user_id', Auth::id())->delete();
return redirect()->route('cart.index')->with('success', 'سبد خرید خالی شد.');
}
}
