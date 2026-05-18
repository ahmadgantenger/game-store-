<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Display games for customer
     */
    public function index()
    {
        $categories = Category::with('games')->get();
        $games = Game::with('category')->paginate(12);
        return view('customer.shop.index', compact('games', 'categories'));
    }

    /**
     * Show game details
     */
    public function show(Game $game)
    {
        $game->load('category');
        $relatedGames = Game::where('category_id', $game->category_id)
            ->where('id', '!=', $game->id)
            ->limit(4)
            ->get();
        return view('customer.shop.show', compact('game', 'relatedGames'));
    }

    /**
     * Filter games by category
     */
    public function byCategory(Category $category)
    {
        $games = $category->games()->paginate(12);
        $categories = Category::all();
        return view('customer.shop.index', compact('games', 'categories', 'category'));
    }
}
