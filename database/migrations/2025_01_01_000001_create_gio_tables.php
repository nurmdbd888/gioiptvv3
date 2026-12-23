<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->unique();
            $t->timestamp('email_verified_at')->nullable();
            $t->string('password');
            $t->string('phone')->nullable();
            $t->string('country')->nullable();
            $t->string('role', 20)->default('customer');
            $t->boolean('is_active')->default(true);
            $t->rememberToken();
            $t->timestamps();
        });

        Schema::create('plans', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('type', 20)->default('REGULAR'); // TRIAL | REGULAR | FOUR_K
            $t->unsignedInteger('duration_months')->default(1); // 0 = 24 hour trial
            $t->decimal('price', 8, 2)->default(0);
            $t->string('description')->nullable();
            $t->text('features')->nullable(); // one feature per line
            $t->boolean('is_active')->default(true);
            $t->boolean('is_featured')->default(false);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('order_ref')->unique();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('plan_id')->constrained();
            $t->string('status', 20)->default('active'); // active|trial|expired|suspended|cancelled
            $t->decimal('price', 8, 2)->default(0);
            $t->unsignedTinyInteger('devices')->default(1);
            $t->dateTime('start_date');
            $t->dateTime('expiry_date');
            $t->text('m3u_url')->nullable();
            $t->text('epg_url')->nullable();
            $t->text('xtream_host')->nullable();
            $t->string('xtream_username')->nullable();
            $t->string('xtream_password')->nullable();
            $t->string('xtream_name')->nullable();
            $t->text('portal_url')->nullable();
            $t->boolean('credentials_sent')->default(false);
            $t->dateTime('credentials_sent_at')->nullable();
            $t->string('share_token', 64)->nullable()->unique();
            $t->text('notes')->nullable();
            $t->string('imported_from')->nullable();
            $t->integer('last_reminder_days')->nullable();
            $t->timestamps();
            $t->index(['status', 'expiry_date']);
        });

        Schema::create('renewals', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('added_months');
            $t->decimal('price', 8, 2)->default(0);
            $t->dateTime('new_expiry');
            $t->string('note')->nullable();
            $t->timestamps();
        });

        Schema::create('tickets', function (Blueprint $t) {
            $t->id();
            $t->string('ticket_ref')->unique();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('subject');
            $t->string('priority', 20)->default('medium');
            $t->string('status', 20)->default('open'); // open|in_progress|resolved|closed
            $t->timestamps();
        });

        Schema::create('ticket_messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $t->string('sender_role', 20); // admin | customer
            $t->text('message');
            $t->timestamps();
        });

        Schema::create('blog_posts', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->text('excerpt')->nullable();
            $t->longText('content')->nullable();
            $t->string('cover_image')->nullable();
            $t->string('category')->nullable();
            $t->string('tags')->nullable();
            $t->string('status', 20)->default('draft'); // draft|published
            $t->string('meta_title')->nullable();
            $t->text('meta_desc')->nullable();
            $t->string('meta_keywords')->nullable();
            $t->string('og_image')->nullable();
            $t->unsignedInteger('views')->default(0);
            $t->dateTime('published_at')->nullable();
            $t->timestamps();
        });

        Schema::create('seo_pages', function (Blueprint $t) {
            $t->id();
            $t->string('page')->unique();
            $t->string('meta_title')->nullable();
            $t->text('meta_description')->nullable();
            $t->string('meta_keywords')->nullable();
            $t->string('og_image')->nullable();
            $t->timestamps();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary();
            $t->text('value')->nullable();
            $t->timestamps();
        });

        Schema::create('admin_notifications', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('message')->nullable();
            $t->string('link')->nullable();
            $t->boolean('is_read')->default(false);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['admin_notifications','settings','seo_pages','blog_posts','ticket_messages','tickets','renewals','orders','plans','users'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
