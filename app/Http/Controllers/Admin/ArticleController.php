<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->get();
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.form', ['article' => new Article()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'required|string|max:100',
            'content'      => 'required|string',
            'excerpt'      => 'nullable|string|max:400',
            'image'        => 'nullable|image|max:5120',
            'author'       => 'required|string|max:100',
            'published_at' => 'required|date',
            'is_published' => 'boolean',
        ]);

        $data['slug']         = Article::generateSlug($data['title']);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('articles', 'public');
        }

        if (!$data['excerpt'] && $data['content']) {
            $data['excerpt'] = mb_substr(strip_tags($data['content']), 0, 200) . '...';
        }

        Article::create($data);
        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.form', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'required|string|max:100',
            'content'      => 'required|string',
            'excerpt'      => 'nullable|string|max:400',
            'image'        => 'nullable|image|max:5120',
            'author'       => 'required|string|max:100',
            'published_at' => 'required|date',
            'is_published' => 'boolean',
        ]);

        $data['slug']         = Article::generateSlug($data['title'], $article->id);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            if ($article->image) Storage::disk('public')->delete($article->image);
            $data['image'] = $request->file('image')->store('articles', 'public');
        } else {
            unset($data['image']);
        }

        $article->update($data);
        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        if ($article->image) Storage::disk('public')->delete($article->image);
        $article->delete();
        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus.');
    }

    public function toggle(Article $article)
    {
        $article->update(['is_published' => !$article->is_published]);
        $label = $article->is_published ? 'diterbitkan' : 'dijadikan draft';
        return back()->with('success', "Artikel berhasil {$label}.");
    }
}
