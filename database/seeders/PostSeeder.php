<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Database\Seeders\Support\Localized;
use Database\Seeders\Support\PlaceholderImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    use Localized;

    public function run(): void
    {
        $authorId = User::where('is_admin', true)->value('id');

        $posts = [
            [
                'days' => 3,
                'title' => [
                    'Claude vs ChatGPT: Mana yang Cocok untuk Bisnis Anda?',
                    'Claude vs ChatGPT: Which One Fits Your Business?',
                    'Claude与ChatGPT：哪一个更适合您的业务？',
                ],
                'excerpt' => [
                    'Perbandingan praktis dua asisten AI paling populer untuk kebutuhan menulis, analisis, dan coding.',
                    'A practical comparison of the two most popular AI assistants for writing, analysis and coding.',
                    '从写作、分析与编程角度，实用对比两款最受欢迎的AI助手。',
                ],
                'sections' => [
                    [
                        ['Kekuatan masing-masing', 'Claude dikenal unggul dalam memahami dokumen panjang, menulis dengan gaya natural, dan membantu pekerjaan coding. ChatGPT unggul dalam ekosistem fitur seperti pembuatan gambar dan integrasi plugin.'],
                        ['Kapan memilih Claude', 'Pilih Claude bila tim Anda sering menganalisis laporan, kontrak, atau riset panjang, serta membutuhkan jawaban yang terstruktur dan hati-hati.'],
                        ['Kapan memilih ChatGPT', 'Pilih ChatGPT bila Anda membutuhkan satu aplikasi serbaguna untuk teks, gambar, dan suara. Banyak bisnis akhirnya memakai keduanya — itulah alasan kami menyediakan paket bundle.'],
                    ],
                    [
                        ['Their strengths', 'Claude is known for understanding long documents, writing in a natural style and helping with coding. ChatGPT shines with its feature ecosystem such as image generation and integrations.'],
                        ['When to choose Claude', 'Choose Claude if your team often analyses long reports, contracts or research and needs structured, careful answers.'],
                        ['When to choose ChatGPT', 'Choose ChatGPT if you want one versatile app for text, images and voice. Many businesses end up using both — which is why we offer a bundle.'],
                    ],
                    [
                        ['各自的优势', 'Claude擅长理解长文档、以自然的风格写作并协助编程；ChatGPT则以图像生成、插件集成等丰富的功能生态见长。'],
                        ['何时选择Claude', '如果您的团队经常分析长篇报告、合同或研究资料，并需要结构清晰、严谨的回答，Claude是理想之选。'],
                        ['何时选择ChatGPT', '如果您需要一个集文字、图像与语音于一体的全能应用，可选择ChatGPT。许多企业最终两者兼用——这正是我们推出套餐的原因。'],
                    ],
                ],
            ],
            [
                'days' => 10,
                'title' => [
                    '7 Tanda Bisnis Anda Butuh Website Baru',
                    '7 Signs Your Business Needs a New Website',
                    '您的企业需要新网站的7个信号',
                ],
                'excerpt' => [
                    'Website lama bisa diam-diam membuat calon pelanggan pergi. Kenali tanda-tandanya di sini.',
                    'An outdated website can quietly drive potential customers away. Learn the signs here.',
                    '过时的网站可能在悄悄赶走潜在客户，来看看有哪些信号。',
                ],
                'sections' => [
                    [
                        ['Tidak nyaman dibuka di HP', 'Lebih dari 70% pengunjung datang dari smartphone. Jika tampilan berantakan di layar kecil, mereka akan langsung menutupnya.'],
                        ['Loading lambat', 'Setiap detik keterlambatan menurunkan konversi. Website modern harus terbuka dalam hitungan detik.'],
                        ['Sulit diperbarui', 'Jika setiap perubahan teks harus menghubungi developer, saatnya beralih ke website dengan panel admin yang mudah — seperti yang kami bangun untuk klien kami.'],
                    ],
                    [
                        ['It is hard to use on mobile', 'More than 70% of visitors come from smartphones. If your layout breaks on small screens, they leave immediately.'],
                        ['It loads slowly', 'Every second of delay lowers conversions. A modern website should open in seconds.'],
                        ['It is hard to update', 'If every text change requires calling a developer, it is time for a website with an easy admin panel — like the ones we build for our clients.'],
                    ],
                    [
                        ['手机浏览体验差', '超过70%的访客来自智能手机。如果页面在小屏幕上错乱，他们会立刻离开。'],
                        ['加载缓慢', '每延迟一秒都会降低转化率。现代网站应在数秒内完成加载。'],
                        ['难以更新', '如果每次修改文字都要联系开发者，那么是时候换成带有易用管理后台的网站了——就像我们为客户打造的那样。'],
                    ],
                ],
            ],
            [
                'days' => 18,
                'title' => [
                    'Panduan Menulis Prompt AI yang Efektif untuk Pemula',
                    'A Beginner\'s Guide to Writing Effective AI Prompts',
                    '新手编写高效AI提示词指南',
                ],
                'excerpt' => [
                    'Hasil AI sangat bergantung pada cara Anda bertanya. Pelajari struktur prompt sederhana yang langsung bisa dipakai.',
                    'AI output depends heavily on how you ask. Learn a simple prompt structure you can use right away.',
                    'AI的输出很大程度取决于提问方式。学习一个可立即上手的简单提示词结构。',
                ],
                'sections' => [
                    [
                        ['Berikan peran dan konteks', 'Mulailah dengan menjelaskan siapa Anda, untuk siapa hasilnya, dan apa tujuannya. Konteks yang jelas membuat jawaban jauh lebih relevan.'],
                        ['Jelaskan format yang diinginkan', 'Minta hasil dalam bentuk tabel, poin-poin, atau jumlah kata tertentu agar mudah langsung dipakai.'],
                        ['Iterasi, jangan berhenti di jawaban pertama', 'Perlakukan AI seperti rekan kerja: beri masukan, minta revisi, dan perjelas bagian yang kurang tepat.'],
                    ],
                    [
                        ['Give a role and context', 'Start by explaining who you are, who the output is for and what the goal is. Clear context makes answers far more relevant.'],
                        ['Describe the format you want', 'Ask for a table, bullet points or a specific word count so the result is ready to use.'],
                        ['Iterate — don\'t stop at the first answer', 'Treat the AI like a colleague: give feedback, ask for revisions and clarify what is not quite right.'],
                    ],
                    [
                        ['设定角色与背景', '先说明您是谁、成果面向谁以及目标是什么。清晰的背景能让回答更加贴切。'],
                        ['说明期望的格式', '要求以表格、要点或指定字数输出，结果即可直接使用。'],
                        ['反复迭代，不要止步于第一个答案', '把AI当作同事：给出反馈、要求修改，并澄清不够准确的部分。'],
                    ],
                ],
            ],
        ];

        foreach ($posts as $i => $p) {
            $slug = Str::slug($p['title'][0]);
            $content = array_map(
                fn (array $sections) => collect($sections)
                    ->map(fn ($s) => '<h2>'.e($s[0]).'</h2><p>'.e($s[1]).'</p>')
                    ->implode(''),
                $p['sections']
            );

            Post::create([
                'user_id' => $authorId,
                'slug' => $slug,
                'thumbnail' => PlaceholderImage::make("posts/{$slug}.webp", 500 + $i * 11, 'article'),
                'status' => Post::STATUS_PUBLISHED,
                'published_at' => now()->subDays($p['days']),
                'meta_title' => $p['title'][0],
                'meta_description' => $p['excerpt'][0],
                ...self::l('title', $p['title']),
                ...self::l('excerpt', $p['excerpt']),
                ...self::l('content', $content),
            ]);
        }
    }
}
