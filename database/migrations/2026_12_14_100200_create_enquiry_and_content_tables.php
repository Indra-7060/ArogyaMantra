<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ---------- Enquiries ----------
        Schema::create('appointment_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('patient_name');
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->string('department', 40)->index();
            $table->string('treatment')->nullable();
            $table->date('preferred_date')->nullable();
            $table->string('preferred_time', 20)->nullable();
            $table->text('message')->nullable();
            // new, contacted, scheduled, completed, cancelled, no_show — never auto-confirmed
            $table->string('status', 20)->default('new')->index();
            $table->text('internal_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('wig_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();
            $table->string('name');
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->string('for_whom', 20)->nullable(); // men, women
            $table->string('interest')->nullable(); // wig, patch, topper, extension, bonding...
            $table->string('concern')->nullable(); // hair loss, alopecia, chemotherapy...
            $table->string('preferred_contact', 20)->nullable(); // phone, whatsapp, email
            $table->text('message')->nullable();
            $table->string('status', 20)->default('new')->index();
            $table->text('internal_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('contact_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 20)->nullable();
            $table->string('subject')->nullable();
            $table->text('message');
            $table->string('status', 20)->default('new')->index();
            $table->text('internal_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // ---------- Blog ----------
        Schema::create('blog_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('author_name')->nullable();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('excerpt', 500)->nullable();
            $table->longText('body');
            $table->string('featured_image')->nullable();
            $table->string('status', 20)->default('draft')->index(); // draft, published
            $table->timestamp('published_at')->nullable()->index();
            $table->boolean('is_sample')->default(false);
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // ---------- Content ----------
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location')->nullable();
            $table->string('service')->nullable();
            $table->text('content');
            $table->unsignedTinyInteger('rating')->nullable();
            $table->boolean('is_approved')->default(false)->index(); // only approved + genuine are shown
            $table->boolean('is_sample')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category', 40)->index(); // clinic, products, skinergy, hair-regain, events
            $table->string('image');
            $table->string('alt')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            // panchakarma, panchabhoutik, yoga, skin, skin-hair, facility, hair-regain-service, hair-regain-concern, hair-regain-product
            $table->string('section', 40)->index();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('short_description', 500)->nullable();
            $table->longText('description')->nullable();
            $table->text('helpful_for')->nullable();
            $table->string('image')->nullable();
            $table->string('icon', 40)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true)->index();
            $table->boolean('needs_review')->default(true); // clinical content awaiting doctor approval
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('section', 40)->index(); // general, panchakarma, yoga, skinergy, hair-regain, shop
            $table->string('question');
            $table->text('answer');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->boolean('is_sample')->default(false);
            $table->timestamps();
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('placement', 40)->index(); // home-hero, shop-top, promo
            $table->string('title');
            $table->string('subtitle', 500)->nullable();
            $table->string('image')->nullable();
            $table->string('button_text')->nullable();
            $table->string('button_link')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('content_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // e.g. home.hero.title
            $table->string('group', 40)->index(); // home, about, doctor, contact, legal...
            $table->string('label');
            $table->string('type', 20)->default('text'); // text, textarea, html, image
            $table->longText('value')->nullable();
            $table->boolean('is_pending')->default(false); // awaiting client-approved content
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('group', 40)->default('general');
            $table->string('label');
            $table->string('type', 20)->default('text'); // text, textarea, number, boolean, url, email
            $table->text('value')->nullable();
            $table->boolean('is_pending')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'content_blocks', 'banners', 'faqs', 'services', 'gallery_items', 'testimonials',
            'blog_posts', 'blog_categories', 'contact_enquiries', 'wig_enquiries', 'appointment_enquiries'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
