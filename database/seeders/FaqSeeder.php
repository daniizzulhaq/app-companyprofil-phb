<?php

namespace Database\Seeders;

use App\Models\Faq;
use Database\Seeders\Support\Localized;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    use Localized;

    public function run(): void
    {
        $items = [
            [
                ['Berapa lama proses aktivasi akun AI?', 'How long does AI account activation take?', 'AI账号激活需要多长时间？'],
                ['Umumnya kurang dari 1 jam setelah pembayaran dikonfirmasi. Di luar jam kerja tetap kami proses karena support kami 24/7.', 'Usually less than 1 hour after payment is confirmed. We also process orders outside office hours as our support runs 24/7.', '通常在付款确认后1小时内完成。我们提供全天候支持，非工作时间同样处理。'],
            ],
            [
                ['Apakah akun AI yang diberikan bergaransi?', 'Are the AI accounts guaranteed?', 'AI账号有保障吗？'],
                ['Ya. Setiap akun bergaransi selama masa aktif. Jika ada kendala, kami perbaiki atau ganti tanpa biaya tambahan.', 'Yes. Every account is guaranteed for its active period. If anything goes wrong, we fix or replace it at no extra cost.', '是的。每个账号在有效期内均有保障，如遇问题我们免费修复或更换。'],
            ],
            [
                ['Berapa lama pembuatan website atau aplikasi?', 'How long does it take to build a website or app?', '网站或应用开发需要多长时间？'],
                ['Website company profile sekitar 1–2 minggu, toko online 3–5 minggu, dan aplikasi mobile 6–12 minggu tergantung fitur.', 'A company profile website takes about 1–2 weeks, an online store 3–5 weeks, and a mobile app 6–12 weeks depending on features.', '企业官网约1–2周，在线商店3–5周，移动应用视功能而定约6–12周。'],
            ],
            [
                ['Bagaimana sistem pembayarannya?', 'How does payment work?', '如何付款？'],
                ['Untuk akun AI dibayar di muka. Untuk proyek software, pembayaran bertahap: DP 50%, lalu pelunasan setelah proyek selesai.', 'AI accounts are paid upfront. Software projects are paid in stages: a 50% deposit, then the balance when the project is done.', 'AI账号需预付。软件项目分阶段付款：先付50%定金，项目完成后付清尾款。'],
            ],
            [
                ['Apakah saya bisa request fitur di luar paket?', 'Can I request features outside the package?', '可以定制套餐以外的功能吗？'],
                ['Tentu. Semua paket bisa disesuaikan. Konsultasikan kebutuhan Anda dan kami buatkan penawaran khusus.', 'Of course. All packages can be customised. Tell us your needs and we will prepare a custom quote.', '当然可以。所有套餐均可定制，告诉我们您的需求，我们将提供专属报价。'],
            ],
            [
                ['Apakah ada layanan setelah proyek selesai?', 'Is there support after the project is finished?', '项目完成后还有服务吗？'],
                ['Ada. Setiap proyek mendapat garansi perbaikan bug, dan Anda bisa melanjutkan dengan paket maintenance bulanan.', 'Yes. Every project includes a bug-fix warranty, and you can continue with a monthly maintenance plan.', '有的。每个项目都含缺陷修复保障，您也可以选择按月维护套餐。'],
            ],
        ];

        foreach ($items as $i => [$q, $a]) {
            Faq::create([
                'sort_order' => $i + 1, 'is_active' => true,
                ...self::l('question', $q), ...self::l('answer', $a),
            ]);
        }
    }
}
