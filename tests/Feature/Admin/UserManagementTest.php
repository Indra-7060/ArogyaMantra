<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserManagementTest extends AdminTestCase
{
    public function test_super_admin_creates_staff_user_with_role(): void
    {
        $this->actingAs($this->staff())->post(route('admin.users.store'), [
            'name' => 'Front Desk', 'email' => 'desk@example.com', 'role' => 'editor',
            'password' => 'welcome123', 'password_confirmation' => 'welcome123',
        ])->assertRedirect(route('admin.users.index'));

        $user = User::where('email', 'desk@example.com')->firstOrFail();
        $this->assertSame('editor', $user->role);
        $this->assertTrue($user->is_active);
        $this->assertTrue(Hash::check('welcome123', $user->password));
    }

    public function test_weak_password_and_customer_role_are_rejected(): void
    {
        $this->actingAs($this->staff())->post(route('admin.users.store'), [
            'name' => 'X', 'email' => 'x@example.com', 'role' => 'customer', 'password' => 'short', 'password_confirmation' => 'short',
        ])->assertSessionHasErrors(['role', 'password']);
    }

    public function test_cannot_delete_or_demote_self(): void
    {
        $me = $this->staff();
        $this->staff(); // another super admin exists

        $this->actingAs($me)->delete(route('admin.users.destroy', $me))->assertSessionHas('error');
        $this->assertNotSoftDeleted($me);

        $this->actingAs($me)->put(route('admin.users.update', $me), [
            'name' => $me->name, 'email' => $me->email, 'role' => 'editor', 'is_active' => '1',
        ])->assertSessionHasErrors('role');
        $this->assertSame('super_admin', $me->fresh()->role);
    }

    public function test_super_admin_can_demote_and_delete_other_staff(): void
    {
        $me = $this->staff();
        $other = $this->staff();
        $editor = $this->staff('editor');

        $this->actingAs($me)->put(route('admin.users.update', $other), ['name' => $other->name, 'email' => $other->email, 'role' => 'admin', 'is_active' => '1'])
            ->assertRedirect(route('admin.users.index'))->assertSessionHasNoErrors();
        $this->assertSame('admin', $other->fresh()->role);

        $this->actingAs($me)->delete(route('admin.users.destroy', $editor))->assertRedirect(route('admin.users.index'));
        $this->assertSoftDeleted($editor);
    }

    public function test_cannot_deactivate_self(): void
    {
        $me = $this->staff();
        // is_active omitted = unticked
        $this->actingAs($me)->put(route('admin.users.update', $me), ['name' => $me->name, 'email' => $me->email, 'role' => 'super_admin'])
            ->assertSessionHasErrors('role');
        $this->assertTrue($me->fresh()->is_active);
    }

    public function test_users_routes_do_not_expose_customers(): void
    {
        $customer = $this->customer();
        $this->actingAs($this->staff())->get(route('admin.users.edit', $customer))->assertNotFound();
    }
}
