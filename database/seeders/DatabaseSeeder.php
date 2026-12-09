<?php

namespace Database\Seeders;

use App\Models\AuthorityModel;
use App\Models\UrlModel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $email = 'superadmin@gomecogroup.com';
            UrlModel::where('linkName', 'superadmin')->lockForUpdate()->firstOrFail();
            $links = array_map(fn ($linkName) => ['linkName' => $linkName], UrlModel::SIDEBAR_LINKS);
            UrlModel::upsert($links, ['linkName'], ['linkName']);

            $data = User::where('email', $email)->first();

            if ($data) {
                if (! $data->hasAuthority('superadmin')) {
                    throw new RuntimeException('The seed email already belongs to an account without Super Admin authority.');
                }

            } else {
                $password = env('GOMECO_SUPERADMIN_PASSWORD');

                if (! is_string($password) || strlen($password) < 8 || strlen($password) > 72) {
                    throw new RuntimeException('Set GOMECO_SUPERADMIN_PASSWORD to a password between 8 and 72 bytes before seeding.');
                }

                $data = User::factory()->create([
                    'name' => 'Super Admin',
                    'identification' => '5sfg4s4f8wb1x',
                    'email' => $email,
                    'password' => Hash::make($password),
                    'active' => true,
                ]);
            }

            $access = UrlModel::whereIn('linkName', array_column($links, 'linkName'))->pluck('id')
                ->map(fn ($id) => ['linkName_id' => $id, 'user_id' => $data->id])
                ->all();

            AuthorityModel::upsert($access, ['user_id', 'linkName_id'], ['linkName_id']);
        });
    }
}
