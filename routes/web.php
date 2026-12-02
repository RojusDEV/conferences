<?php

use App\Http\Controllers\ArticlesController;
use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/contact', [HomeController::class, 'contact'])->name('home.contact');
Route::get('/about', \App\Http\Controllers\AboutController::class);
Route::resource('articles', ArticlesController::class)->only(['index', 'show', 'create', 'store']);







//Route::prefix('articles')->name('articles.')->group(function () {
//    Route::get('recent/{days?}', function ($days = 31) {
//        return "Article from $days days ago";
//    })->name('recent');
//
//    Route::get('{id}', function ($articleId) {
//        $articles = [
//            1 => [
//                'title' => 'First article',
//                'content' => 'First article text 123123'
//            ],
//            2 => [
//                'title' => 'Second article',
//                'content' => 'Second article text 123123'
//            ]
//        ];
//
//        return view('articles.show', ['article' => $articles[$articleId]]);
//    })->name('show');
//});

// Uzduotis

$posts = [
    1 => [
        "id" => 1,
        "title" => "Article 1",
        "content" => "Article 1 content",
        "is_new" => false,
        "authors" => [
            ["id" => 1, "name" => "John", "surname" => "Doe"],
            ["id" => 2, "name" => "Jane", "surname" => "Poe"],
        ],
    ],
    2 => [
        "id" => 2,
        "title" => "Article 2",
        "content" => "Article 2 content",
        "is_new" => true,
        "authors" => [
            ["id" => 1, "name" => "John", "surname" => "Doe"],
        ],
    ],
];
// 1 uzduotis
//Route::get('/', function () use ($posts) {
//    $response = '';
//    foreach ($posts as $post) {
//        $response .= "<h3>{$post['title']}</h3><p>{$post['content']}</p>";
//    }
//    return $response;
//})->name('home.index');


// Grouping: /posts/... ir pavadinimai posts.*
Route::prefix('posts')->name('posts.')->group(function () use ($posts) {
    // 2 uzduotis
    Route::view('/', 'posts.index', ['posts' => $posts])->name('index');

    Route::get('newest/{isNew?}', function (bool $isNew = false) use ($posts) {
        $formattedPosts = [];

        if ($isNew) {
            foreach ($posts as $post) {
                if ($post['is_new']) {
                    $formattedPosts[] = $post;
                }
            }
        } else {
            $formattedPosts = $posts;
        }

        return view('posts.index', ['posts' => $formattedPosts]);
    })->name('newest');

    // 3 uzduotis
    Route::get('{id}', function ($postId) use ($posts) {
        abort_if(!isset($posts[$postId]), 404);

        return view('posts.show', ['post' => $posts[$postId]]);
    })->name('show');

    // 4 uzduotis
    Route::get('{id}/author/{author}', function (int $postId, int $authorId) use ($posts) {
        abort_if(!isset($posts[$postId]['authors'][$authorId]), 404);

        return view('posts.author', ['post' => $posts[$postId], 'author' => $posts[$postId]['authors'][$authorId]]);
    })->name('author');
});






















//
////1 uzduotis
//Route::get('/posts', function () use ($posts) {
//    $response = '';
//
//    foreach($posts as $post) {
//        $response .= "<h3>{$post['title']}</h3><p>{$post['content']}</p>";
//    }
//
//    return $response;
//});
//
////3 uzduotis
//
//Route::get('/posts/{postId}/{authorId}', function ($postId, $authorId) use ($posts) {
//    $author = $posts[$postId]['authors'][$authorId];
//    if(isset($author)) {
//        return "<h3>{$posts[$postId]['title']} </h3><p>Author: {$author['name']} {$author['surname']}</p>";
//    }
//    return 'Post not found';
//});
