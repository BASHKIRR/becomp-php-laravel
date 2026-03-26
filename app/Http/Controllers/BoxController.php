<?php

namespace App\Http\Controllers;

use App\Box;
use App\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\UnauthorizedException;
use function GuzzleHttp\Promise\is_rejected;

class BoxController extends Controller
{
    // Вывод страницы корзины
    public function index()
    {
        return view('box' , [
            'boxes' => Box::all()->where('user_id', '=', Auth::user()->id),
            'totalPrice' => Box::where('user_id', '=', Auth::user()->id)->sum('price')
        ]);
    }

    // Логика удаления
    public function destroy(Box $box)
    {
        $box->delete();
        return back();
    }

    // Логика оформления заказа
    public function offer(Box $box)
    {
        $user = DB::table('boxes')->where('user_id', '=', Auth::user()->id)->first();

        if (!$user) {
            return back()->with(['messageNotAuth' => 'В вашей корзине пусто']);
        }

        if($user) {
            DB::table('boxes')->where('user_id', '=', Auth::user()->id)->delete();
            return back()->with(['message' => 'Ваш заказ оформлен и ожидает в пункте выдачи']);
        }

    }

}
