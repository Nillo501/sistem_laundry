<?php

namespace Tests\Feature;

use App\Models\Pakets;
use App\Models\Pelanggans;
use App\Models\Transaksis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaundrySystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_based_dashboard_and_paket_access(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kasir = User::factory()->create(['role' => 'kasir']);

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/kasir/dashboard')->assertForbidden();
        $this->actingAs($admin)->get('/pakets')->assertOk();

        $this->actingAs($kasir)->get('/kasir/dashboard')->assertOk();
        $this->actingAs($kasir)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($kasir)->get('/pakets')->assertForbidden();
    }

    public function test_admin_and_kasir_can_both_access_pelanggans_and_transaksis(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $kasir = User::factory()->create(['role' => 'kasir']);

        $this->actingAs($admin)->get('/pelanggans')->assertOk();
        $this->actingAs($admin)->get('/transaksis')->assertOk();

        $this->actingAs($kasir)->get('/pelanggans')->assertOk();
        $this->actingAs($kasir)->get('/transaksis')->assertOk();
    }

    public function test_admin_can_crud_pakets_and_cannot_delete_used_paket(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post('/pakets', [
            'nama_paket' => 'Cuci Kering',
            'harga' => 8000,
            'satuan' => 'Kg',
            'estimasi' => '2 hari',
            'deskripsi' => 'Cuci dan lipat rapi',
        ])->assertRedirect(route('pakets.index'));

        $paket = Pakets::firstOrFail();
        $this->assertSame('Cuci Kering', $paket->nama_paket);

        $this->actingAs($admin)->get(route('pakets.show', $paket))->assertOk();
        $this->actingAs($admin)->get(route('pakets.edit', $paket))->assertOk();

        $this->actingAs($admin)->put(route('pakets.update', $paket), [
            'nama_paket' => 'Cuci Setrika',
            'harga' => 10000,
            'satuan' => 'Kg',
            'estimasi' => '2 hari',
            'deskripsi' => 'Updated',
        ])->assertRedirect(route('pakets.index'));

        $pelanggan = Pelanggans::create([
            'nama' => 'Budi',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 1',
        ]);

        Transaksis::create([
            'pelanggan_id' => $pelanggan->id,
            'paket_id' => $paket->id,
            'tanggal_masuk' => '2026-11-27',
            'berat' => 3,
            'harga' => 10000,
            'total_harga' => 30000,
            'status_bayar' => 'belum lunas',
            'status_laundry' => 'proses',
        ]);

        // Must block deleting a paket referenced by a transaksi
        $this->actingAs($admin)
            ->delete(route('pakets.destroy', $paket))
            ->assertRedirect(route('pakets.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('pakets', ['id' => $paket->id]);
    }

    public function test_kasir_can_crud_pelanggans_and_transaksis(): void
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $paket = Pakets::create([
            'nama_paket' => 'Reguler',
            'harga' => 7000,
            'satuan' => 'Kg',
            'estimasi' => '3 hari',
        ]);

        $this->actingAs($kasir)->post('/pelanggans', [
            'nama' => 'Siti',
            'no_hp' => '081298765432',
            'alamat' => 'Jl. Mawar No. 5',
        ])->assertRedirect(route('pelanggans.index'));

        $pelanggan = Pelanggans::firstOrFail();

        $this->actingAs($kasir)->post('/transaksis', [
            'pelanggan_id' => $pelanggan->id,
            'paket_id' => $paket->id,
            'tanggal_masuk' => '2026-11-27',
            'tanggal_selesai' => '2026-11-30',
            'berat' => 4,
            'status_bayar' => 'lunas',
            'status_laundry' => 'proses',
        ])->assertRedirect(route('transaksis.index'));

        $transaksi = Transaksis::firstOrFail();
        $this->assertSame(28000, $transaksi->total_harga);

        $this->actingAs($kasir)->get(route('pelanggans.show', $pelanggan))->assertOk();
        $this->actingAs($kasir)->get(route('transaksis.show', $transaksi))->assertOk();
        $this->actingAs($kasir)->get(route('transaksis.edit', $transaksi))->assertOk();

        $this->actingAs($kasir)->put(route('transaksis.update', $transaksi), [
            'pelanggan_id' => $pelanggan->id,
            'paket_id' => $paket->id,
            'tanggal_masuk' => '2026-11-27',
            'tanggal_selesai' => '2026-11-29',
            'berat' => 5,
            'status_bayar' => 'lunas',
            'status_laundry' => 'selesai',
        ])->assertRedirect(route('transaksis.index'));

        $this->assertSame(35000, $transaksi->fresh()->total_harga);
        $this->assertSame('selesai', $transaksi->fresh()->status_laundry);
    }

    public function test_database_seeder_seeds_users_and_pakets(): void
    {
        $this->seed();

        $this->assertDatabaseHas('users', ['email' => 'admin@laundry.com', 'role' => 'admin']);
        $this->assertDatabaseHas('users', ['email' => 'kasir@laundry.com', 'role' => 'kasir']);
        $this->assertDatabaseHas('pakets', ['nama_paket' => 'Reguler']);
    }

    public function test_all_ui_pages_render_cleanly(): void
    {
        $this->seed();

        $admin = User::where('role', 'admin')->firstOrFail();
        $kasir = User::where('role', 'kasir')->firstOrFail();
        $pelanggan = Pelanggans::create([
            'nama' => 'Ani',
            'no_hp' => '081200001111',
            'alamat' => 'Jl. Melati No. 2',
        ]);

        $this->get('/')->assertOk()->assertSee('Layanan Laundry')->assertSee('Reguler');
        $this->actingAs($admin)->get(route('pakets.create'))->assertOk()->assertSee('Simpan Data');
        $this->actingAs($kasir)->get(route('pelanggans.create'))->assertOk()->assertSee('Simpan Data');
        $this->actingAs($kasir)->get(route('pelanggans.edit', $pelanggan))->assertOk()->assertSee('Update Data');
        $this->actingAs($kasir)->get(route('transaksis.create'))->assertOk()->assertSee('Simpan Data');
    }
}
