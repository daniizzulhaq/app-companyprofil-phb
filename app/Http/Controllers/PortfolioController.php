<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function show(Portfolio $portfolio): View
    {
        abort_unless($portfolio->is_active, 404);

        $portfolio->load('images');

        $others = Portfolio::active()
            ->whereKeyNot($portfolio->getKey())
            ->ordered()
            ->take(3)
            ->get();

        return view('portfolio.show', compact('portfolio', 'others'));
    }
}
