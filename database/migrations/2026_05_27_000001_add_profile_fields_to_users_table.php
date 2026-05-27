<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar_path')->nullable()->after('email');
            $table->string('phone', 30)->nullable()->after('avatar_path');
            $table->text('bio')->nullable()->after('phone');
            $table->string('timezone', 60)->default('UTC')->after('bio');
            $table->string('preferred_language', 10)->default('en')->after('timezone');
            // Notification preferences: { enabled: bool, prayers: {fajr,sunrise,dhuhr,asr,maghrib,isha}, advance_minutes: 5 }
            $table->json('notification_preferences')->nullable()->after('preferred_language');
            $table->boolean('is_member')->default(false)->after('is_admin');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'avatar_path', 'phone', 'bio', 'timezone',
                'preferred_language', 'notification_preferences', 'is_member',
            ]);
        });
    }
};
