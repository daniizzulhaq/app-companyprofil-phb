<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function __construct(private ImageService $images) {}

    public function index(Request $request): View
    {
        $testimonials = Testimonial::query()
            ->search($request->query('q'), ['content'], ['name', 'position'])
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        return view('admin.testimonials.form', [
            'testimonial' => new Testimonial(['is_active' => true, 'rating' => 5, 'sort_order' => Testimonial::max('sort_order') + 1]),
        ]);
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        Testimonial::create([
            ...$request->safe()->except(['photo', 'remove_photo']),
            'photo' => $request->hasFile('photo') ? $this->images->store($request->file('photo'), 'testimonials', 400) : null,
        ]);

        return to_route('admin.testimonials.index')->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $photo = $testimonial->photo;
        if ($request->hasFile('photo')) {
            $photo = $this->images->replace($request->file('photo'), $photo, 'testimonials', 400);
        } elseif ($request->boolean('remove_photo')) {
            $this->images->delete($photo);
            $photo = null;
        }

        $testimonial->update([...$request->safe()->except(['photo', 'remove_photo']), 'photo' => $photo]);

        return to_route('admin.testimonials.index')->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $this->images->delete($testimonial->photo);
        $testimonial->delete();

        return back()->with('success', 'Testimoni berhasil dihapus.');
    }
}
