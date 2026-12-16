<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PortfolioRequest;
use App\Models\Portfolio;
use App\Models\PortfolioImage;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function __construct(private ImageService $images) {}

    public function index(Request $request): View
    {
        $portfolios = Portfolio::query()
            ->withCount('images')
            ->search($request->query('q'), ['title'], ['client', 'slug'])
            ->when($request->query('category'), fn ($q, $c) => $q->where('category', $c))
            ->ordered()
            ->paginate(12)
            ->withQueryString();

        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create(): View
    {
        return view('admin.portfolios.form', [
            'portfolio' => new Portfolio(['is_active' => true, 'category' => 'web', 'sort_order' => Portfolio::max('sort_order') + 1]),
        ]);
    }

    public function store(PortfolioRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $portfolio = Portfolio::create([
                ...$request->safe()->except(['image', 'gallery']),
                'image' => $this->images->store($request->file('image'), 'portfolios'),
            ]);
            $this->storeGallery($request, $portfolio);
        });

        return to_route('admin.portfolios.index')->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function edit(Portfolio $portfolio): View
    {
        $portfolio->load('images');

        return view('admin.portfolios.form', compact('portfolio'));
    }

    public function update(PortfolioRequest $request, Portfolio $portfolio): RedirectResponse
    {
        DB::transaction(function () use ($request, $portfolio) {
            $portfolio->update([
                ...$request->safe()->except(['image', 'gallery']),
                'image' => $this->images->replace($request->file('image'), $portfolio->image, 'portfolios'),
            ]);
            $this->storeGallery($request, $portfolio);
        });

        return to_route('admin.portfolios.edit', $portfolio)->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        $paths = $portfolio->images()->pluck('path')->push($portfolio->image);
        $portfolio->delete();
        $paths->each(fn ($path) => $this->images->delete($path));

        return back()->with('success', 'Portofolio berhasil dihapus.');
    }

    public function destroyImage(PortfolioImage $image): RedirectResponse
    {
        $this->images->delete($image->path);
        $image->delete();

        return back()->with('success', 'Gambar galeri dihapus.');
    }

    private function storeGallery(Request $request, Portfolio $portfolio): void
    {
        $order = (int) $portfolio->images()->max('sort_order');

        foreach ($request->file('gallery', []) as $file) {
            $portfolio->images()->create([
                'path' => $this->images->store($file, 'portfolios/gallery'),
                'sort_order' => ++$order,
            ]);
        }
    }
}
