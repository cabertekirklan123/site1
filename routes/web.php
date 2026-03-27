<?php

/** @var \Laravel\Lumen\Routing\Router $router */

$router->get('/', function () use ($router) {
    return $router->app->version();
});

$router->group(['prefix' => 'api'], function () use ($router) {
    $router->get('/users', 'UserController@index');      // get all users
    $router->post('/users', 'UserController@add');       // create new user
    $router->get('/users/{id}', 'UserController@show');  // get user by id
    $router->put('/users/{id}', 'UserController@update'); // update user
    $router->patch('/users/{id}', 'UserController@update'); // partial update
    $router->delete('/users/{id}', 'UserController@delete'); // delete user
    
    // FIXED: Remove "/api/" from this line
    $router->get('/userjob/{id}', 'UserJobController@show');
});