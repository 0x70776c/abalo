<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ShoppingCartController;
use Illuminate\Http\Request;
use App\Events\TestMessage;
use App\Events\MaintenanceEvent;
use App\Events\ArticleSold;
use Illuminate\Support\Facades\DB;
use App\Events\ArticlePromoted;
use Illuminate\Support\Facades\Auth;


Route::get('/login', [App\Http\Controllers\AuthController::class, 'loginView'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);

Route::get('/register', [App\Http\Controllers\AuthController::class, 'registerView'])->name('register');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);

Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
Route::get('/isloggedin', [App\Http\Controllers\AuthController::class, 'isloggedin'])->name('haslogin');
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/newarticle', [ArticleController::class, 'create'])->name('articles.create')->middleware('auth');
Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store')->middleware('auth');
Route::get('/api/articles', [ArticleController::class, 'search']);

Route::get('/dashboard', function () {
    if (!Auth::check() || Auth::user()->ab_name !== 'admin') {
        return redirect('/');
    }
    return view('dashboard');
});

Route::post('/api/articles', [ArticleController::class, 'apiStore']);


Route::post('/api/shoppingcart', [ShoppingCartController::class, 'add']);
Route::delete('/api/shoppingcart/{cartId}/articles/{articleId}', [ShoppingCartController::class, 'remove']);
Route::get('/api/shoppingcart', [ShoppingCartController::class, 'getCart']);

Route::get('/newsite', function () {
    return view('newsite');
});

Route::get('/checkout', function () {
    return view('checkout');
});

Route::get('/', function () {
    return view('welcome');
});


Route::post('/api/send-ws-message', function (Request $request) {
    broadcast(new TestMessage($request->input('msg'), $request->input('id')));
    return response()->json(['status' => 'Message broadcasted']);
})->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);


Route::get('/admin/trigger-maintenance', function () {
    broadcast(new MaintenanceEvent());
    return "Wartungs-Nachricht wurde erfolgreich an alle User gesendet!";
});


Route::post('/api/articles/{id}/promote', function ($id) {
    $article = DB::table('ab_article')->where('id', $id)->first();

    if (!$article) return response()->json(['error' => 'Artikel fehlt'], 404);

    $seller = DB::table('ab_user')->where('id', $article->ab_creator_id)->first();

    broadcast(new ArticlePromoted($article->id, $article->ab_name, $seller->ab_name));

    return response()->json(['status' => 'Angebot wurde rausgeschickt!']);
});

Route::post('/api/articles/{id}/sold', function ($id) {
    $article = DB::table('ab_article')->where('id', $id)->first();

    if (!$article) {
        return response()->json(['error' => 'Artikel nicht gefunden'], 404);
    }

    broadcast(new ArticleSold($article->ab_name, 'admin'));

    return response()->json(['status' => 'Verkaufsmeldung an visitor gesendet!']);
})->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

/*
Route::post('/api/articles/{id}/sold', function ($id) {
    $article = DB::table('ab_article')->where('id', $id)->first();

    if (!$article) return response()->json(['error' => 'Artikel fehlt'], 404);

    $seller = DB::table('ab_user')->where('id', $article->ab_creator_id)->first();

    broadcast(new ArticleSold($article->ab_name, $seller->ab_name));

    return response()->json(['status' => 'Meldung an ' . $seller->ab_name . ' gesendet!']);
})->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
*/
