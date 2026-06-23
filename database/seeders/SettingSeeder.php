<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General Settings
            [
                'key' => 'app_name',
                'group' => 'general',
                'label' => 'Nama Aplikasi',
                'value' => 'Basecamp Pendakian',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'key' => 'app_description',
                'group' => 'general',
                'label' => 'Deskripsi Aplikasi',
                'value' => 'Sistem Manajemen Basecamp Pendakian',
                'type' => 'textarea',
                'order' => 2,
            ],
            [
                'key' => 'app_logo',
                'group' => 'general',
                'label' => 'Logo Aplikasi',
                'value' => null,
                'type' => 'file',
                'order' => 3,
            ],
            [
                'key' => 'app_favicon',
                'group' => 'general',
                'label' => 'Favicon',
                'value' => null,
                'type' => 'file',
                'order' => 4,
            ],

            // Contact Settings
            [
                'key' => 'contact_phone',
                'group' => 'contact',
                'label' => 'Nomor Telepon',
                'value' => '+62 812-3456-7890',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'key' => 'contact_email',
                'group' => 'contact',
                'label' => 'Email',
                'value' => 'info@basecamp.com',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'key' => 'contact_address',
                'group' => 'contact',
                'label' => 'Alamat',
                'value' => 'Jl. Pendakian No. 123',
                'type' => 'textarea',
                'order' => 3,
            ],

            // Footer Settings
            [
                'key' => 'footer_text',
                'group' => 'footer',
                'label' => 'Teks Footer',
                'value' => 'Basecamp Pendakian — Sistem Manajemen Basecamp',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'key' => 'footer_copyright',
                'group' => 'footer',
                'label' => 'Copyright',
                'value' => 'Basecamp Pendakian',
                'type' => 'text',
                'order' => 2,
            ],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
