<?php

namespace Tests\Feature;

use App\Models\LandingSection;
use App\Models\User;
use Database\Seeders\LandingContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisiMisiAndLogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_publish_and_revise_visi_misi_without_seeding(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'support_admin']));
        $this->get(route('admin.visi-misi.edit'))->assertOk()->assertSee('Terwujudnya Kabupaten Badung');
        $this->put(route('admin.visi-misi.update'), ['visi' => '', 'misi' => ' '])
            ->assertSessionHasErrors(['visi', 'misi']);

        foreach (['Visi pertama', 'Visi terbaru'] as $visi) {
            $this->put(route('admin.visi-misi.update'), ['visi' => $visi, 'misi' => "Poin satu\r\nPoin dua"])
                ->assertRedirect(route('admin.visi-misi.edit'));
            $this->get(route('profil.index'))->assertOk()->assertSee($visi)
                ->assertSeeInOrder(['<li>Poin satu</li>', '<li>Poin dua</li>'], false);
        }
        $this->assertDatabaseCount('landing_items', 2);
    }

    public function test_existing_cms_items_are_updated_in_place(): void
    {
        $this->seed(LandingContentSeeder::class);
        $section = LandingSection::where('key', 'visi-misi')->firstOrFail();
        $ids = $section->items->modelKeys();
        $this->actingAs(User::factory()->create(['role' => 'support_admin']))
            ->put(route('admin.visi-misi.update'), ['visi' => 'Arah baru', 'misi' => 'Tujuan baru'])
            ->assertSessionHasNoErrors();
        $this->assertSame($ids, $section->refresh()->items->modelKeys());
        $this->assertSame(['Arah baru', 'Tujuan baru'], $section->items->pluck('description')->all());
    }

    public function test_only_superadmin_can_edit_visi_misi(): void
    {
        foreach (['admin', 'user'] as $role) {
            $this->actingAs(User::factory()->create(['role' => $role]));
            $this->get(route('admin.visi-misi.edit'))->assertForbidden();
            $this->put(route('admin.visi-misi.update'), ['visi' => 'X', 'misi' => 'Y'])->assertForbidden();
        }
    }

    public function test_person_icon_offers_account_switch_for_every_signed_in_role(): void
    {
        foreach (['admin', 'support_admin', 'user'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->get(route('home'))->assertOk()
                ->assertSee('class="btn btn-forest nav-login" href="'.route('login').'"', false);
            $this->get(route('login'))->assertOk()->assertViewIs('auth.account')
                ->assertSee($user->name)->assertSee('Keluar dan ganti akun')
                ->assertSee(route('logout'))->assertSee(route('dashboard'));
            $this->post(route('logout'))->assertRedirect(route('login'));
            $this->assertGuest();
        }
    }

    public function test_logout_clears_session_and_allows_another_account_to_sign_in(): void
    {
        $other = User::factory()->create(['role' => 'user', 'password' => 'Example123!']);
        $admin = User::factory()->create(['role' => 'admin']);
        $cookie = auth()->guard()->getRecallerName();
        $login = $this->post(route('login'), ['email' => $admin->email, 'password' => 'password', 'remember' => 'on'])
            ->assertCookie($cookie);
        $this->get(route('login'))->assertOk()->assertSee(route('logout'));
        $this->withSession(['previous_account' => true])
            ->call('POST', route('logout'), [], [$cookie => $login->getCookie($cookie, false)->getValue()])
            ->assertRedirect(route('login'))->assertSessionMissing('previous_account')->assertCookieExpired($cookie);
        $this->assertGuest();
        $this->get(route('login'))->assertOk()->assertViewIs('auth.login');
        $this->post(route('login'), ['email' => $other->email, 'password' => 'Example123!'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($other);
        $this->get(route('dashboard'))->assertRedirect(route('umkm.index'));
        $this->get(route('admin.dashboard'))->assertForbidden();
    }
}
