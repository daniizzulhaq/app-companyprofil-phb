<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __construct(private ImageService $images) {}

    public function index(Request $request): View
    {
        $posts = Post::query()
            ->search($request->query('q'), ['title'], ['slug'])
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.posts.form', ['post' => new Post(['status' => Post::STATUS_DRAFT])]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $post = Post::create([
            ...$this->payload($request),
            'user_id' => $request->user()->id,
            'thumbnail' => $request->hasFile('thumbnail') ? $this->images->store($request->file('thumbnail'), 'posts', 1400) : null,
        ]);

        Cache::forget('sitemap.xml');

        return to_route('admin.posts.edit', $post)->with('success', 'Artikel berhasil disimpan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $thumbnail = $post->thumbnail;
        if ($request->hasFile('thumbnail')) {
            $thumbnail = $this->images->replace($request->file('thumbnail'), $thumbnail, 'posts', 1400);
        } elseif ($request->boolean('remove_thumbnail')) {
            $this->images->delete($thumbnail);
            $thumbnail = null;
        }

        $post->update([...$this->payload($request, $post), 'thumbnail' => $thumbnail]);

        Cache::forget('sitemap.xml');

        return to_route('admin.posts.edit', $post)->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->images->delete($post->thumbnail);
        $post->delete();

        Cache::forget('sitemap.xml');

        return back()->with('success', 'Artikel berhasil dihapus.');
    }

    private function payload(PostRequest $request, ?Post $post = null): array
    {
        $data = $request->safe()->except(['thumbnail', 'remove_thumbnail']);

        // Saat dipublikasikan tanpa tanggal, gunakan waktu sekarang.
        if ($data['status'] === Post::STATUS_PUBLISHED && empty($data['published_at'])) {
            $data['published_at'] = $post?->published_at ?? now();
        }

        return $data;
    }
}
