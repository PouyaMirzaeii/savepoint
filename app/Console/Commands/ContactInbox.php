<?php

namespace App\Console\Commands;

use App\Models\ContactMessage;
use Illuminate\Console\Command;

class ContactInbox extends Command
{
    protected $signature = 'contact:inbox {id? : شناسه‌ی پیام} {--reply= : متن پاسخ}';
    protected $description = 'پیام‌های تماس رو نشون می‌ده و بهشون پاسخ می‌ده';

    public function handle(): int
    {
        $id = $this->argument('id');

        if (! $id) {
            $rows = ContactMessage::latest()->limit(30)->get()->map(fn ($m) => [
                $m->id, $m->name, $m->subject, $m->user_id ? 'عضو' : 'مهمان', $m->replied_at ? '✓ پاسخ داده' : 'منتظر',
            ]);
            $this->table(['ID', 'نام', 'موضوع', 'نوع', 'وضعیت'], $rows);
            return self::SUCCESS;
        }

        $m = ContactMessage::find($id);
        if (! $m) { $this->error('پیدایش نکردم'); return self::FAILURE; }

        if ($reply = $this->option('reply')) {
            $m->update(['reply' => $reply, 'replied_at' => now(), 'read_at' => now()]);
            $this->info('پاسخ ثبت شد ✓');
            return self::SUCCESS;
        }

        $m->update(['read_at' => $m->read_at ?? now()]);
        $this->line("از: {$m->name} <{$m->email}>");
        $this->line("موضوع: {$m->subject}");
        $this->line("\n{$m->message}\n");
        if ($m->reply) $this->info("پاسخ: {$m->reply}");
        return self::SUCCESS;
    }
}
