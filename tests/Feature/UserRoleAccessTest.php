<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\RiwayatAset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private function createAset(): Aset
    {
        return Aset::create([
            'nama_barang' => 'Laptop Lab TI',
            'kode_barang' => 'TI-001',
            'harga' => 12000000,
            'jumlah' => 1,
            'gedung' => 'Gedung A10',
            'lantai' => 'Lantai 1',
            'ruangan' => 'Lab Komputasi',
        ]);
    }

    public function test_newly_registered_user_gets_user_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Mahasiswa Baru',
            'email' => 'mahasiswa@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertDatabaseHas('users', [
            'email' => 'mahasiswa@example.com',
            'role' => 'user',
        ]);
    }

    public function test_user_role_can_view_read_only_pages_without_mutation_buttons(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $aset = $this->createAset();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertDontSee('Import CSV')
            ->assertDontSee('Kelola User');

        $this->actingAs($user)
            ->get(route('aset.index'))
            ->assertStatus(200)
            ->assertSee($aset->nama_barang)
            ->assertSee('Detail')
            ->assertDontSee('+ Tambah Aset')
            ->assertDontSee('Kotak Sampah');

        $this->actingAs($user)
            ->get(route('aset.show', $aset->id))
            ->assertStatus(200)
            ->assertDontSee('Edit Aset');

        $this->actingAs($user)
            ->get(route('riwayat.index'))
            ->assertStatus(200);

        $this->actingAs($user)
            ->get(route('laporan'))
            ->assertStatus(200);
    }

    public function test_user_role_cannot_create_edit_delete_import_or_manage_users(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $targetUser = User::factory()->create(['role' => 'staff']);
        $aset = $this->createAset();
        $riwayat = RiwayatAset::create([
            'aset_id' => $aset->id,
            'user_id' => $user->id,
            'aksi' => 'Tambah',
            'keterangan' => 'Initial',
        ]);

        $this->actingAs($user)->get(route('aset.create'))->assertStatus(403);
        $this->actingAs($user)->post(route('aset.store'), [
            'nama_barang' => 'Router',
            'kode_barang' => 'RTR-01',
            'harga' => 1000000,
        ])->assertStatus(403);

        $this->actingAs($user)->get(route('aset.edit', $aset->id))->assertStatus(403);
        $this->actingAs($user)->put(route('aset.update', $aset->id), [
            'nama_barang' => 'Updated',
            'kode_barang' => 'TI-001',
            'harga' => 1000000,
        ])->assertStatus(403);

        $this->actingAs($user)->delete(route('aset.destroy', $aset->id), [
            'sk_nomor' => 'SK-01',
        ])->assertStatus(403);

        $this->actingAs($user)->get(route('aset.index', ['status' => 'trash']))->assertStatus(403);
        $this->actingAs($user)->post(route('aset.restore', $aset->id))->assertStatus(403);
        $this->actingAs($user)->delete(route('aset.force-delete', $aset->id))->assertStatus(403);
        $this->actingAs($user)->post(route('aset.import'))->assertStatus(403);
        $this->actingAs($user)->get(route('aset.template'))->assertStatus(403);
        $this->actingAs($user)->delete(route('riwayat.destroy', $riwayat->id))->assertStatus(403);
        $this->actingAs($user)->get(route('users.index'))->assertStatus(403);
        $this->actingAs($user)->patch(route('users.update-role', $targetUser->id), [
            'role' => 'admin',
        ])->assertStatus(403);
    }

    public function test_admin_can_update_user_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($admin)->patch(route('users.update-role', $member->id), [
            'role' => 'staff',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $member->id,
            'role' => 'staff',
        ]);
    }
}
