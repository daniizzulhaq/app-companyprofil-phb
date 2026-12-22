<?php

return [

    /*
    | Bahasa yang didukung. Kunci = kode locale (dipakai di suffix kolom: title_id, title_en, title_zh).
    */
    'locales' => [
        'id' => 'Indonesia',
        'en' => 'English',
        'zh' => '中文',
    ],

    'default_locale' => 'id',

    /*
    | Section beranda yang bisa diatur urutan & visibilitasnya dari admin.
    | Hero selalu tampil paling atas.
    */
    'sections' => [
        'about' => 'Tentang Kami',
        'services' => 'Layanan',
        'advantages' => 'Kenapa Memilih Kami',
        'workflow' => 'Alur Kerja',
        'portfolio' => 'Portofolio',
        'pricing' => 'Paket Harga',
        'testimonials' => 'Testimoni',
        'faq' => 'FAQ',
        'cta' => 'Call To Action',
        'contact' => 'Kontak',
    ],

    /*
    | Pilihan Google Fonts untuk heading & body.
    */
    'fonts' => [
        'Plus Jakarta Sans' => 'Plus+Jakarta+Sans:wght@500;600;700;800',
        'Inter' => 'Inter:wght@400;500;600;700',
        'Poppins' => 'Poppins:wght@400;500;600;700',
        'Montserrat' => 'Montserrat:wght@400;500;600;700;800',
        'Manrope' => 'Manrope:wght@400;500;600;700;800',
        'DM Sans' => 'DM+Sans:wght@400;500;600;700',
        'Outfit' => 'Outfit:wght@400;500;600;700',
        'Sora' => 'Sora:wght@400;500;600;700',
        'Lato' => 'Lato:wght@400;700;900',
        'Open Sans' => 'Open+Sans:wght@400;500;600;700',
    ],

    'defaults' => [
        'color_primary' => '#D4A03C',
        'color_secondary' => '#0B2E6F',
        'font_heading' => 'Plus Jakarta Sans',
        'font_body' => 'Inter',
    ],

    /*
    | Pengolahan gambar upload (Intervention Image).
    */
    'image' => [
        'max_upload_kb' => 4096,
        'max_width' => 1600,
        'quality' => 80,
    ],

    'portfolio_categories' => [
        'web' => 'Web',
        'mobile' => 'Mobile',
    ],

    'service_categories' => [
        'ai' => 'AI Access Solutions',
        'software' => 'Software Development',
    ],

    'socials' => [
        'instagram' => 'Instagram',
        'telegram' => 'Telegram',
        'facebook' => 'Facebook',
        'linkedin' => 'LinkedIn',
        'youtube' => 'YouTube',
        'tiktok' => 'TikTok',
        'x' => 'X (Twitter)',
    ],

    /*
    | Media sosial yang tampil di kolom "Kontak" footer. Sisanya tampil sebagai ikon di bawah deskripsi.
    */
    'contact_socials' => ['instagram', 'telegram', 'x'],
];
