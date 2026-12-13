<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $t) {
            $t->string('source_url', 500)->nullable()->after('cover_caption');
            $t->string('source_name', 100)->nullable()->after('source_url');
            $t->index('source_url');
        });
    }
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $t) {
            $t->dropIndex(['source_url']);
            $t->dropColumn(['source_url', 'source_name']);
        });
    }
};
