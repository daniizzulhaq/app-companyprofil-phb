<?php

namespace Database\Seeders;

use App\Models\PricingPlan;
use App\Models\Service;
use Database\Seeders\Support\Localized;
use Illuminate\Database\Seeder;

class PricingPlanSeeder extends Seeder
{
    use Localized;

    public function run(): void
    {
        $services = Service::pluck('id', 'title_en');
        $month = ['/ bulan', '/ month', '/ 月'];
        $project = ['/ proyek', '/ project', '/ 项目'];

        $plans = [
            [
                'service' => 'Premium AI Platform Accounts', 'price' => 350000, 'popular' => false, 'period' => $month,
                'name' => ['Claude Pro', 'Claude Pro', 'Claude Pro'],
                'features' => [
                    ['Akses model Claude terbaru', 'Limit penggunaan lebih besar', 'Garansi 30 hari', 'Support WhatsApp'],
                    ['Access to the latest Claude models', 'Higher usage limits', '30-day warranty', 'WhatsApp support'],
                    ['使用最新Claude模型', '更高的使用额度', '30天保障', 'WhatsApp支持'],
                ],
            ],
            [
                'service' => 'Premium AI Platform Accounts', 'price' => 325000, 'popular' => true, 'period' => $month,
                'name' => ['ChatGPT Plus', 'ChatGPT Plus', 'ChatGPT Plus'],
                'features' => [
                    ['Akses model GPT terbaru', 'Generate gambar & analisis file', 'Garansi 30 hari', 'Aktivasi kurang dari 1 jam'],
                    ['Access to the latest GPT models', 'Image generation & file analysis', '30-day warranty', 'Activated in under 1 hour'],
                    ['使用最新GPT模型', '图像生成与文件分析', '30天保障', '1小时内完成激活'],
                ],
            ],
            [
                'service' => 'Premium AI Platform Accounts', 'price' => 900000, 'popular' => false, 'period' => $month,
                'name' => ['AI Business Bundle', 'AI Business Bundle', 'AI商务套餐'],
                'features' => [
                    ['Claude + ChatGPT + Gemini', 'Setup tim hingga 5 pengguna', 'Prioritas support 24/7', 'Sesi pelatihan prompt'],
                    ['Claude + ChatGPT + Gemini', 'Team setup for up to 5 users', 'Priority 24/7 support', 'Prompt training session'],
                    ['Claude + ChatGPT + Gemini', '最多5位成员的团队配置', '优先全天候支持', '提示词培训课程'],
                ],
            ],
            [
                'service' => 'Web Development', 'price' => 3500000, 'popular' => false, 'period' => $project,
                'name' => ['Website Company Profile', 'Company Profile Website', '企业官网'],
                'features' => [
                    ['Hingga 6 halaman', 'Desain responsif & modern', 'Panel admin konten', 'Gratis domain & hosting 1 tahun'],
                    ['Up to 6 pages', 'Responsive, modern design', 'Content admin panel', 'Free domain & hosting for 1 year'],
                    ['最多6个页面', '现代响应式设计', '内容管理后台', '免费域名与主机1年'],
                ],
            ],
            [
                'service' => 'Web Development', 'price' => 8500000, 'popular' => true, 'period' => $project,
                'name' => ['Toko Online / Web App', 'Online Store / Web App', '在线商店 / Web应用'],
                'features' => [
                    ['Katalog produk & keranjang', 'Integrasi payment gateway', 'Laporan penjualan', 'Gratis maintenance 3 bulan'],
                    ['Product catalog & cart', 'Payment gateway integration', 'Sales reports', 'Free 3-month maintenance'],
                    ['商品目录与购物车', '支付网关集成', '销售报表', '免费维护3个月'],
                ],
            ],
            [
                'service' => 'Mobile App Development', 'price' => 15000000, 'popular' => false, 'period' => ['/ proyek (mulai dari)', '/ project (starting from)', '/ 项目（起）'],
                'name' => ['Aplikasi Mobile', 'Mobile App', '移动应用'],
                'features' => [
                    ['Android & iOS', 'Desain UI/UX custom', 'Backend & API', 'Publikasi ke store'],
                    ['Android & iOS', 'Custom UI/UX design', 'Backend & API', 'Store publishing'],
                    ['Android与iOS', '定制UI/UX设计', '后端与API', '应用商店上架'],
                ],
            ],
        ];

        foreach ($plans as $i => $p) {
            PricingPlan::create([
                'service_id' => $services[$p['service']] ?? null,
                'price' => $p['price'],
                'is_popular' => $p['popular'],
                'sort_order' => $i + 1,
                'is_active' => true,
                ...self::l('name', $p['name']),
                ...self::l('period', $p['period']),
                ...self::l('features', $p['features']),
            ]);
        }
    }
}
