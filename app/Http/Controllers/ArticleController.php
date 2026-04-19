<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $query = DB::table('ab_article');

        if ($search) {
            // ILIKE ist Postgres-spezifisch für Case-Insensitive Suche Quelle: Gemini AI
            $query->where('ab_name', 'ILIKE', '%' . $search . '%');
        }

        $articles = $query->get();

        return view('articles', ['articles' => $articles, 'search' => $search]);
    }
}
