<?php

app()->get('/', 'HomeController@index');

app()->group('/auth', function () {
    app()->get('/login', ['middleware' => 'auth.guest', 'AuthController@showLogin']);
    app()->post('/login', ['middleware' => 'auth.guest', 'AuthController@login']);
    app()->get('/logout', 'AuthController@logout');
});

app()->group('/user', function () {
    app()->get('/signup', ['middleware' => 'auth.guest', 'UserController@signup']);
    app()->post('/create', ['middleware' => 'auth.guest', 'UserController@store']);

    app()->get('/', ['middleware' => 'auth.required', 'UserController@index']);
    app()->post('/delete', ['middleware' => 'auth.required', 'UserController@destroy']);
});

app()->group('/order', ['middleware' => 'auth.required', function () {
    app()->get('/', 'OrderController@index');
    app()->post('/create', 'OrderController@store');
    app()->get('/show', 'OrderController@show');
    app()->get('/{id:[0-9]+}/edit', 'OrderController@edit');
    app()->post('/{id:[0-9]+}/update', 'OrderController@update');
    app()->post('/{id:[0-9]+}/delete', 'OrderController@destroy');
}]);
