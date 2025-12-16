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
            if (!Schema::hasColumn('users', 'email_notifications')) {
                $table->boolean('email_notifications')->default(true);
            }
            if (!Schema::hasColumn('users', 'push_notifications')) {
                $table->boolean('push_notifications')->default(false);
            }
            if (!Schema::hasColumn('users', 'marketing_notifications')) {
                $table->boolean('marketing_notifications')->default(false);
            }

            if (!Schema::hasColumn('users', 'profile_visible')) {
                $table->boolean('profile_visible')->default(true);
            }
            if (!Schema::hasColumn('users', 'show_activity')) {
                $table->boolean('show_activity')->default(true);
            }
            if (!Schema::hasColumn('users', 'allow_messages')) {
                $table->boolean('allow_messages')->default(true);
            }

            if (!Schema::hasColumn('users', 'language')) {
                $table->string('language', 8)->default('es');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'email_notifications')) {
                $table->dropColumn('email_notifications');
            }
            if (Schema::hasColumn('users', 'push_notifications')) {
                $table->dropColumn('push_notifications');
            }
            if (Schema::hasColumn('users', 'marketing_notifications')) {
                $table->dropColumn('marketing_notifications');
            }

            if (Schema::hasColumn('users', 'profile_visible')) {
                $table->dropColumn('profile_visible');
            }
            if (Schema::hasColumn('users', 'show_activity')) {
                $table->dropColumn('show_activity');
            }
            if (Schema::hasColumn('users', 'allow_messages')) {
                $table->dropColumn('allow_messages');
            }

            if (Schema::hasColumn('users', 'language')) {
                $table->dropColumn('language');
            }
        });
    }
};
