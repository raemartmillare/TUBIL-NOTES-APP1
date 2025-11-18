<?php

use App\Http\Controllers\NoteController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;

Route::get('/', [NoteController::class, 'index']);

Route::resource('notes', NoteController::class);
Route::resource('categories', CategoryController::class);
Route::resource('tags', TagController::class);
