<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@almursyid.sch.id'],
            [
                'name' => 'Admin MAS Al Mursyid',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'guru@almursyid.sch.id'],
            [
                'name' => 'Guru MAS Al Mursyid',
                'password' => Hash::make('password123'),
                'role' => 'guru',
            ]
        );

        $beritaAwal = [
            [
                'title' => 'Penerimaan Peserta Didik Baru MAS Al Mursyid',
                'content' => 'Pendaftaran peserta didik baru tahun ajaran berjalan telah dibuka. Silakan pantau informasi jadwal seleksi dan berkas persyaratan resmi melalui portal sekolah.',
            ],
            [
                'title' => 'Kegiatan Pembiasaan Pagi dan Ekstrakurikuler Siswa',
                'content' => 'MAS Al Mursyid terus mendorong pengembangan akademik, keagamaan, serta minat bakat siswa melalui kegiatan rutin dan ekstrakurikuler.',
            ],
        ];

        foreach ($beritaAwal as $item) {
            $slug = Str::slug($item['title']);

            Post::updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $admin->id,
                    'title' => $item['title'],
                    'image' => null,
                    'content' => $item['content'],
                ]
            );
        }
    }
}