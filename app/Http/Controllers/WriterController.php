<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class WriterController extends Controller
{
    public function dashboard()
    {
        $articles = Article::where('user_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();
        return view('writer.dashboard', compact('articles'));
    }

    public function edit(Article $article)
    {
        if ($article->user_id != Auth::user()->id) {
            return redirect(route('writer.dashboard'))->with('message', 'Non puoi modificare articoli di altri!');
        }

        $categories = Category::all();
        $tags = Tag::all();
        return view('writer.edit', compact('article', 'categories', 'tags'));
    }

    public function update(Request $request, Article $article)
    {
        if ($article->user_id != Auth::user()->id) {
            return redirect(route('writer.dashboard'))->with('message', 'Non puoi modificare articoli di altri!');
        }

        $request->validate([
            'title' => 'required|min:5|unique:articles,title,' . $article->id,
            'subtitle' => 'required|min:5',
            'body' => 'required|min:10',
            'category' => 'required',
            'tags' => 'required|array',
        ]);

        $article->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'body' => $request->body,
            'category_id' => $request->category,
            'is_accepted' => NULL,
            'slug' => Str::slug($request->title),
        ]);

        $article->tags()->sync($request->tags);

        return redirect(route('writer.dashboard'))->with('message', 'Articolo aggiornato con successo, tornerà in revisione');
    }

    public function destroy(Article $article)
    {
        if ($article->user_id != Auth::user()->id) {
            return redirect(route('writer.dashboard'))->with('message', 'Non puoi cancellare articoli di altri!');
        }

        $article->tags()->detach();
        $article->delete();

        return redirect(route('writer.dashboard'))->with('message', 'Articolo cancellato con successo');
    }
}