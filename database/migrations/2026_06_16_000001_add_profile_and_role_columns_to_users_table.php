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
            $table->enum('role', ['admin', 'pimpinan', 'petugas'])
                ->after('password');
            $table->string('foto_profile')
                ->nullable()
                ->after('role');
            $table->string('no_telepon')
                ->nullable()
                ->after('foto_profile');
            $table->string('jabatan')
                ->nullable()
                ->after('no_telepon');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'foto_profile',
                'no_telepon',
                'jabatan',
            ]);
        });
    }
};
