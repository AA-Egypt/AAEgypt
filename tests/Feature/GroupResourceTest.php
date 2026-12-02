<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class GroupResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_admin_and_delegate_can_access_groups_admin_resource(): void
    {
        $secret = 'JBSWY3DPEHPK3PXP';

        $admin = User::factory()->webAdmin()->create([
            'must_change_password' => false,
            'totp_secret' => Crypt::encryptString($secret),
        ]);

        $delegate = User::factory()->create([
            'role' => 'delegate',
            'must_change_password' => false,
            'totp_secret' => Crypt::encryptString($secret),
        ]);

        $gsr = User::factory()->create([
            'role' => 'gsr',
            'must_change_password' => false,
            'totp_secret' => Crypt::encryptString($secret),
        ]);

        Group::create([
            'name_en' => 'Maadi Group',
            'name_ar' => 'مجموعة المعادي',
            'slug' => 'maadi-group',
            'contact_name' => 'Test Contact',
            'contact_email' => 'contact@aaegypt.org',
            'contact_phone' => '+201000000000',
        ]);

        $this->actingAs($admin)
            ->withSession(['mfa_verified' => true])
            ->get('/admin/groups')
            ->assertStatus(200)
            ->assertSee('Maadi Group')
            ->assertSee('Test Contact');

        $this->actingAs($delegate)
            ->withSession(['mfa_verified' => true])
            ->get('/admin/groups')
            ->assertStatus(403);

        $this->actingAs($gsr)
            ->withSession(['mfa_verified' => true])
            ->get('/admin/groups')
            ->assertStatus(403);
    }
}
