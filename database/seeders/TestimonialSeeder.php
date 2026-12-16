<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Database\Seeders\Support\Localized;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    use Localized;

    public function run(): void
    {
        $items = [
            ['Rina Kartika', 'Owner, Batik Priangan', 5, [
                'Website toko online kami jadi jauh lebih profesional. Timnya sabar menjelaskan dan penjualan online naik signifikan.',
                'Our online store looks far more professional now. The team explained everything patiently and online sales rose significantly.',
                '我们的在线商店变得专业多了。团队耐心讲解，线上销售显著增长。',
            ]],
            ['Dimas Pratama', 'Content Creator', 5, [
                'Langganan Claude dan ChatGPT lewat Pasukan Hudang Berang prosesnya cepat banget, kurang dari sejam sudah aktif.',
                'Subscribing to Claude and ChatGPT through Pasukan Hudang Berang was super fast — active in under an hour.',
                '通过怒醒军团开通Claude和ChatGPT非常快，不到一小时就激活了。',
            ]],
            ['dr. Hendra Wijaya', 'Direktur, Klinik Sehat Sentosa', 5, [
                'Aplikasi booking yang dibuat sangat membantu pasien kami. Antrean jauh lebih tertib dan pasien lebih puas.',
                'The booking app has helped our patients a lot. Queues are far more orderly and patients are happier.',
                '他们开发的预约应用对患者帮助很大，排队更有序，患者满意度更高。',
            ]],
            ['Sari Anggraeni', 'HR Manager, PT Cepat Kirim Nusantara', 4, [
                'Paket AI Business Bundle membuat tim kami lebih produktif. Sesi pelatihan prompt-nya sangat bermanfaat.',
                'The AI Business Bundle made our team more productive. The prompt training session was very useful.',
                'AI商务套餐让团队效率大幅提升，提示词培训非常实用。',
            ]],
            ['Kevin Tanoto', 'Founder, KasirKu', 5, [
                'Dari desain sampai rilis di Play Store semuanya rapi dan tepat waktu. Komunikasinya juga enak.',
                'From design to Play Store release, everything was neat and on time. Communication was great too.',
                '从设计到上架Play Store，一切井井有条且按时交付，沟通也很顺畅。',
            ]],
        ];

        foreach ($items as $i => [$name, $position, $rating, $content]) {
            Testimonial::create([
                'name' => $name, 'position' => $position, 'rating' => $rating,
                'sort_order' => $i + 1, 'is_active' => true,
                ...self::l('content', $content),
            ]);
        }
    }
}
