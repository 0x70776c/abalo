<?php


namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;

class ShoppingCartController extends Controller {
    private function getOrCreateCartId() {
        $cart = DB::table('ab_shoppingcart')->where('ab_creator_id', 1)->first();
        if (!$cart) {
            return DB::table('ab_shoppingcart')->insertGetId(['ab_creator_id' => 1, 'ab_createdate' => now()]);
        }
        return $cart->id;
    }

    public function add(Request $request) {
        $cartId = $this->getOrCreateCartId();

        $exists = DB::table('ab_shoppingcart_item')
            ->where('ab_shoppingcart_id', $cartId)
            ->where('ab_article_id', $request->articleid)
            ->exists();

        if (!$exists) {
            DB::table('ab_shoppingcart_item')->insert([
                'ab_shoppingcart_id' => $cartId,
                'ab_article_id' => $request->articleid,
                'ab_createdate' => now()
            ]);
        }

        return response()->json(['success' => true]);
    }

    public function remove($cartId, $articleId) {
        DB::table('ab_shoppingcart_item')
            ->where('ab_shoppingcart_id', $cartId)
            ->where('ab_article_id', $articleId)
            ->limit(1)->delete(); // Nur einen Eintrag löschen, falls doppelt vorhanden
        return response()->json(['success' => true]);
    }

    public function getCart() {
        $cartId = $this->getOrCreateCartId();
        $items = DB::table('ab_shoppingcart_item')
            ->join('ab_article', 'ab_shoppingcart_item.ab_article_id', '=', 'ab_article.id')
            ->where('ab_shoppingcart_id', $cartId)
            ->select('ab_shoppingcart_item.ab_shoppingcart_id as cart_id', 'ab_article.id as article_id', 'ab_article.ab_name as name', 'ab_article.ab_price as price')
            ->get();
        return response()->json($items);
    }
}

