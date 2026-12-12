<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class RevisorController extends Controller
{
    public function dashboard()
    {
        $article = Article::where('is_accepted', NULL)->orderBy('created_at', 'desc')->first();

        return view('revisor.dashboard', compact('article'));
    }

    public function acceptArticle(Article $article)
    {
        $article->is_accepted = true;
        $article->save();
        return redirect(route('revisor.dashboard'))->with('message', 'Hai accettato l\'articolo scelto');
    }

    public function rejectArticle(Article $article)
    {
        $article->is_accepted = false;
        $article->save();
        return redirect(route('revisor.dashboard'))->with('message', 'Hai rifiutato l\'articolo scelto');
    }
}