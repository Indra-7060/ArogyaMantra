<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Marks images that are temporary demo/stock imagery (downloaded from royalty-free sources) so they
 * can be labelled on the website and in the admin panel, and replaced when the client supplies real photos.
 * false = client-provided or uploaded by staff.
 */
return new class extends Migration
{
    private array $tables = [
        'product_images' => 'sort_order',
        'gallery_items' => 'alt',
        'services' => 'image',
        'banners' => 'image',
        'blog_posts' => 'featured_image',
        'product_categories' => 'image',
        'content_blocks' => 'value',
    ];

    public function up(): void
    {
        foreach ($this->tables as $table => $after) {
            if (! Schema::hasColumn($table, 'is_demo_image')) {
                Schema::table($table, function (Blueprint $t) use ($after) {
                    $t->boolean('is_demo_image')->default(false)->after($after);
                });
            }
        }
    }

    public function down(): void
    {
        foreach (array_keys($this->tables) as $table) {
            if (Schema::hasColumn($table, 'is_demo_image')) {
                Schema::table($table, fn (Blueprint $t) => $t->dropColumn('is_demo_image'));
            }
        }
    }
};
