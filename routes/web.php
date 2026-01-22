<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});

// $router->group(['prefix' => 'users'], function () use ($router) {
//     $router->get('/{id}', 'UserController@show');
// });

$router->group(['prefix' => 'posts'], function () use ($router) {
    $router->get('/', 'PostController@getAll');
    $router->get('/{id}', 'PostController@get');
});

$router->group(['middleware' => 'auth'], function () use ($router) {
    $router->group(['prefix' => 'posts'], function () use ($router) {
        $router->post('/', 'PostController@create');
        $router->put('/{id}', 'PostController@update');
        // $router->put('/{id}', [
        //     'middleware' => 'can:update,post',
        //     'uses' => 'PostController@update'
        // ]);
        $router->delete('/{id}', 'PostController@delete');

        $router->group(['prefix' => '{postId}/comments'], function () use ($router) {
            $router->post('/', 'CommentController@create');
            $router->put('/{id}', 'CommentController@update');
            $router->delete('/{id}', 'CommentController@delete');
        });

    });
});

$router->group(['prefix' => 'users'], function () use ($router) {
    $router->post('/authenticate', 'UserController@authenticate');
});

