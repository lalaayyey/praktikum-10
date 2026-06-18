<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = new \App\Models\User;
        $admin->name     = "Admin Aplikasi";
        $admin->username = "admin";
        $admin->email    = "admin@sisfo.com";
        $admin->level    = json_encode(["ADMIN"]);
        $admin->status   = "ACTIVE";
        $admin->password = \Hash::make("12345678");
        $admin->save();

        $this->command->info("✅ User Admin berhasil ditambahkan");
    }
}
