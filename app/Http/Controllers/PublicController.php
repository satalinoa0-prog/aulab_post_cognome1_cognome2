<?php

namespace App\Http\Controllers;

use App\Mail\CareerRequestMail;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class PublicController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth', except: ['homepage']),
        ];
    }

    public function homepage()
    {
        $articles = Article::where('is_accepted', true)->orderBy('created_at', 'desc')->get();
        return view('welcome', compact('articles'));
    }
 public function search(Request $request)
{
    $query = $request->input('query');
    
    $articles = Article::search($query)->get()->where('is_accepted', true);

    $categoryArticles = Article::where('is_accepted', true)
        ->whereHas('category', function($q) use ($query) {
            $q->where('name', 'like', '%' . $query . '%');
        })->get();

    $articles = $articles->merge($categoryArticles)->unique('id');

    return view('article.search-results', compact('articles', 'query'));
}


    public function careers()
    {
        return view('careers');
    }

    public function careersSubmit(Request $request)
    {
        $request->validate([
            'role' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        $user = Auth::user();
        $role = $request->role;
        $email = $request->email;
        $message = $request->message;

        $info = compact('user', 'role', 'email', 'message');

        Mail::to('admin@theaulabpost.it')->send(new CareerRequestMail($info));

        switch ($role) {
            case 'admin':
                $user->is_admin = null;
                break;
            case 'revisor':
                $user->is_revisor = null;
                break;
            case 'writer':
                $user->is_writer = null;
                break;
        }

        $user->update();

        return redirect()->route('homepage')->with('success', 'Richiesta inviata con successo! Verrai contattato al più presto.');
    }
}