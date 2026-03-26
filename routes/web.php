<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



// ----- Регистрация ---------

// Вывод страницы с формой регистрации
Route::get('register', 'UserController@create')->name('user.create');
// Логика регистрации
Route::post('registered', 'UserController@store')->name('user.store');

// ------------ Авторизация ----------

// Вывод страницы с формой авторизации
Route::get('login', 'UserController@indexLogin')->name('user.indexLogin');
// Логика авторизации
Route::post('logined', 'UserController@login')->name('user.login');
// Логика выхода из учетной записи
Route::get('logout', 'UserController@logout')->name('user.logout');


// ----------------------- Стартовая страница -------------

//Вывод стартовой страницы сразу
Route::get('/', 'HomeController@home')->name('home.home');

// Вывод стартовой страницы
Route::get('home', 'HomeController@home')->name('home.home');
// Логика отзывов
Route::post('/home/review', 'HomeController@store')->name('reviewStore');
// Логика удаления отзывов
Route::post('/reviews/{review}/destroy', 'HomeController@destroy')->name('review.destroy');
// Вывод страницы редактирование
Route::post('reviews/{review}/edit', 'HomeController@edit')->name('review.edit');
// Логика редактирования
Route::post('reviews/{review}', 'HomeController@update')->name('review.update');


// ----------------------- Категории -------------

// Вывод страницы со всеми категориями
Route::get('categories', 'CategoryController@index')->name('category.index');
// Логика удаления категории
Route::post('categories/{category}/destroy', 'CategoryController@destroy')->name('category.destroy');
// Логика создания новой категории
Route::post('categories/store', 'CategoryController@store')->name('category.store');
// Вывод страницы редактирование
Route::post('categories/{category}/edit', 'CategoryController@edit')->name('category.edit');
// Логика редактирования
Route::post('categories/{category}', 'CategoryController@update')->name('category.update');


// ----------------------- Товары -------------

// Вывод страницы со всеми товарами
Route::get('products', 'ProductController@index')->name('product.index');
// Вывод страницы с формой добавления товара
Route::get('products/create', 'ProductController@create')->name('products.create');
// Логика добавления товара
Route::post('products/create/store', 'ProductController@store')->name('products.store');
// Логика удаления товара
Route::post('products/{product}/destroy', 'ProductController@destroy')->name('products.destroy');
// Логика добавления товара в таблицу КОРЗИНА
Route::post('products/addToBox/{product}', 'ProductController@addToBox')->name('products.addToBox');


// ----------------------- Корзина -------------
// Вывод страницы с публикациями ПОЛЬЗОВАТЕЛЯ
Route::get('box/{user}', 'BoxController@index')->name('box.index');
// Логика удаления товара из корзины
Route::post('box/{box}/destroy', 'BoxController@destroy')->name('box.destroy');
// Логика оформления заказа
Route::post('box/offer', 'BoxController@offer')->name('box.offer');
