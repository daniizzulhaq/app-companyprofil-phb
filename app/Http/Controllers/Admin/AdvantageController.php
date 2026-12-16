<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\IconContentRequest;
use App\Models\Advantage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdvantageController extends Controller
{
    public function index(Request $request): View
    {
        $items = Advantage::query()
            ->search($request->query('q'), ['title', 'description'])
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('admin.icon-content.index', ['items' => $items, ...$this->meta()]);
    }

    public function create(): View
    {
        $item = new Advantage(['is_active' => true, 'icon' => 'sparkles', 'sort_order' => Advantage::max('sort_order') + 1]);

        return view('admin.icon-content.form', ['item' => $item, ...$this->meta()]);
    }

    public function store(IconContentRequest $request): RedirectResponse
    {
        Advantage::create($request->validated());

        return to_route('admin.advantages.index')->with('success', 'Keunggulan berhasil ditambahkan.');
    }

    public function edit(Advantage $advantage): View
    {
        return view('admin.icon-content.form', ['item' => $advantage, ...$this->meta()]);
    }

    public function update(IconContentRequest $request, Advantage $advantage): RedirectResponse
    {
        $advantage->update($request->validated());

        return to_route('admin.advantages.index')->with('success', 'Keunggulan berhasil diperbarui.');
    }

    public function destroy(Advantage $advantage): RedirectResponse
    {
        $advantage->delete();

        return back()->with('success', 'Keunggulan berhasil dihapus.');
    }

    private function meta(): array
    {
        return ['route' => 'advantages', 'title' => 'Keunggulan'];
    }
}
