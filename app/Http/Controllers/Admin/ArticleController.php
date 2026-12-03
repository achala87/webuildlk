<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /** Columns the list can be sorted by. */
    private const SORTABLE = ['title', 'image', 'created_at'];

    public function index(Request $request): View
    {
        $sort = in_array($request->query('sort'), self::SORTABLE, true) ? $request->query('sort') : null;
        $direction = $request->query('direction') === 'asc' ? 'asc' : 'desc';
        $search = trim((string) $request->query('search', ''));

        $articles = Article::query()
            ->with('user')
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->when($sort, fn ($query) => $query->orderBy($sort, $direction), fn ($query) => $query->latest('id'))
            ->paginate(50)
            ->withQueryString();

        return view('admin.articles.index', compact('articles', 'sort', 'direction', 'search'));
    }

    public function create(): View
    {
        return view('admin.articles.form', ['article' => new Article()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image'] = $request->hasFile('image')
            ? $request->file('image')->store('image/articles', 'public')
            : '0';
        $data['user_id'] = $request->user()->id;

        Article::create($data);

        return redirect()->route('admin.articles.index')->with('status', 'Article created.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.form', compact('article'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('image/articles', 'public');
        }
        $data['user_id'] = $request->user()->id;

        $article->update($data);

        return redirect()->route('admin.articles.edit', $article)->with('status', 'Article updated.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('admin.articles.index')->with('status', 'Article deleted.');
    }

    /**
     * Validate the form and shape it for the articles table.
     *
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'acontent' => ['required', 'string', 'min:30'],
            'image' => ['nullable', 'image', 'max:5120'],
            'seo_description' => ['nullable', 'string', 'max:250'],
            'seo_keywords' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'language' => ['nullable', 'in:en,si,tm'],
        ]);

        // Categories arrive as "Economy,Politics" from the tags input and are stored as a JSON array.
        $categories = array_values(array_filter(array_map('trim', explode(',', $data['category'] ?? ''))));
        $data['category'] = json_encode($categories);

        unset($data['image']);

        return $data;
    }
}
