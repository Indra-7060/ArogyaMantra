<?php

namespace Tests\Feature\Admin;

use App\Models\ContentBlock;
use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ContentAndSettingsTest extends AdminTestCase
{
    public function test_content_update_clears_cache(): void
    {
        $block = ContentBlock::create(['key' => 'home.hero.title', 'group' => 'home', 'label' => 'Hero title', 'type' => 'text', 'value' => 'Old title', 'is_pending' => true]);
        $this->assertSame('Old title', content('home.hero.title')); // warms the cache

        $this->actingAs($this->staff('editor'))->put(route('admin.content.update'), [
            'blocks' => [$block->id => ['value' => 'Ancient Wisdom. Modern Wellness.']],
        ])->assertSessionHas('success');

        $this->assertSame('Ancient Wisdom. Modern Wellness.', content('home.hero.title'));
        $this->assertFalse($block->fresh()->is_pending);
    }

    public function test_content_image_upload(): void
    {
        Storage::fake('public');
        $block = ContentBlock::create(['key' => 'doctor.photo', 'group' => 'doctor', 'label' => 'Photo', 'type' => 'image', 'value' => '']);
        $this->actingAs($this->staff())->put(route('admin.content.update'), [
            'blocks' => [$block->id => ['keep' => '1', 'is_pending' => '1']],
            'images' => [$block->id => UploadedFile::fake()->image('doctor.jpg')],
        ])->assertSessionHasNoErrors();

        $path = $block->fresh()->value;
        $this->assertStringStartsWith('images/uploads/content/', $path);
        Storage::disk('public')->assertExists($path);
        $this->assertSame($path, content('doctor.photo'));
    }

    public function test_settings_update_and_validation(): void
    {
        $email = Setting::create(['key' => 'email', 'group' => 'contact', 'label' => 'Email', 'type' => 'email', 'value' => '', 'is_pending' => true]);
        $fee = Setting::create(['key' => 'shipping_flat_fee', 'group' => 'shop', 'label' => 'Fee', 'type' => 'number', 'value' => '60']);
        $cod = Setting::create(['key' => 'cod_enabled', 'group' => 'shop', 'label' => 'COD', 'type' => 'boolean', 'value' => '1']);
        $this->assertSame('60', setting('shipping_flat_fee'));
        $admin = $this->staff('admin');

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'settings' => [$email->id => ['value' => 'not-an-email'], $fee->id => ['value' => 'abc'], $cod->id => ['value' => '1']],
        ])->assertSessionHasErrors(["settings.{$email->id}.value", "settings.{$fee->id}.value"]);

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'settings' => [$email->id => ['value' => 'clinic@example.com'], $fee->id => ['value' => '80'], $cod->id => ['value' => '0']],
        ])->assertSessionHas('success');

        $this->assertSame('clinic@example.com', setting('email'));
        $this->assertSame('80', setting('shipping_flat_fee'));
        $this->assertSame('0', setting('cod_enabled'));
        $this->assertFalse($email->fresh()->is_pending);
    }

    public function test_editor_cannot_change_settings(): void
    {
        $this->actingAs($this->staff('editor'))->get(route('admin.settings.index'))->assertForbidden();
    }
}
