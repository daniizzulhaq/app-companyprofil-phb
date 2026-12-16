<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use Database\Seeders\Support\Localized;
use Database\Seeders\Support\PlaceholderImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PortfolioSeeder extends Seeder
{
    use Localized;

    public function run(): void
    {
        $items = [
            [
                'category' => 'web', 'client' => 'SMK Nusantara Digital', 'date' => '2025-08-12',
                'tech' => ['Laravel', 'MySQL', 'Tailwind CSS', 'Alpine.js'],
                'title' => ['Sistem Informasi Sekolah Terpadu', 'Integrated School Information System', '综合学校信息系统'],
                'excerpt' => [
                    'Platform akademik untuk absensi, nilai, dan pembayaran SPP yang dipakai lebih dari 1.200 siswa.',
                    'An academic platform for attendance, grades and tuition payments used by more than 1,200 students.',
                    '集考勤、成绩与学费缴纳于一体的教务平台，服务1200多名学生。',
                ],
                'body' => [
                    ['Sekolah membutuhkan satu sistem untuk menggantikan pencatatan manual yang tersebar di banyak spreadsheet.', 'Kami membangun portal untuk guru, siswa, dan orang tua dengan dashboard real-time, notifikasi WhatsApp, dan laporan otomatis. Waktu rekap nilai turun dari 3 hari menjadi kurang dari 1 jam.'],
                    ['The school needed one system to replace manual records scattered across many spreadsheets.', 'We built a portal for teachers, students and parents with real-time dashboards, WhatsApp notifications and automatic reports. Grade recap time dropped from 3 days to under 1 hour.'],
                    ['学校需要一个统一的系统来取代分散在大量表格中的手工记录。', '我们为教师、学生和家长打造了门户系统，具备实时仪表盘、WhatsApp通知与自动报表。成绩汇总时间从3天缩短至1小时以内。'],
                ],
            ],
            [
                'category' => 'web', 'client' => 'Batik Priangan', 'date' => '2025-05-20',
                'tech' => ['Laravel', 'Livewire', 'Midtrans', 'Tailwind CSS'],
                'title' => ['Toko Online Batik Priangan', 'Batik Priangan Online Store', 'Priangan蜡染在线商店'],
                'excerpt' => [
                    'E-commerce batik khas Jawa Barat dengan pembayaran otomatis dan ongkir real-time.',
                    'A West Java batik e-commerce site with automatic payments and real-time shipping rates.',
                    '西爪哇特色蜡染电商网站，支持自动支付与实时运费计算。',
                ],
                'body' => [
                    ['Batik Priangan ingin menjangkau pembeli di luar kota tanpa bergantung pada marketplace.', 'Kami merancang toko online dengan katalog yang kaya foto, integrasi Midtrans, cek ongkir otomatis, dan panel admin yang mudah. Penjualan online naik 3x dalam 4 bulan pertama.'],
                    ['Batik Priangan wanted to reach buyers outside the city without depending on marketplaces.', 'We designed an online store with a photo-rich catalog, Midtrans integration, automatic shipping rates and an easy admin panel. Online sales tripled in the first 4 months.'],
                    ['Priangan蜡染希望在不依赖电商平台的情况下触达外地买家。', '我们设计了图片丰富的在线商店，集成Midtrans支付、自动运费计算与易用的管理后台。上线前4个月在线销售额增长了3倍。'],
                ],
            ],
            [
                'category' => 'mobile', 'client' => 'KasirKu', 'date' => '2025-03-02',
                'tech' => ['Flutter', 'Firebase', 'Laravel API'],
                'title' => ['Aplikasi Kasir UMKM KasirKu', 'KasirKu POS App for SMEs', 'KasirKu中小企业收银应用'],
                'excerpt' => [
                    'Aplikasi kasir Android & iOS yang bisa offline, lengkap dengan stok dan laporan harian.',
                    'An offline-capable Android & iOS POS app with inventory and daily reports.',
                    '支持离线使用的Android与iOS收银应用，含库存管理与每日报表。',
                ],
                'body' => [
                    ['Banyak UMKM membutuhkan kasir digital yang tetap jalan meski internet tidak stabil.', 'KasirKu menyimpan transaksi secara lokal lalu sinkron otomatis saat online. Fitur cetak struk Bluetooth, multi-outlet, dan laporan laba membuat pemilik usaha lebih tenang.'],
                    ['Many SMEs need a digital cashier that keeps working even when the internet is unstable.', 'KasirKu stores transactions locally and syncs automatically when online. Bluetooth receipt printing, multi-outlet support and profit reports give owners peace of mind.'],
                    ['许多中小企业需要在网络不稳定时也能正常运行的数字收银系统。', 'KasirKu在本地保存交易并在联网时自动同步。蓝牙小票打印、多门店管理与利润报表让店主更加安心。'],
                ],
            ],
            [
                'category' => 'mobile', 'client' => 'Klinik Sehat Sentosa', 'date' => '2024-11-18',
                'tech' => ['Flutter', 'Laravel API', 'MySQL', 'OneSignal'],
                'title' => ['Aplikasi Booking Klinik SehatYuk', 'SehatYuk Clinic Booking App', 'SehatYuk诊所预约应用'],
                'excerpt' => [
                    'Booking dokter, antrean online, dan rekam medis ringkas dalam satu aplikasi.',
                    'Doctor booking, online queues and simple medical records in a single app.',
                    '医生预约、在线排队与简易病历，一个应用全搞定。',
                ],
                'body' => [
                    ['Antrean panjang di ruang tunggu menjadi keluhan utama pasien klinik.', 'Dengan SehatYuk, pasien memilih dokter dan jam kunjungan dari rumah, lalu menerima notifikasi saat gilirannya hampir tiba. Waktu tunggu rata-rata berkurang hingga 60%.'],
                    ['Long waiting-room queues were the clinic\'s top patient complaint.', 'With SehatYuk, patients choose a doctor and time slot from home and get notified when their turn is near. Average waiting time dropped by up to 60%.'],
                    ['候诊室排长队是诊所患者最大的抱怨。', '通过SehatYuk，患者在家即可选择医生与就诊时段，并在快轮到时收到通知。平均等候时间减少多达60%。'],
                ],
            ],
            [
                'category' => 'web', 'client' => 'PT Cepat Kirim Nusantara', 'date' => '2024-09-05',
                'tech' => ['React', 'Laravel', 'Chart.js', 'Redis'],
                'title' => ['Dashboard Analitik Logistik', 'Logistics Analytics Dashboard', '物流数据分析仪表盘'],
                'excerpt' => [
                    'Dashboard real-time untuk memantau ribuan pengiriman dan performa kurir setiap hari.',
                    'A real-time dashboard to monitor thousands of daily shipments and courier performance.',
                    '实时监控每日数千单配送与快递员表现的仪表盘。',
                ],
                'body' => [
                    ['Tim operasional kesulitan melihat gambaran besar dari data pengiriman yang terus bertambah.', 'Kami membangun dashboard dengan peta sebaran, grafik SLA, dan peringatan otomatis untuk paket terlambat. Keputusan operasional kini diambil berdasarkan data, bukan perkiraan.'],
                    ['The operations team struggled to see the big picture from ever-growing shipment data.', 'We built a dashboard with distribution maps, SLA charts and automatic alerts for late parcels. Operational decisions are now data-driven, not guesswork.'],
                    ['运营团队难以从不断增长的配送数据中把握全局。', '我们打造了含分布地图、SLA图表与延误包裹自动预警的仪表盘。如今运营决策以数据为依据，而非凭经验猜测。'],
                ],
            ],
            [
                'category' => 'mobile', 'client' => 'Kopi Kita Community', 'date' => '2024-06-21',
                'tech' => ['React Native', 'Node.js', 'PostgreSQL'],
                'title' => ['Aplikasi Komunitas Pecinta Kopi', 'Coffee Lovers Community App', '咖啡爱好者社区应用'],
                'excerpt' => [
                    'Aplikasi komunitas untuk event, ulasan kedai, dan program loyalitas member.',
                    'A community app for events, coffee shop reviews and a member loyalty program.',
                    '集活动、咖啡店点评与会员积分于一体的社区应用。',
                ],
                'body' => [
                    ['Komunitas Kopi Kita ingin menyatukan ribuan anggotanya di satu tempat.', 'Aplikasi ini menghadirkan kalender event, ulasan kedai dengan foto, poin loyalitas yang bisa ditukar di mitra, serta forum diskusi. Lebih dari 8.000 unduhan di tiga bulan pertama.'],
                    ['The Kopi Kita community wanted to bring thousands of members together in one place.', 'The app offers an event calendar, photo reviews of coffee shops, loyalty points redeemable at partners and discussion forums. Over 8,000 downloads in the first three months.'],
                    ['Kopi Kita社区希望将数千名成员聚集在同一个平台。', '应用提供活动日历、带图咖啡店点评、可在合作商户兑换的积分以及讨论论坛。上线三个月下载量超过8000次。'],
                ],
            ],
        ];

        foreach ($items as $i => $item) {
            $slug = Str::slug($item['title'][0]);
            $seed = 100 + $i * 7;

            $portfolio = Portfolio::create([
                'slug' => $slug,
                'category' => $item['category'],
                'client' => $item['client'],
                'image' => PlaceholderImage::make("portfolios/{$slug}.webp", $seed, $item['category']),
                'demo_url' => $item['category'] === 'web' ? 'https://example.com' : null,
                'technologies' => $item['tech'],
                'project_date' => $item['date'],
                'sort_order' => $i + 1,
                'is_active' => true,
                ...self::l('title', $item['title']),
                ...self::l('excerpt', $item['excerpt']),
                ...self::l('description', array_map(
                    fn (array $paragraphs) => collect($paragraphs)->map(fn ($p) => '<p>'.e($p).'</p>')->implode(''),
                    $item['body']
                )),
            ]);

            foreach ([1, 2] as $n) {
                $portfolio->images()->create([
                    'path' => PlaceholderImage::make("portfolios/gallery/{$slug}-{$n}.webp", $seed + $n, $item['category']),
                    'sort_order' => $n,
                ]);
            }
        }
    }
}
