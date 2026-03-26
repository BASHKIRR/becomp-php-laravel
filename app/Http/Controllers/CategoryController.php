<?php

namespace App\Http\Controllers;

use App\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\UnauthorizedException;

class CategoryController extends Controller
{
    // ------------- ДОБАВЛЕНИЕ ----------

    // Логика создания новой категории
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories'
        ]);

        Category::create([
            'name' => $request->name
        ]);


        return back()->with(['message' => 'Категория добавлена']);
    }


    // ------------ ВЫВОД ТОВАРОВ ---------

    // Вывод страницы со всеми категорями
    public function index()
    {
        if (!Auth::user()->is_admin)
            throw new UnauthorizedException('Access denied');

        $categories = new Category();
        return view('categories', [
            'categories' => $categories->paginate(5)
        ]);
    }


    // ------------- УДАЛЕНИЕ ----------

    // Логика удаления
    public function destroy(Category $category)
    {
        if (!Auth::user()->is_admin)
            throw new UnauthorizedException('Access denied');

        $category->delete();
        return back()->with(['message' => 'Категория удалена']);
        //return redirect('categories');
    }


    // --------- Редактирование ------

    // Вывод страницы редактирования
    public function edit(Category $category)
    {
        return view('categoriesEdit', [
            'category' => $category
        ]);
    }

    // Логика редактирования
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $category->update([
            'name' => $request->name
        ]);

        return redirect('/categories');
    }
}
