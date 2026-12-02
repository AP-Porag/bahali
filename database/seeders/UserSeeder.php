<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Users from production dump. Password hashes are kept as-is,
     * so existing logins keep working.
     */
    public function run(): void
    {
        $rows = [
            [
                'id'                => 1,
                'name'              => 'Admin Main',
                'email'             => 'admin@app.com',
                'email_verified_at' => '2026-07-10 12:41:55',
                'password'          => '$2y$12$KAHHPqyQ9VNcmNQxPGVINe0RmGT8OAYM5DQtx6WFC6FEu4vp2Prsm',
                'role'              => 'admin',
                'otp_code'          => null,
                'otp_expires_at'    => null,
                'remember_token'    => null,
                'created_at'        => '2026-07-10 12:41:55',
                'updated_at'        => '2026-07-10 12:41:55',
            ],
        ];

        DB::table('users')->upsert($rows, ['id'], [
            'name',
            'email',
            'email_verified_at',
            'password',
            'role',
            'otp_code',
            'otp_expires_at',
            'remember_token',
            'created_at',
            'updated_at',
        ]);
    }
}
