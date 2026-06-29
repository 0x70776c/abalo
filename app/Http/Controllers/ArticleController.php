<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ArticleController extends Controller
{
    public function create() {
        return view('newarticle');
    }
    public function store(Request $request) {
        if (empty($request->name) || !$request->price || $request->price <= 0) {
            return response('Fehler: Name darf nicht leer sein und Preis muss größer als 0 sein.', 400);
        }
        try {
            \Illuminate\Support\Facades\DB::table('ab_article')->insert([
                'ab_name'        => $request->name,
                'ab_price' => (int) ($request->price * 100),
                'ab_description' => $request->description ?? '',
                'ab_creator_id'  => 1,
                'ab_createdate'  => now(),
            ]);
            return response('Erfolgreich', 200);
        } catch (\Exception $e) {
            return response('Fehler: ' . $e->getMessage(), 500);
        }
    }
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
    public function search(\Illuminate\Http\Request $request) {
        $searchTerm = $request->query('search', '');
        $page = (int) $request->query('page', 1); // Standardmäßig Seite 1
        $limit = 5; // Genau 5 Artikel pro Seite
        $offset = ($page - 1) * $limit;
        $query = \Illuminate\Support\Facades\DB::table('ab_article')
            ->join('ab_user', 'ab_article.ab_creator_id', '=', 'ab_user.id')
            ->select('ab_article.*', 'ab_user.ab_name as creator_name');
        if ($searchTerm !== '') {
            $query->where('ab_article.ab_name', 'ILIKE', '%' . $searchTerm . '%');
        }
        $total = $query->count();
        $articles = $query->skip($offset)->take($limit)->get();
        return response()->json([
            'data' => $articles,
            'total' => $total
        ], 200);
    }
    //testsuche http://localhost:8000/api/articles?search=lade
    public function apiStore(\Illuminate\Http\Request $request) {
        if (empty($request->name) || $request->price <= 0) {
            return response()->json(['error' => 'Fehler: Name leer oder Preis <= 0'], 400);
        }
        $id = \DB::table('ab_article')->insertGetId([
            'ab_name'        => $request->name,
            'ab_price'       => (int) ($request->price * 100),
            'ab_description' => $request->description ?? '',
            'ab_creator_id'  => 1,
            'ab_createdate'  => now(),
        ]);
        return response()->json(['id' => $id]);
    }/*
fetch('/api/articles', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'name=testart&price=6.7'
})
.then(res => res.json())
.then(data => console.log(data));*/
}
