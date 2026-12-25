<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use Intervention\Image\Facades\Image as Image;

class ArticleController extends Controller
{
    public function index() 
    {   
       $data['articles'] = Article::with('user')->latest()->get();
       $data['categories'] = $this->categories();

       return view('view-articles', $data );

    }

    public function read_article(Request $request)
    { 
        $slug = urldecode(request()->segment(3));
        $data['article'] = Article::where('slug', $slug)->first();
        abort_unless((bool) $data['article'], 404);
        $data['categories'] = json_decode((string) $data['article']->category) ?: [];
        $data['previous'] = Article::where('created_at', '<', $data['article']->created_at)->latest()->first();
        $data['next'] = Article::where('created_at', '>', $data['article']->created_at)->oldest()->first();
        return view('read-article', $data);
    }

    public function upload_article_image(Request $request){
 
        $mainImage = $request->file('file');
        $filename = time().'.'.$mainImage->extension();
        Image::make($mainImage)->save('storage/image/articles/'.$filename);
        return json_encode(['location' => asset('storage/image/articles/'.$filename) ]);
        exit;
    }

    public function article_search(Request $request)
    {
        // Read from the route by name: the first route parameter is {language}
        $category = $request->route('search');
        $articles = Article::with('user')->latest();

        if (filled($category)) {
            $articles->whereJsonContains('category', $category);
        } else {
            $term = '%'.$request->input('search_term').'%';
            $articles->where(fn ($q) => $q->where('title', 'like', $term)->orWhere('acontent', 'like', $term));
        }

        return view('view-articles', [
            'articles' => $articles->get(),
            'categories' => $this->categories(),
        ]);
    }

    /* Categories in use, for the filter on the articles page */
    private function categories()
    {
        return Article::pluck('category')
            ->flatMap(fn ($c) => json_decode((string) $c) ?: [])
            ->filter(fn ($c) => filled($c) && $c !== 'featured')
            ->unique()->sort()->values();
    }
    
}
