<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /** Indonesian seed comments representing user-generated content. */
    private const COMMENTS = [
        'Selamat datang di Sugguestee! Senang bisa mampir ke sini. 🙌',
        'Buku tamunya keren, ringan dan mudah dipakai. Terima kasih!',
        'Saya sudah coba kirim komentar dan semuanya berjalan lancar.',
        'Semoga Sugguestee makin ramai pengunjung ya!',
        'Desainnya bersih dan nyaman dilihat, mantap!',
        'Layanan yang sangat cepat dan responsif, saya suka.',
        'Tampilan homeplenya sederhana tapi elemen-nya menarik.',
        'Saya akan merekomendasikan Sugguestee kepada teman-teman saya.',
        'Navigasinya mudah dipahami, bahkan untuk pengunjung pertama kali.',
        'Sangat membantu untuk menyampaikan saran dan masukan.',
        'Tampilan seluler juga nyaman diakses, bagus!',
        'Saya suka fitur komentar yang langsung tampil setelah dikirim.',
        'Warna dan tipografinya nyaman untuk mata.',
        'Cukup cepat buat membuka halaman ini, puas.',
        'Saya harap fitur-fitur baru ditambahkan kedepannya.',
        'Konfirmasi penghapusan komentar sudah jelas dan aman.',
        'Edit komentar berjalan dengan lancar, terima kasih.',
        'Maskir nomor telepon terlihat aman dan terlindungi.',
        'Saya senang bisa bergabung dengan komunitas Sugguestee.',
        'Buku tamu terbaik yang pernah saya coba sejauh ini.',
    ];

    /** Run the database seeds. */
    public function run(): void
    {
        // Create 10 users with realistic Indonesian names and phones.
        $users = User::factory()->count(10)->create();

        // Create 30 comments spread across the seeded users.
        Comment::factory()
            ->count(30)
            ->for($users->random())
            ->create();

        $this->command?->info('Seeded 10 users and 30 comments.');
    }
}
