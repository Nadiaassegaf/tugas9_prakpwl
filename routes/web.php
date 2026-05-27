<?php

use App\Http\Controllers\MahasiswaController;
use App\Models\Bookshelf;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/bookshelf', function () {
    $bookshelves = Bookshelf::all();
    return view('Bookshelf.index', compact('bookshelves'));
});

Route::get('/bookshelf/create', function () {
    return view('Bookshelf.create');
});

Route::post('/bookshelf/store', function (Request $request) {

    Bookshelf::create([
        'code' => $request->code,
        'name' => $request->name,
    ]);

    return redirect('/bookshelf');

});

Route::get('/bookshelf/edit/{id}', function ($id) {

    $bookshelf = Bookshelf::find($id);

    return view('Bookshelf.edit', compact('bookshelf'));

});

Route::put('/bookshelf/update/{id}', function (Request $request, $id) {

    $bookshelf = Bookshelf::find($id);

    $bookshelf->update([
        'code' => $request->code,
        'name' => $request->name,
    ]);

    return redirect('/bookshelf');

});

Route::delete('/bookshelf/delete/{id}', function ($id) {

    $bookshelf = Bookshelf::find($id);

    $bookshelf->delete();

    return redirect('/bookshelf');

});