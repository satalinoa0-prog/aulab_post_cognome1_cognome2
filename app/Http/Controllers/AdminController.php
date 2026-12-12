<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $adminRequests = User::where('is_admin', NULL)->get();
        $revisorRequests = User::where('is_revisor', NULL)->get();
        $writerRequests = User::where('is_writer', NULL)->get();
        $tags = Tag::all();
        $categories = Category::all();

        return view('admin.dashboard', compact('adminRequests', 'revisorRequests', 'writerRequests', 'tags', 'categories'));
    }

    // PAGINA 47 - ATTIVA RUOLI
    public function setAdmin(User $user)
    {
        $user->is_admin = true;
        $user->save();
        return redirect(route('admin.dashboard'))->with('message', 'Hai correttamente reso amministratore l\'utente scelto');
    }

    public function setRevisor(User $user)
    {
        $user->is_revisor = true;
        $user->save();
        return redirect(route('admin.dashboard'))->with('message', 'Hai correttamente reso revisore l\'utente scelto');
    }

    public function setWriter(User $user)
    {
        $user->is_writer = true;
        $user->save();
        return redirect(route('admin.dashboard'))->with('message', 'Hai correttamente reso redattore l\'utente scelto');
    }

    // GESTIONE TAG - PAGINA 51
    public function editTag(Tag $tag)
    {
        return view('admin.editTag', compact('tag'));
    }

    public function updateTag(Request $request, Tag $tag)
    {
        $request->validate([
            'name' => 'required|min:3|unique:tags,name,' . $tag->id,
        ]);
        $tag->update(['name' => $request->name]);
        return redirect(route('admin.dashboard'))->with('message', 'Tag aggiornato con successo');
    }

    public function deleteTag(Tag $tag)
    {
        $tag->delete();
        return redirect(route('admin.dashboard'))->with('message', 'Tag eliminato con successo');
    }

    // GESTIONE CATEGORIE
    public function editCategory(Category $category)
    {
        return view('admin.editCategory', compact('category'));
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|min:3|unique:categories,name,' . $category->id,
        ]);
        $category->update(['name' => $request->name]);
        return redirect(route('admin.dashboard'))->with('message', 'Categoria aggiornata con successo');
    }

    public function deleteCategory(Category $category)
    {
        $category->delete();
        return redirect(route('admin.dashboard'))->with('message', 'Categoria eliminata con successo');
    }
}