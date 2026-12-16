<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\IconContentRequest;
use App\Models\WorkStep;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkStepController extends Controller
{
    public function index(Request $request): View
    {
        $items = WorkStep::query()
            ->search($request->query('q'), ['title', 'description'])
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('admin.icon-content.index', ['items' => $items, ...$this->meta()]);
    }

    public function create(): View
    {
        $item = new WorkStep(['is_active' => true, 'icon' => 'sparkles', 'sort_order' => WorkStep::max('sort_order') + 1]);

        return view('admin.icon-content.form', ['item' => $item, ...$this->meta()]);
    }

    public function store(IconContentRequest $request): RedirectResponse
    {
        WorkStep::create($request->validated());

        return to_route('admin.work-steps.index')->with('success', 'Alur kerja berhasil ditambahkan.');
    }

    public function edit(WorkStep $workStep): View
    {
        return view('admin.icon-content.form', ['item' => $workStep, ...$this->meta()]);
    }

    public function update(IconContentRequest $request, WorkStep $workStep): RedirectResponse
    {
        $workStep->update($request->validated());

        return to_route('admin.work-steps.index')->with('success', 'Alur kerja berhasil diperbarui.');
    }

    public function destroy(WorkStep $workStep): RedirectResponse
    {
        $workStep->delete();

        return back()->with('success', 'Alur kerja berhasil dihapus.');
    }

    private function meta(): array
    {
        return ['route' => 'work-steps', 'title' => 'Alur Kerja'];
    }
}
