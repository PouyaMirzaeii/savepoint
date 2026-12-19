<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('contact_messages', 'archived_at')) {
            Schema::table('contact_messages', function (Blueprint $table) {
                $table->timestamp('archived_at')->nullable()->after('replied_at');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('contact_messages', 'archived_at')) {
            Schema::table('contact_messages', function (Blueprint $table) {
                $table->dropColumn('archived_at');
            });
        }
    }
};
