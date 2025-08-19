<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });



Route :: get('/', function(){
    return view('shop');
});


Route :: get('/', function(){
    return view('cart');
});

Route :: get('/', function(){
    return view('home');
});

Route :: get('/', function(){
    return view('shop');
})->name('shop');


Route :: get('/', function(){
    return view('cart');
})->name('cart');

Route :: get('/', function(){
    return view('home');
})->name('home');

