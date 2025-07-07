<?php

use App\Notifications\TestNotification;
use Illuminate\Support\Facades\Route;
use App\Notifications\InvoicePaid;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/notification', function () {
    $invoice = \App\Models\Invoice::find(1);

    $user = User::find(1);
    //dd($user->name);

    $user->notify(new TestNotification($user, $invoice));


});

//precisa usar o model user


