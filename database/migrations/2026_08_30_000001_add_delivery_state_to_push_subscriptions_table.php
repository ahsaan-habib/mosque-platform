<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('push_subscriptions', function (Blueprint $table) {
            // The browser's own encryption scheme. Every current browser speaks
            // aes128gcm; the column exists so an older endpoint can say otherwise.
            $table->string('content_encoding', 20)->default('aes128gcm')->after('auth_token');

            // A push service that has rejected an endpoint enough times is
            // telling us it is gone. Counted so it can be dropped rather than
            // retried once a minute for ever.
            $table->unsignedTinyInteger('failure_count')->default(0)->after('advance_minutes');
            $table->timestamp('last_delivered_at')->nullable()->after('failure_count');
        });
    }

    public function down(): void
    {
        Schema::table('push_subscriptions', function (Blueprint $table) {
            $table->dropColumn(['content_encoding', 'failure_count', 'last_delivered_at']);
        });
    }
};
