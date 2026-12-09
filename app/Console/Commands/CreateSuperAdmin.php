<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\UrlModel;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateSuperAdmin extends Command
{
    protected $signature = 'gomeco:superadmin';

    protected $description = 'Create a Service Gomeco Super Admin account';

    public function handle(): int
    {
        $name = $this->ask('Name');
        $email = $this->ask('Email');
        $password = $this->secret('Password');
        $confirmation = $this->secret('Confirm password');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        DB::transaction(function () use ($validator) {
            UrlModel::where('linkName', 'superadmin')->lockForUpdate()->firstOrFail();
            $linkIds = UrlModel::whereIn('linkName', UrlModel::SIDEBAR_LINKS)->pluck('id');
            $attributes = $validator->validated();
            $attributes['password'] = Hash::make($attributes['password']);
            $user = User::create($attributes + ['active' => true]);
            $user->authorityLinks()->attach($linkIds);
        });

        $this->info('Super Admin account created.');

        return self::SUCCESS;
    }
}
