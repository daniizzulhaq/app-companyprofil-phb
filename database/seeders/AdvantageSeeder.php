<?php

namespace Database\Seeders;

use App\Models\Advantage;
use Database\Seeders\Support\Localized;
use Illuminate\Database\Seeder;

class AdvantageSeeder extends Seeder
{
    use Localized;

    public function run(): void
    {
        $items = [
            ['users', ['Tim Berpengalaman', 'Experienced Team', '经验丰富的团队'], [
                'Developer, desainer, dan spesialis AI yang telah menangani ratusan proyek.',
                'Developers, designers and AI specialists who have handled hundreds of projects.',
                '开发者、设计师与AI专家，已完成数百个项目。',
            ]],
            ['clock', ['Respons Cepat 24/7', 'Fast 24/7 Response', '全天候快速响应'], [
                'Pertanyaan dan kendala Anda dijawab cepat, kapan pun dibutuhkan.',
                'Your questions and issues are answered quickly, whenever you need us.',
                '无论何时，您的问题都能得到快速回复。',
            ]],
            ['tag', ['Harga Transparan', 'Transparent Pricing', '价格透明'], [
                'Tanpa biaya tersembunyi. Semua rincian disepakati sejak awal.',
                'No hidden fees. Every detail is agreed upfront.',
                '无隐藏费用，所有细节事先约定。',
            ]],
            ['shield-check', ['Aman & Bergaransi', 'Secure & Guaranteed', '安全有保障'], [
                'Akun dan data Anda terlindungi, dengan garansi selama masa layanan.',
                'Your accounts and data are protected, with a warranty throughout the service period.',
                '您的账号与数据受到保护，服务期内全程保障。',
            ]],
            ['cpu-chip', ['Teknologi Terkini', 'Modern Technology', '前沿技术'], [
                'Kami memakai stack modern agar produk Anda cepat, stabil, dan mudah dikembangkan.',
                'We use a modern stack so your product is fast, stable and easy to scale.',
                '采用现代技术栈，让产品快速、稳定且易于扩展。',
            ]],
            ['chat-bubble-left-right', ['Konsultasi Gratis', 'Free Consultation', '免费咨询'], [
                'Diskusikan kebutuhan Anda terlebih dahulu tanpa biaya dan tanpa komitmen.',
                'Discuss your needs first at no cost and with no commitment.',
                '先免费沟通需求，无需任何承诺。',
            ]],
        ];

        foreach ($items as $i => [$icon, $title, $desc]) {
            Advantage::create([
                'icon' => $icon, 'sort_order' => $i + 1, 'is_active' => true,
                ...self::l('title', $title), ...self::l('description', $desc),
            ]);
        }
    }
}
