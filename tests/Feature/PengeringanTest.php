<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengeringanTest extends TestCase
{
    use RefreshDatabase;

    private function login(): User
    {
        $user = User::factory()->create(['user_name' => 'admin', 'user_password' => 'admin']);
        $this->actingAs($user);

        return $user;
    }

    public function test_halaman_dilindungi_login(): void
    {
        foreach (['dashboard', 'pelanggan', 'layanan', 'transaksi', 'users'] as $path) {
            $this->get('/'.$path)->assertRedirect('/login');
        }
    }

    public function test_login_berhasil_dan_gagal(): void
    {
        User::factory()->create(['user_name' => 'admin', 'user_password' => 'admin']);
        User::factory()->create(['user_name' => 'off', 'user_password' => 'admin', 'user_aktif' => 0]);

        $this->post('/login', ['user_name' => 'admin', 'password' => 'salah'])->assertSessionHasErrors();
        $this->post('/login', ['user_name' => 'off', 'password' => 'admin'])->assertSessionHasErrors();
        $this->post('/login', ['user_name' => 'admin', 'password' => 'admin'])->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_crud_pelanggan_dan_layanan(): void
    {
        $this->login();

        $this->post('/pelanggan', ['pel_nama' => 'Andi', 'pel_alamat' => 'Medan', 'pel_hp' => '0812'])
            ->assertRedirect('/pelanggan');
        $p = Pelanggan::firstOrFail();
        $this->get('/pelanggan')->assertOk()->assertSee('Andi');
        $this->get("/pelanggan/{$p->pel_id}/edit")->assertOk();
        $this->put("/pelanggan/{$p->pel_id}", ['pel_nama' => 'Andi S', 'pel_alamat' => 'Medan', 'pel_hp' => '0812']);
        $this->assertSame('Andi S', $p->fresh()->pel_nama);

        $this->post('/layanan', ['lay_jenis' => 'Pengeringan Dryer', 'lay_harga' => 20000])->assertRedirect('/layanan');
        $l = Layanan::firstOrFail();
        $this->get("/layanan/{$l->lay_id}/edit")->assertOk();

        $this->delete("/pelanggan/{$p->pel_id}")->assertRedirect('/pelanggan');
        $this->assertDatabaseCount('tb_pelanggan', 0);
    }

    public function test_crud_transaksi_total_otomatis_dan_proteksi_hapus(): void
    {
        $this->login();
        $p = Pelanggan::create(['pel_nama' => 'Andi', 'pel_alamat' => 'Medan', 'pel_hp' => '0812']);
        $l = Layanan::create(['lay_jenis' => 'Pengeringan Dryer', 'lay_harga' => 20000]);

        $this->get('/transaksi/create')->assertOk();
        $this->post('/transaksi', [
            'trans_id_pelanggan' => $p->pel_id, 'trans_id_layanan' => $l->lay_id,
            'trans_tgl_masuk' => '2026-12-01', 'trans_tgl_selesai' => '2026-12-03', 'trans_berat' => 50,
        ])->assertRedirect('/transaksi');

        $t = Transaksi::firstOrFail();
        $this->assertSame(1000000, $t->trans_total);
        $this->get('/transaksi')->assertOk()->assertSee('1.000.000');
        $this->get("/transaksi/{$t->trans_id}/edit")->assertOk()->assertSee('2026-12-01');

        $this->put("/transaksi/{$t->trans_id}", [
            'trans_id_pelanggan' => $p->pel_id, 'trans_id_layanan' => $l->lay_id,
            'trans_tgl_masuk' => '2026-12-01', 'trans_tgl_selesai' => '2026-12-03', 'trans_berat' => 10,
        ]);
        $this->assertSame(200000, $t->fresh()->trans_total);

        // tgl selesai tidak boleh sebelum tgl masuk
        $this->post('/transaksi', [
            'trans_id_pelanggan' => $p->pel_id, 'trans_id_layanan' => $l->lay_id,
            'trans_tgl_masuk' => '2026-12-05', 'trans_tgl_selesai' => '2026-12-01', 'trans_berat' => 1,
        ])->assertSessionHasErrors('trans_tgl_selesai');

        // pelanggan yang punya transaksi tidak bisa dihapus
        $this->delete("/pelanggan/{$p->pel_id}")->assertSessionHas('error');
        $this->assertDatabaseCount('tb_pelanggan', 1);

        $this->delete("/transaksi/{$t->trans_id}")->assertRedirect('/transaksi');
        $this->assertDatabaseCount('tb_transaksi', 0);
        $this->get('/dashboard')->assertOk();
    }

    public function test_crud_users(): void
    {
        $me = $this->login();

        $this->post('/users', ['user_name' => 'kasir', 'user_password' => 'rahasia', 'user_namalengkap' => 'Kasir', 'user_aktif' => 1])
            ->assertRedirect('/users');
        $u = User::where('user_name', 'kasir')->firstOrFail();
        $old = $u->user_password;

        $this->put("/users/{$u->user_id}", ['user_name' => 'kasir', 'user_password' => '', 'user_namalengkap' => 'Kasir 2', 'user_aktif' => 1]);
        $this->assertSame($old, $u->fresh()->user_password);
        $this->get('/users')->assertOk()->assertSee('Kasir 2');

        $this->delete("/users/{$me->user_id}")->assertSessionHas('error');
        $this->delete("/users/{$u->user_id}")->assertRedirect('/users');
    }
}
