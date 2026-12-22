<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $sections = collect(array_keys(config('site.sections')))
            ->map(fn ($key) => ['key' => $key, 'visible' => true])
            ->all();

        Setting::setMany([
            // ===== Umum =====
            'company_name' => 'PASUKAN HUDANG BERANG',
            'company_name_zh' => '怒醒军团',
            'tagline_id' => 'Awaken. Innovate. Lead the Future.',
            'tagline_en' => 'Awaken. Innovate. Lead the Future.',
            'tagline_zh' => '觉醒·创新·引领未来',
            'company_description_id' => 'Mitra teknologi untuk akses platform AI premium dan pengembangan software. Kami membantu bisnis bergerak lebih cepat dengan solusi digital yang tepat guna.',
            'company_description_en' => 'Your technology partner for premium AI platform access and software development. We help businesses move faster with practical digital solutions.',
            'company_description_zh' => '您值得信赖的科技伙伴，提供高级AI平台访问与软件开发服务，以务实的数字化方案助力企业加速发展。',
            'logo' => null,
            'favicon' => null,
            'email' => 'info@pasukanhb.co.id',
            'whatsapp' => '6281234567890',
            'phone' => '+62 812-3456-7890',
            'address' => 'Jl. Asia Afrika No. 88, Braga, Kota Bandung, Jawa Barat 40111',
            'office_hours_id' => 'Senin – Sabtu, 09.00 – 18.00 WIB (Support AI 24/7)',
            'office_hours_en' => 'Monday – Saturday, 09:00 – 18:00 WIB (AI Support 24/7)',
            'office_hours_zh' => '周一至周六 09:00–18:00（印尼西部时间，AI支持全天候）',
            'maps_embed' => 'https://www.google.com/maps?q=Jl.+Asia+Afrika+Bandung&output=embed',
            'social_instagram' => 'https://instagram.com/',
            'social_telegram' => 'https://t.me/',
            'social_facebook' => 'https://facebook.com/',
            'social_linkedin' => 'https://linkedin.com/',
            'social_youtube' => 'https://youtube.com/',
            'social_tiktok' => null,
            'social_x' => 'https://x.com/',
            'meta_title_id' => 'Pasukan Hudang Berang — Akses AI Premium & Software Development',
            'meta_title_en' => 'Pasukan Hudang Berang — Premium AI Access & Software Development',
            'meta_title_zh' => '怒醒军团 — 高级AI访问与软件开发',
            'meta_description_id' => 'Penyedia akses akun Claude, ChatGPT & platform AI lainnya, serta jasa pembuatan website, aplikasi mobile Android/iOS, UI/UX design dan maintenance.',
            'meta_description_en' => 'Provider of Claude, ChatGPT and other AI platform accounts, plus website, Android/iOS mobile app, UI/UX design and maintenance services.',
            'meta_description_zh' => '提供Claude、ChatGPT等AI平台账号服务，以及网站开发、Android/iOS移动应用、UI/UX设计与系统维护服务。',
            'ga_id' => null,

            // ===== Tampilan =====
            'color_primary' => '#D4A03C',
            'color_secondary' => '#0B2E6F',
            'font_heading' => 'Plus Jakarta Sans',
            'font_body' => 'Inter',
            'hero_image' => 'images/hero.svg',
            'hero_title_id' => 'Bangkitkan Bisnis Anda dengan *Kekuatan AI* & Teknologi',
            'hero_title_en' => 'Awaken Your Business with the *Power of AI* & Technology',
            'hero_title_zh' => '以*AI与科技*之力，唤醒您的业务潜能',
            'hero_subtitle_id' => 'Akses platform AI premium seperti Claude dan ChatGPT, plus pengembangan website & aplikasi mobile oleh tim profesional. Cepat, aman, dan bergaransi.',
            'hero_subtitle_en' => 'Premium AI platform access such as Claude and ChatGPT, plus website & mobile app development by a professional team. Fast, secure and guaranteed.',
            'hero_subtitle_zh' => '提供Claude、ChatGPT等高级AI平台访问服务，以及由专业团队打造的网站与移动应用开发。快速、安全、有保障。',
            'hero_cta1_text_id' => 'Konsultasi Gratis',
            'hero_cta1_text_en' => 'Free Consultation',
            'hero_cta1_text_zh' => '免费咨询',
            'hero_cta1_link' => '',
            'hero_cta2_text_id' => 'Lihat Layanan',
            'hero_cta2_text_en' => 'Our Services',
            'hero_cta2_text_zh' => '查看服务',
            'hero_cta2_link' => '#services',
            'hero_stats' => [
                ['value' => '500+', 'label_id' => 'Klien Puas', 'label_en' => 'Happy Clients', 'label_zh' => '满意客户'],
                ['value' => '50+', 'label_id' => 'Proyek Selesai', 'label_en' => 'Projects Delivered', 'label_zh' => '完成项目'],
                ['value' => '24/7', 'label_id' => 'Dukungan Teknis', 'label_en' => 'Technical Support', 'label_zh' => '技术支持'],
            ],
            'cta_title_id' => 'Siap Berinovasi Bersama Kami?',
            'cta_title_en' => 'Ready to Innovate With Us?',
            'cta_title_zh' => '准备好与我们一起创新了吗？',
            'cta_subtitle_id' => 'Ceritakan kebutuhan Anda — tim kami siap membantu memilih solusi AI dan software yang paling tepat, tanpa biaya konsultasi.',
            'cta_subtitle_en' => 'Tell us what you need — our team will help you choose the right AI and software solution, with no consultation fee.',
            'cta_subtitle_zh' => '告诉我们您的需求——我们的团队将免费帮助您选择最合适的AI与软件解决方案。',
            'home_sections' => $sections,

            // ===== Tentang Kami =====
            'about_image' => null,
            'about_headline_id' => 'Membangunkan potensi digital bisnis Indonesia',
            'about_headline_en' => 'Awakening the digital potential of businesses',
            'about_headline_zh' => '唤醒企业的数字化潜能',
            'about_description_id' => "Pasukan Hudang Berang (怒醒军团) lahir dari semangat \"hudang\" — bangkit dan bergerak. Kami adalah tim teknologi yang fokus pada dua hal: membuka akses platform AI kelas dunia bagi individu dan perusahaan, serta membangun software yang benar-benar dipakai.\n\nSejak awal, kami telah mendampingi ratusan klien — dari pelajar, kreator, UMKM, hingga korporasi — untuk bekerja lebih cerdas dengan AI dan tampil profesional di dunia digital.",
            'about_description_en' => "Pasukan Hudang Berang (怒醒军团) was born from the spirit of \"hudang\" — to rise and move. We are a technology team focused on two things: opening access to world-class AI platforms for individuals and companies, and building software that people actually use.\n\nSince day one, we have supported hundreds of clients — students, creators, SMEs and corporations — to work smarter with AI and look professional online.",
            'about_description_zh' => "怒醒军团（Pasukan Hudang Berang）源于\"hudang\"——觉醒与奋起的精神。我们是一支专注于两件事的科技团队：为个人和企业开启世界级AI平台的使用通道，以及打造真正被使用的软件。\n\n自成立以来，我们已陪伴数百位客户——从学生、创作者、中小企业到大型企业——借助AI更高效地工作，并以专业形象立足数字世界。",
            'about_vision_id' => 'Menjadi mitra teknologi terdepan yang membangunkan potensi setiap bisnis melalui AI dan inovasi digital.',
            'about_vision_en' => 'To be the leading technology partner that awakens the potential of every business through AI and digital innovation.',
            'about_vision_zh' => '成为领先的科技合作伙伴，通过AI与数字创新唤醒每一家企业的潜能。',
            'about_mission_id' => "Menyediakan akses platform AI premium yang legal, terjangkau, dan bergaransi\nMembangun website dan aplikasi berkualitas dengan standar industri\nMemberikan dukungan teknis yang cepat, ramah, dan solutif\nMengedukasi klien agar mampu memanfaatkan teknologi secara maksimal",
            'about_mission_en' => "Provide legitimate, affordable and guaranteed premium AI platform access\nBuild high-quality websites and applications to industry standards\nDeliver fast, friendly and solution-oriented technical support\nEducate clients to make the most of technology",
            'about_mission_zh' => "提供正规、实惠且有保障的高级AI平台访问服务\n按照行业标准打造高品质网站与应用\n提供快速、友好、以解决问题为导向的技术支持\n帮助客户充分发挥科技的价值",
            'about_values_id' => "Inovasi | Selalu mencari cara yang lebih baik dan lebih cepat.\nIntegritas | Transparan dalam harga, proses, dan komunikasi.\nKolaborasi | Tumbuh bersama klien sebagai satu tim.\nKualitas | Detail kecil menentukan hasil besar.",
            'about_values_en' => "Innovation | Always looking for a better, faster way.\nIntegrity | Transparent in pricing, process and communication.\nCollaboration | Growing together with clients as one team.\nQuality | Small details make big results.",
            'about_values_zh' => "创新 | 始终寻找更好、更快的方法。\n诚信 | 价格、流程与沟通公开透明。\n协作 | 与客户携手并进，同为一个团队。\n品质 | 细节成就卓越。",
        ]);
    }
}
