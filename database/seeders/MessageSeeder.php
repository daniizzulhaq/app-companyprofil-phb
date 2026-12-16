<?php

namespace Database\Seeders;

use App\Models\Message;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        $messages = [
            ['Andi Saputra', 'andi@example.com', '081311112222', 'Tanya paket Claude Pro', 'Halo, apakah paket Claude Pro bisa dipakai untuk 2 perangkat sekaligus? Terima kasih.', null],
            ['Maria Gunawan', 'maria@example.com', '081322223333', 'Pembuatan website sekolah', 'Kami dari yayasan pendidikan ingin membuat website sekolah beserta PPDB online. Mohon info estimasi biaya.', now()->subDay()],
            ['Budi Hartono', 'budi@example.com', null, 'Aplikasi mobile untuk toko', 'Saya ingin membuat aplikasi pemesanan untuk toko bangunan saya. Bisa dijadwalkan konsultasi?', null],
        ];

        foreach ($messages as $i => [$name, $email, $phone, $subject, $body, $readAt]) {
            Message::forceCreate([
                'name' => $name, 'email' => $email, 'phone' => $phone,
                'subject' => $subject, 'message' => $body, 'read_at' => $readAt,
                'created_at' => now()->subHours(($i + 1) * 5),
            ]);
        }
    }
}
