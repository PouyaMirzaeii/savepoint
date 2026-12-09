<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;

class MakeAdminCommand extends Command
{
    protected $signature = 'savepoint:make-admin {email : ایمیل کاربر ثبت‌نام‌شده} {--role=admin : admin یا editor}';

    protected $description = 'نقش مدیر (یا سردبیر) به یک کاربر می‌دهد و ایمیلش را تأیید‌شده علامت می‌زند';

    public function handle(): int
    {
        $role = Role::where('slug', $this->option('role'))->first();

        if (! $role) {
            $this->error('نقش نامعتبر است. فقط admin، editor یا user.');

            return self::FAILURE;
        }

        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('کاربری با این ایمیل پیدا نشد. اول در سایت ثبت‌نام کن.');

            return self::FAILURE;
        }

        // role_id عمداً fillable نیست، پس با forceFill ست می‌شود
        $user->forceFill([
            'role_id' => $role->id,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        $this->info("✅ {$user->username} حالا «{$role->slug}» است.");

        return self::SUCCESS;
    }
}