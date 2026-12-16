<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Portfolio;
use App\Models\Post;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Layanan', 'value' => Service::count(), 'icon' => 'squares-2x2', 'route' => 'admin.services.index'],
                ['label' => 'Portofolio', 'value' => Portfolio::count(), 'icon' => 'briefcase', 'route' => 'admin.portfolios.index'],
                ['label' => 'Pesan belum dibaca', 'value' => Message::unread()->count(), 'icon' => 'inbox', 'route' => 'admin.messages.index'],
                ['label' => 'Artikel', 'value' => Post::count(), 'icon' => 'document-text', 'route' => 'admin.posts.index'],
            ],
            'latestMessages' => Message::latest()->take(5)->get(),
        ]);
    }
}
