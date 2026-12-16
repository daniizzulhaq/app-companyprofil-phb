<?php

namespace Database\Seeders;

use App\Models\WorkStep;
use Database\Seeders\Support\Localized;
use Illuminate\Database\Seeder;

class WorkStepSeeder extends Seeder
{
    use Localized;

    public function run(): void
    {
        $items = [
            ['chat-bubble-left-right', ['Konsultasi', 'Consultation', '咨询'], [
                'Ceritakan kebutuhan Anda via WhatsApp atau form kontak. Gratis.',
                'Tell us what you need via WhatsApp or the contact form. Free of charge.',
                '通过WhatsApp或联系表单告诉我们您的需求，完全免费。',
            ]],
            ['clipboard-document-list', ['Pemesanan', 'Order', '下单'], [
                'Pilih paket, sepakati ruang lingkup dan jadwal, lalu lakukan pembayaran.',
                'Choose a package, agree on scope and timeline, then make the payment.',
                '选择套餐，确认范围与时间安排后完成付款。',
            ]],
            ['cog', ['Proses', 'Process', '执行'], [
                'Tim kami mengerjakan pesanan dengan update progres yang rutin dan transparan.',
                'Our team works on your order with regular, transparent progress updates.',
                '团队执行订单，并定期透明地更新进度。',
            ]],
            ['rocket-launch', ['Selesai & Support', 'Done & Support', '交付与支持'], [
                'Hasil diserahkan dan kami tetap mendampingi dengan garansi serta support.',
                'We deliver the result and stay with you with warranty and support.',
                '交付成果后，我们持续提供保障与技术支持。',
            ]],
        ];

        foreach ($items as $i => [$icon, $title, $desc]) {
            WorkStep::create([
                'icon' => $icon, 'sort_order' => $i + 1, 'is_active' => true,
                ...self::l('title', $title), ...self::l('description', $desc),
            ]);
        }
    }
}
