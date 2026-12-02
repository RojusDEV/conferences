<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticlesController extends Controller
{

    /**
     * @var array
     */

    protected array $articles = [
        1=> [
            'title' => 'First article',
            'content' => 'Lorem ipsum dolor sit amet.'
        ],
        2 => [
            'title' => 'Second article',
            'content' => "Loram ixuii"
        ]
    ];

    /**
     * Display a listing of the resource
     *
     * @return View
     */
    public function index(): View
    {
        $article = new Article();

        return view('articles.index', ['articles' => $article->all()]);
    }

    public function create(): View
    {
        return \view('articles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $article = new Article();
        $article->title = $request->input('title');
        $article->content = $request->input('content');
        $article->save();

        return redirect()->route('articles.show', ['id' => $article->id]);
    }

    public function show(int $id): View
    {
        return view('articles.show', ['article' => Article::findOrFail($id)]);
    }
}
