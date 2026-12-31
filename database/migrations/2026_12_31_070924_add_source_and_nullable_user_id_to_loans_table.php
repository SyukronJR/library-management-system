<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->string('source', 20)->default('ADMIN')->after('status');
        });

        DB::statement('ALTER TABLE `loans` MODIFY `user_id` BIGINT UNSIGNED NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE `loans` MODIFY `user_id` BIGINT UNSIGNED NOT NULL');

        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn('source');
        });
    }
};