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
            // Update Users Table  --- Add following Columns 
            $table->string('number')->after('name');
            $table->string('otp')->nullable()->after('number');
            $table->timestamp('expires_at')->nullable()->after('otp');

            // Modify existing column
            $table->string('password')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop added columns
            $table->dropColumn(['number', 'otp', 'expires_at']);
            // Revert password back to NOT NULL
            $table->string('password')->nullable(false)->change();
        });
    }
};
