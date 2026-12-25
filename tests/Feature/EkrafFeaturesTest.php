<?php

namespace Tests\Feature;

use App\Models\Agenda;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EkrafFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_config_has_21_subsectors_and_landing_hides_internal_calendar_for_guest(): void
    {
        $this->assertCount(21, config('ekraf.subsektor'));

        Agenda::create([
            'tanggal' => '2026-12-15',
            'nama' => 'Rapat Rahasia Internal',
            'jenis' => 'meeting',
            'jam' => '09.00 WITA',
            'lokasi' => 'Ruang Rapat',
        ]);

        $res = $this->get('/');
        $res->assertOk();
        $res->assertViewHas('data', fn ($data) => ! $data['canSeeCalendar']
            && $data['kalender'] === [] && count($data['subsektor']) === 21);
        $res->assertDontSee('Rapat Rahasia Internal');
        $res->assertSee(route('login'));
    }

    public function test_internal_calendar_requires_login_and_allows_only_support_admin_to_write(): void
    {
        $this->get('/agenda')->assertRedirect('/login');

        $pelaku = User::factory()->create(['role' => 'user']);
        $this->actingAs($pelaku)->get('/agenda')->assertForbidden();

        $reader = User::factory()->create(['role' => 'admin']);
        $this->actingAs($reader)->get('/agenda')->assertOk();
        $this->post('/agenda', [])->assertForbidden();

        $actor = User::factory()->create(['role' => 'support_admin']);
        $this->actingAs($actor)->get('/agenda')->assertOk();

        // Create meeting
        $this->actingAs($actor)->post('/agenda', [
            'tanggal' => '2026-12-20',
            'nama' => "Meeting Internal",
            'jenis' => 'meeting',
            'jam' => '10.00 WITA',
            'lokasi' => 'Kantor Komite',
            'peserta' => 'Sekretaris, Tim, Admin',
            'tautan' => 'https://meet.google.com/abc-defg-hij',
            'deskripsi' => 'Pembahasan program kerja',
        ])->assertRedirect('/agenda');

        $agenda = Agenda::where('nama', "Meeting Internal")->firstOrFail();

        // Show detail
        $this->actingAs($actor)->get("/agenda/{$agenda->id}")
            ->assertOk()
            ->assertSee("Meeting Internal")
            ->assertSee('Sekretaris, Tim, Admin')
            ->assertSee('Pembahasan program kerja');

        // Edit & Update
        $this->actingAs($actor)->get("/agenda/{$agenda->id}/edit")->assertOk();
        $this->actingAs($actor)->put("/agenda/{$agenda->id}", [
            'tanggal' => '2026-12-21',
            'nama' => "Meeting Internal Updated",
            'jenis' => 'kurasi',
            'jam' => '13.00 WITA',
            'lokasi' => 'Aula Badung',
        ])->assertRedirect('/agenda');

        $this->assertDatabaseHas('agendas', [
            'id' => $agenda->id,
            'nama' => "Meeting Internal Updated",
            'jenis' => 'kurasi',
        ]);

        // Delete
        $this->actingAs($actor)->delete("/agenda/{$agenda->id}")->assertRedirect('/agenda');
        $this->assertDatabaseMissing('agendas', ['id' => $agenda->id]);
    }

    public function test_admin_sidebar_with_landing_link_and_user_crud(): void
    {
        $admin = User::factory()->create(['role' => 'support_admin']);

        // Dashboard admin has sidebar, desktop hamburger toggle, and landing page button
        $dash = $this->actingAs($admin)->get('/admin');
        $dash->assertOk()
            ->assertSee('admin-sidebar')
            ->assertSee('adminSidebarToggle')
            ->assertSee('sidebar-muted')
            ->assertSee('Kelola Konten')
            ->assertSee('Landing Page')
            ->assertSee(route('home'));

        // User Create (with password eye preview toggles)
        $this->actingAs($admin)->get('/admin/users/create')
            ->assertOk()
            ->assertSee('action="'.route('admin.users.store').'"', false)
            ->assertSee('data-pwd-toggle="password"', false)
            ->assertSee('data-pwd-toggle="password_confirmation"', false);
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Ibu Sekretaris',
            'email' => 'sekretaris@ekrafbadung.test',
            'role' => 'user',
            'password' => 'Rahasia#123',
            'password_confirmation' => 'Rahasia#123',
        ])->assertRedirect('/admin/users');

        $created = User::where('email', 'sekretaris@ekrafbadung.test')->firstOrFail();
        $this->assertSame('user', $created->role);

        // User Show
        $this->actingAs($admin)->get("/admin/users/{$created->id}")
            ->assertOk()
            ->assertSee('Ibu Sekretaris')
            ->assertSee($created->roleLabel());

        // User Edit & Update
        $this->actingAs($admin)->get("/admin/users/{$created->id}/edit")->assertOk();
        $this->actingAs($admin)->put("/admin/users/{$created->id}", [
            'name' => 'Tim Kreatif',
            'email' => 'tim@ekrafbadung.test',
            'role' => 'admin',
        ])->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', [
            'id' => $created->id,
            'name' => 'Tim Kreatif',
            'email' => 'tim@ekrafbadung.test',
            'role' => 'admin',
        ]);

        // Self-delete is prevented
        $this->actingAs($admin)->delete("/admin/users/{$admin->id}")
            ->assertSessionHasErrors('user');

        // User Delete
        $this->actingAs($admin)->delete("/admin/users/{$created->id}")
            ->assertRedirect('/admin/users');
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }

    public function test_register_requires_strong_password_and_shows_checklist(): void
    {
        $this->get('/daftar')
            ->assertOk()
            ->assertSee('pwdChecklist')
            ->assertSee('* ^ $ # @');

        // Weak password rejected
        $this->post('/daftar', [
            'name' => 'Tester',
            'email' => 'weak@ekrafbadung.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('password');

        // Strong password accepted
        $this->post('/daftar', [
            'name' => 'Tester Kuat',
            'email' => 'strong@ekrafbadung.test',
            'password' => 'Kreatif#2026',
            'password_confirmation' => 'Kreatif#2026',
        ])->assertRedirect('/umkm/create');
    }

    public function test_umkm_wizard_form_and_internal_detail_page(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $owner = User::factory()->create(['role' => 'user']);
        $other = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'support_admin']);

        $this->actingAs($owner)->get('/umkm/create')
            ->assertOk()
            ->assertSee('umkmWizardForm')
            ->assertSee('Previous')
            ->assertSee('Next');

        $umkm = Umkm::create([
            'user_id' => $owner->id,
            'nama_pelaku' => 'Made Kreatif',
            'nama_brand' => 'Endek Karya Badung',
            'kecamatan' => 'Mengwi',
            'kategori' => 'Fashion',
            'no_wa' => '081234567890',
            'alamat' => 'Jl. Raya Mengwi No. 1',
            'media_sosial' => 'Instagram: @endekkarya',
            'produk' => "Kain Endek\nSelendang",
            'cerita_usaha' => 'Usaha tenun tradisional turun temurun.',
            'legalitas' => ['HKI', 'Halal'],
            'kesiapan' => ['Komitmen ketersediaan stok produk memadai selama kegiatan berlangsung'],
            'setuju_data' => true,
            'tampilkan_kontak' => true,
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        $umkm->files()->create(['jenis' => 'ktp', 'path' => 'umkm/1/ktp/ktp.jpg', 'nama_asli' => 'ktp-made.jpg']);
        $umkm->files()->create(['jenis' => 'nib', 'path' => 'umkm/1/nib/nib.pdf', 'nama_asli' => 'nib-made.pdf']);
        $umkm->files()->create(['jenis' => 'produk', 'path' => 'umkm/1/produk/p1.jpg', 'nama_asli' => 'produk-1.jpg']);
        $umkm->files()->create(['jenis' => 'produk', 'path' => 'umkm/1/produk/p2.jpg', 'nama_asli' => 'produk-2.jpg']);
        $umkm->files()->create(['jenis' => 'legalitas', 'label' => 'HKI', 'path' => 'umkm/1/legalitas/hki.jpg', 'nama_asli' => 'sertifikat-hki.jpg']);

        // Other user cannot view
        $this->actingAs($other)->get("/umkm/{$umkm->id}")->assertForbidden();

        // Owner and admin can view full internal detail including KTP, NIB, legalitas & multi-photo gallery
        foreach ([$owner, $admin] as $viewer) {
            $this->actingAs($viewer)->get("/umkm/{$umkm->id}")
                ->assertOk()
                ->assertSee('Endek Karya Badung')
                ->assertSee('Made Kreatif')
                ->assertSee('ktp-made.jpg')
                ->assertSee('nib-made.pdf')
                ->assertSee('produk-1.jpg')
                ->assertSee('produk-2.jpg')
                ->assertSee('sertifikat-hki.jpg')
                ->assertSee('Usaha tenun tradisional turun temurun.');
        }

        // Admin UMKM supports Grid / List view and shows published (approved) items
        $published = Umkm::create([
            'user_id' => $owner->id,
            'nama_pelaku' => 'Nyoman Publish',
            'nama_brand' => 'Kriya Publish Badung',
            'kecamatan' => 'Kuta',
            'kategori' => 'Kriya',
            'no_wa' => '081299988877',
            'alamat' => 'Jl. Pantai Kuta',
            'produk' => 'Ukiran Kayu',
            'setuju_data' => true,
            'status' => 'approved',
            'submitted_at' => now(),
        ]);

        $this->actingAs($admin)->get('/admin/umkm')
            ->assertOk()
            ->assertSee('umkmGridView')
            ->assertSee('umkmListView')
            ->assertSee('data-view-mode="grid"', false)
            ->assertSee('data-view-mode="list"', false)
            ->assertSee($published->nama_brand)
            ->assertSee($umkm->nama_brand)
            ->assertSee('Publish');
    }
}
