<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AsetSoftDeleteTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $staff;

    protected function setUp(): void
    {
        parent::setUp();

        // Create testing users
        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->staff = User::factory()->create([
            'role' => 'staff',
        ]);
    }

    private function createAset(array $attributes = []): Aset
    {
        return Aset::create(array_merge([
            'nama_barang' => 'Laptop ASUS ROG',
            'kode_barang' => 'ROG-001',
            'harga' => 15000000,
            'jumlah' => 1,
        ], $attributes));
    }

    public function test_admin_can_soft_delete_aset(): void
    {
        $aset = $this->createAset();

        $response = $this->actingAs($this->admin)->delete(route('aset.destroy', $aset->id));

        $response->assertRedirect(route('aset.index'));
        $response->assertSessionHas('success', 'Aset berhasil dipindahkan ke kotak sampah.');

        // Assert soft deleted
        $this->assertSoftDeleted($aset);
    }

    public function test_staff_cannot_soft_delete_aset(): void
    {
        $aset = $this->createAset();

        $response = $this->actingAs($this->staff)->delete(route('aset.destroy', $aset->id));

        $response->assertStatus(403);
        $this->assertDatabaseHas('asets', ['id' => $aset->id, 'deleted_at' => null]);
    }

    public function test_soft_deleted_aset_is_hidden_from_default_index(): void
    {
        $aset = $this->createAset(['nama_barang' => 'Laptop Target']);
        $aset->delete();

        $response = $this->actingAs($this->admin)->get(route('aset.index'));
        $response->assertStatus(200);
        $response->assertDontSee('Laptop Target');
    }

    public function test_soft_deleted_aset_is_visible_in_trash_index_for_admin(): void
    {
        $aset = $this->createAset(['nama_barang' => 'Laptop Terhapus']);
        $aset->delete();

        $response = $this->actingAs($this->admin)->get(route('aset.index', ['status' => 'trash']));
        $response->assertStatus(200);
        $response->assertSee('Laptop Terhapus');
    }

    public function test_staff_cannot_view_trash_index(): void
    {
        $response = $this->actingAs($this->staff)->get(route('aset.index', ['status' => 'trash']));
        $response->assertStatus(403);
    }

    public function test_admin_can_restore_soft_deleted_aset(): void
    {
        $aset = $this->createAset(['nama_barang' => 'Laptop Pulih']);
        $aset->delete();

        $response = $this->actingAs($this->admin)->post(route('aset.restore', $aset->id));

        $response->assertRedirect(route('aset.index', ['status' => 'trash']));
        $response->assertSessionHas('success', 'Aset berhasil dipulihkan.');

        // Assert restored (deleted_at is null)
        $this->assertNotSoftDeleted($aset);
    }

    public function test_admin_can_force_delete_aset(): void
    {
        $aset = $this->createAset();
        $aset->delete();

        $response = $this->actingAs($this->admin)->delete(route('aset.force-delete', $aset->id));

        $response->assertRedirect(route('aset.index', ['status' => 'trash']));
        $response->assertSessionHas('success', 'Aset berhasil dihapus secara permanen.');

        // Assert record is completely gone
        $this->assertDatabaseMissing('asets', ['id' => $aset->id]);
    }
}
