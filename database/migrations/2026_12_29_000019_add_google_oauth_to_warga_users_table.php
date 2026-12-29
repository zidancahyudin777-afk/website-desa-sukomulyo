<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('warga_users', function (Blueprint $table) {
            if (! Schema::hasColumn('warga_users', 'google_id')) {
                $table->string('google_id')->nullable()->unique()->after('email');
            }
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('warga_users', function (Blueprint $table) {
            if (Schema::hasColumn('warga_users', 'google_id')) {
                $table->dropUnique('warga_users_google_id_unique');
                $table->dropColumn('google_id');
            }
        });
    }
};
