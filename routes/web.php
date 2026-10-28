<?php

use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('home');
//});


Route::get('/', static function () {
    return 'Welcome to awesome site';
})->name('home.index');

Route::get('/contact', static function () {
    return 'contact';
}) -> name('home.contact');




//Grouping


Route::prefix('articles')->name('articles.')->group(function() {
    Route::get('{id}', function ($id) {
        return "Article $id";
    })-> where([
        'id' => '[0-9]+'
    ]) ->name('show');

    Route::get('recent/{days?}', function ($days = 31) {
        return "Article from $days days ago";
    })->name('recent');
});

// Uzduotis

$posts = [
    1 => [
        'title' => 'First article',
        'content' => 'First article content',
        'is_new' => true,
        'authors' => [
            1 => [
                'name' => 'John',
                'surname' => 'Doe'
            ],
        ],
    ],
    2=> [
        'title' => 'Second article',
        'content' => 'Second article content',
        'is_new' => false,
        'authors' => [
            1 => [
                'name' => 'Sam',
                'surname' => 'Smith'
            ],
        ],
    ]
];


//1 uzduotis
Route::get('/posts', function () use ($posts) {
    $response = '';

    foreach($posts as $post) {
        $response .= "<h3>{$post['title']}</h3><p>{$post['content']}</p>";
    }

    return $response;
});

//3 uzduotis

Route::get('/posts/{postId}/{authorId}', function ($postId, $authorId) use ($posts) {
    $author = $posts[$postId]['authors'][$authorId];
    if(isset($author)) {
        return "<h3>{$posts[$postId]['title']} </h3><p>Author: {$author['name']} {$author['surname']}</p>";
    }
    return 'Post not found';
});


//4 uzduotis

//Route::get('/posts/')


// 5 uzduotis

//Route::prefix('post')->name('post.')->group(function () use ($posts) {
//    // 1 uzduotis
//    Route::get('/', function () use ($posts) {
//        return view('')
//    })
//})

Route::get('/', static function () {
    return 'Welcome to awesome site';
})->name('home.index');

Route::get('/contact', static function () {
    return 'contact';
}) -> name('home.contact');

