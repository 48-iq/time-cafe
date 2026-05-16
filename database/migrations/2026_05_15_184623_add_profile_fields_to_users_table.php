<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->after('id');
            $table->string('last_name')->after('first_name');
            $table->date('birth_date')->nullable()->after('last_name');
            $table->string('avatar')->nullable()->after('birth_date');
            $table->string('role')->default('user')->after('avatar');
            $table->boolean('is_blocked')->default(false)->after('role');

            $table->dropColumn('name');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['first_name', 'last_name', 'birth_date', 'avatar', 'role', 'is_blocked']);
            $table->string('name')->after('id');
        });
    }
};
