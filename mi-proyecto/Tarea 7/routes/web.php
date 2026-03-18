<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ActivityController;

Route::resource('subjects', SubjectController::class);

Route::get('/', function () {
    return redirect()->route('subjects.index');
});

Route::get('activities/create/{subject_id}', 'ActivityController@create')->name('activities.create');
Route::post('activities', 'ActivityController@store')->name('activities.store');
Route::get('activities/{activity}/edit', 'ActivityController@edit')->name('activities.edit');
Route::put('activities/{activity}', 'ActivityController@update')->name('activities.update');
Route::delete('activities/{activity}', 'ActivityController@destroy')->name('activities.destroy');
