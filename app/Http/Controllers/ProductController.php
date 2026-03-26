<?php

namespace App\Http\Controllers;

use App\Box;
use App\Category;
use App\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\UnauthorizedException;

class ProductController extends Controller
{
    // ------------- ДОБАВЛЕНИЕ ----------

    // Вывод страницы с формой добавления товара
    public function create()
    {
        if (!Auth::user()->is_admin)
            throw new UnauthorizedException('Access denied');

        $categories = Category::all();

        return view('productsAdd', [
            'categories' => $categories
        ]);
    }

    // Логика добавления нового товара
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required',
            'rating' => 'required',
            'review' => 'required',
            'imagePath' => 'required|image|mimes:jpg,jpeg,png,bmp|max:10000k'
        ]);

        $imagePath = $request->file('imagePath')->store('uploads',  'public');

        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'discount' => $request->discount,
            'rating' => $request->rating,
            'review' => $request->review,
            'status' => $request->status,
            'imagePath' => $imagePath,
            'category_id' => $request->category_id
        ]);

        return redirect('products/create')->with(['message' => 'Товар добавлен']);
    }


    // ------------ ВЫВОД ТОВАРОВ ---------

    // Вывод страницы со всеми продуктами
    public function index(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'integer|exists:categories,id'
        ]);

        if (isset($validated["category_id"])) {
            $product = Product::where('category_id', $request->category_id)->get();
        }
        else {
            $product = Product::all();
        }
        $categories = Category::all();

        return view('products', [
            'products' => $product,
            'current_category' => $request->category_id,
            'categories' => $categories,
        ]);

    }


    // ------------- УДАЛЕНИЕ ----------

    // Логика удаления
    public function destroy(Product $product)
    {
        if (!Auth::user()->is_admin)
            throw new UnauthorizedException('Access denied');

        $product->delete();
        return back()->with(['message' => 'Товар удален']);
    }



    // Логика добавления товара в таблицу КОРЗИНА
    public function addToBox(Product $product)
    {
        if (!Auth::user())
            return back()->with(['messageNotAuth' => 'Войдите, чтобы добавить товар в корзину']);

        Box::create([
            'name' => $product->name,
            'price' => $product->price,
            'rating' => $product->rating,
            'user_id' => Auth::user()->id,
            'imagePath' => $product->imagePath
        ]);

        return back()->with(['message' => 'Товар добавлен в корзину']);
    }
}
