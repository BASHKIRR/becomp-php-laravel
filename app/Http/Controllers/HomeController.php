<?php

namespace App\Http\Controllers;

use App\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\UnauthorizedException;

class HomeController extends Controller
{
    // Вывод главной страницы
    public function home()
    {
        $reviews = new Review();
        $reviewsCount = Review::all();
        return view('home',
            ['reviews' => $reviews->orderByDesc('created_at')->paginate(5)],
            ['reviewsCount' => $reviewsCount->count()]
        );
    }

    // Логика отзывов
    public function store(Request $request)
    {
        if (!Auth::user())
            return back()->with(['messageNotAuth' => 'Войдите, чтобы оставить отзыв']);

        $request->validate([
            'name' => 'required',
            'title' => 'required',
            'text' => 'required'
        ]);

        Review::create([
            'name' => $request->name,
            'title' => $request->title,
            'text' => $request->text
        ]);

        return back()->with(['message' => 'Отзыв добавлен']);
    }


    // Логика удаления
    public function destroy(Review $review)
    {
        if (!Auth::user()->is_admin)
            throw new UnauthorizedException('Доступ запрещен');

        $review->delete();
        return back()->with(['message' => 'Отзыв удален']);
    }

    // Вывод страницы редактирования
    public function edit(Review $review)
    {
        return view('reviewEdit', [
            'review' => $review
        ]);
    }

    // Логика редактирования
    public function update(Request $request, Review $review)
    {
        $request->validate([
            'name' => 'required',
            'title' => 'required',
            'text' => 'required'
        ]);

        $review->update([
            'name' => $request->name,
            'title' => $request->title,
            'text' => $request->text
        ]);

        return redirect('/home');
    }
}
