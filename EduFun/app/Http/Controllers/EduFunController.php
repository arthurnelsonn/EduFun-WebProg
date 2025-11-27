<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;
use App\Models\Writer;

class EduFunController extends Controller
{
    public function index() {
        // Mengambil artikel terbaru
        $articles = Article::latest()->take(3)->get();
        return view('home', compact('articles'));
    }

    public function category($slug) {
        $category = Category::where('slug', $slug)->firstOrFail();
        $articles = $category->articles;
        return view('category', compact('category', 'articles'));
    }

    public function writers() {
        $writers = Writer::all();
        return view('writers', compact('writers'));
    }

    public function writerDetail($id) {
         $writer = Writer::with('articles')->findOrFail($id);
         return view('writer_detail', compact('writer'));
    }

    public function about() {
        return view('about');
    }

    public function popular() {
        // Challenge: Pagination 
        $articles = Article::paginate(3); 
        return view('popular', compact('articles'));
    }

    public function detail($slug) {
        $article = Article::where('slug', $slug)->firstOrFail();
        return view('detail', compact('article'));
    }
}
