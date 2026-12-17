<?php

\Illuminate\Support\Facades\Route::post('/sesion/actividad', function () {
    abort_unless(auth()->check(), 401);
    return response()->noContent();
})->name('tele.activity');
