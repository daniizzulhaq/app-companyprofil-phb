<?php

namespace Database\Seeders;

use App\Models\Service;
use Database\Seeders\Support\Localized;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    use Localized;

    public function run(): void
    {
        $services = [
            // ===== AI Access Solutions =====
            [
                'category' => 'ai', 'icon' => 'sparkles',
                'title' => ['Akun Platform AI Premium', 'Premium AI Platform Accounts', '高级AI平台账号'],
                'description' => [
                    'Akses ke Claude, ChatGPT, Gemini, dan platform AI lainnya dengan harga terjangkau dan proses cepat.',
                    'Access to Claude, ChatGPT, Gemini and other AI platforms at affordable prices with a fast process.',
                    '以实惠的价格快速开通Claude、ChatGPT、Gemini等AI平台。',
                ],
                'features' => [
                    ['Claude Pro & Team', 'ChatGPT Plus & Team', 'Gemini, Midjourney & lainnya', 'Garansi selama masa aktif'],
                    ['Claude Pro & Team', 'ChatGPT Plus & Team', 'Gemini, Midjourney & more', 'Warranty for the full period'],
                    ['Claude Pro 与 Team', 'ChatGPT Plus 与 Team', 'Gemini、Midjourney等', '有效期内全程保障'],
                ],
            ],
            [
                'category' => 'ai', 'icon' => 'key',
                'title' => ['Aktivasi & Konfigurasi', 'Activation & Setup', '激活与配置'],
                'description' => [
                    'Kami bantu aktivasi akun dan menyiapkan workspace agar Anda dan tim bisa langsung produktif.',
                    'We activate your account and prepare your workspace so you and your team can be productive right away.',
                    '我们协助激活账号并配置工作空间，让您和团队立即投入使用。',
                ],
                'features' => [
                    ['Aktivasi akun instan', 'Setup workspace & anggota tim', 'Panduan penggunaan awal', 'Integrasi API (opsional)'],
                    ['Instant account activation', 'Workspace & team member setup', 'Getting-started guide', 'API integration (optional)'],
                    ['即时激活账号', '工作空间与团队成员配置', '入门使用指南', 'API集成（可选）'],
                ],
            ],
            [
                'category' => 'ai', 'icon' => 'lifebuoy',
                'title' => ['Dukungan Teknis AI', 'AI Technical Support', 'AI技术支持'],
                'description' => [
                    'Tim support siap membantu kendala akun, tips penggunaan, hingga pelatihan prompt untuk tim Anda.',
                    'Our support team helps with account issues, usage tips and prompt training for your team.',
                    '支持团队随时协助解决账号问题，提供使用技巧及团队提示词培训。',
                ],
                'features' => [
                    ['Support WhatsApp 24/7', 'Troubleshooting akun', 'Tips & prompt engineering', 'Pendampingan tim'],
                    ['24/7 WhatsApp support', 'Account troubleshooting', 'Tips & prompt engineering', 'Team onboarding'],
                    ['WhatsApp全天候支持', '账号故障排查', '使用技巧与提示词工程', '团队陪跑指导'],
                ],
            ],
            // ===== Software Development =====
            [
                'category' => 'software', 'icon' => 'code-bracket',
                'title' => ['Web Development', 'Web Development', '网站开发'],
                'description' => [
                    'Website company profile, toko online, hingga aplikasi web custom yang cepat, aman, dan SEO-friendly.',
                    'Company profile websites, online stores and custom web applications that are fast, secure and SEO-friendly.',
                    '企业官网、在线商店及定制Web应用，快速、安全且利于SEO。',
                ],
                'features' => [
                    ['Company profile & landing page', 'Toko online & sistem kasir', 'Aplikasi web custom (Laravel, React)', 'Responsif & SEO-friendly'],
                    ['Company profile & landing page', 'Online store & POS system', 'Custom web apps (Laravel, React)', 'Responsive & SEO-friendly'],
                    ['企业官网与落地页', '在线商店与收银系统', '定制Web应用（Laravel、React）', '响应式且利于SEO'],
                ],
            ],
            [
                'category' => 'software', 'icon' => 'device-phone-mobile',
                'title' => ['Mobile App Development', 'Mobile App Development', '移动应用开发'],
                'description' => [
                    'Aplikasi Android & iOS dengan performa tinggi dan tampilan modern, dari ide hingga rilis di store.',
                    'High-performance Android & iOS apps with a modern look, from idea to store release.',
                    '高性能、外观现代的Android与iOS应用，从构想到上架一站完成。',
                ],
                'features' => [
                    ['Android & iOS (Flutter)', 'Integrasi API & payment gateway', 'Push notification', 'Publikasi ke Play Store & App Store'],
                    ['Android & iOS (Flutter)', 'API & payment gateway integration', 'Push notifications', 'Play Store & App Store publishing'],
                    ['Android与iOS（Flutter）', 'API与支付网关集成', '推送通知', '发布至Play Store与App Store'],
                ],
            ],
            [
                'category' => 'software', 'icon' => 'swatch',
                'title' => ['UI/UX Design', 'UI/UX Design', 'UI/UX设计'],
                'description' => [
                    'Desain antarmuka yang indah dan mudah digunakan, berbasis riset pengguna dan design system.',
                    'Beautiful, easy-to-use interfaces based on user research and a solid design system.',
                    '基于用户研究与设计系统，打造美观易用的界面。',
                ],
                'features' => [
                    ['Riset & user flow', 'Wireframe & prototipe interaktif', 'Design system', 'File Figma siap develop'],
                    ['Research & user flows', 'Wireframes & interactive prototypes', 'Design system', 'Developer-ready Figma files'],
                    ['用户研究与流程设计', '线框图与交互原型', '设计系统', '可直接开发的Figma文件'],
                ],
            ],
            [
                'category' => 'software', 'icon' => 'wrench',
                'title' => ['Maintenance', 'Maintenance', '系统维护'],
                'description' => [
                    'Perawatan rutin agar website dan aplikasi Anda selalu aman, cepat, dan up-to-date.',
                    'Routine care to keep your website and apps secure, fast and up to date.',
                    '定期维护，确保您的网站与应用始终安全、快速、及时更新。',
                ],
                'features' => [
                    ['Monitoring & backup rutin', 'Update keamanan', 'Perbaikan bug', 'Optimasi performa'],
                    ['Monitoring & routine backups', 'Security updates', 'Bug fixing', 'Performance optimization'],
                    ['监控与定期备份', '安全更新', '缺陷修复', '性能优化'],
                ],
            ],
        ];

        foreach ($services as $i => $s) {
            Service::create([
                'category' => $s['category'],
                'icon' => $s['icon'],
                'sort_order' => $i + 1,
                'is_active' => true,
                ...self::l('title', $s['title']),
                ...self::l('description', $s['description']),
                ...self::l('features', $s['features']),
            ]);
        }
    }
}
