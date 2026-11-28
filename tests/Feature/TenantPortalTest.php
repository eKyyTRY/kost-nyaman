<?php

namespace Tests\Feature;

use App\Filament\Resources\Penghunis\Pages\ListPenghunis;
use App\Filament\Resources\Properties\Pages\ListProperties;
use App\Models\Contract;
use App\Models\Payment;
use App\Models\Penghuni;
use App\Models\Property;
use App\Models\Room;
use App\Models\User;
use App\Services\TenantAccount;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class TenantPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_branded_with_the_property_and_owner(): void
    {
        [$property, $owner] = $this->propertyWithOwner('Kost Melati');

        $this->get(route('penyewa.login', ['property' => $property->slug]))
            ->assertOk()
            ->assertSee('Kost Melati')
            ->assertSee($owner->name);
    }

    public function test_owner_can_create_an_account_with_direct_credentials(): void
    {
        [$property, , $penghuni] = $this->tenantOf('Kost Melati');

        $result = TenantAccount::activate($penghuni, '0812-3456-7890', 'rahasia123');

        $this->assertSame('6281234567890', $result['user']->fresh()->phone);
        $this->assertTrue($result['user']->fresh()->is_active);
        $this->assertNotNull($result['login_url']);
        $this->assertStringContainsString($property->slug, $result['login_url']);

        $this->post(route('penyewa.login.attempt', ['property' => $property->slug]), [
            'identifier' => '0812-3456-7890',
            'password' => 'rahasia123',
        ])->assertRedirect(route('penyewa.dashboard'));

        $this->assertAuthenticatedAs($result['user']->fresh());
    }

    public function test_a_phone_number_cannot_be_used_by_two_tenant_accounts(): void
    {
        [, , $first] = $this->tenantOf('Kost Melati');
        [, , $second] = $this->tenantOf('Kost Melati');

        TenantAccount::activate($first, '081200000099', 'rahasia123');

        $this->expectException(\RuntimeException::class);

        TenantAccount::activate($second, '081200000099', 'rahasia123');
    }

    public function test_tenant_login_only_works_on_the_property_they_occupy(): void
    {
        [$property, , $penghuni] = $this->tenantOf('Kost Melati');
        [$otherProperty] = $this->tenantOf('Kost Mawar');

        $account = TenantAccount::activate($penghuni, $penghuni->no_hp, 'rahasia123');

        $this->post(route('penyewa.login.attempt', ['property' => $otherProperty->slug]), [
            'identifier' => $penghuni->no_hp,
            'password' => 'rahasia123',
        ])->assertSessionHasErrors('identifier');

        $this->assertGuest();

        $this->post(route('penyewa.login.attempt', ['property' => $property->slug]), [
            'identifier' => $penghuni->no_hp,
            'password' => 'rahasia123',
        ])->assertRedirect(route('penyewa.dashboard'));

        $this->assertAuthenticatedAs($account['user']->fresh());
    }

    public function test_tenant_only_sees_their_own_payments(): void
    {
        [$property, , $penghuni, $contract] = $this->tenantOf('Kost Melati');
        [, , $otherPenghuni, $otherContract] = $this->tenantOf('Kost Melati');

        $ownPayment = $this->makePayment($contract, '2026-11', 'INV-OWN');
        $otherPayment = $this->makePayment($otherContract, '2026-11', 'INV-OTHER');

        $user = $this->activatedUser($penghuni);

        $this->actingAs($user)
            ->get(route('penyewa.tagihan'))
            ->assertOk()
            ->assertSee($ownPayment->nomor_invoice)
            ->assertDontSee($otherPayment->nomor_invoice);
    }

    public function test_tenant_cannot_upload_proof_for_another_tenants_payment(): void
    {
        Storage::fake('public');

        [, , $penghuni] = $this->tenantOf('Kost Melati');
        [, , , $otherContract] = $this->tenantOf('Kost Melati');

        $otherPayment = $this->makePayment($otherContract, '2026-11', 'INV-OTHER');
        $user = $this->activatedUser($penghuni);

        $this->actingAs($user)
            ->post(route('penyewa.tagihan.bukti', ['payment' => $otherPayment->id]), [
                'bukti' => UploadedFile::fake()->image('bukti.jpg'),
                'metode_bayar' => 'transfer',
                'tanggal_pembayaran' => now()->toDateString(),
            ])
            ->assertNotFound();
    }

    public function test_uploading_payment_proof_moves_the_bill_to_waiting_verification(): void
    {
        Storage::fake('public');

        [, , $penghuni, $contract] = $this->tenantOf('Kost Melati');
        $payment = $this->makePayment($contract, '2026-11', 'INV-001');
        $user = $this->activatedUser($penghuni);

        $this->actingAs($user)
            ->post(route('penyewa.tagihan.bukti', ['payment' => $payment->id]), [
                'bukti' => UploadedFile::fake()->image('bukti.jpg'),
                'metode_bayar' => 'transfer',
                'tanggal_pembayaran' => now()->toDateString(),
            ])
            ->assertRedirect();

        $payment->refresh();

        $this->assertSame('menunggu_verifikasi', $payment->status);
        $this->assertNotNull($payment->bukti_bayar);
        Storage::disk('public')->assertExists($payment->bukti_bayar);
    }

    public function test_tenant_can_submit_a_complaint(): void
    {
        [, , $penghuni] = $this->tenantOf('Kost Melati');
        $user = $this->activatedUser($penghuni);

        $this->actingAs($user)
            ->post(route('penyewa.keluhan.store'), [
                'judul' => 'AC tidak dingin',
                'kategori' => 'perbaikan',
                'deskripsi' => 'AC kamar hanya mengeluarkan angin.',
                'prioritas' => 'sedang',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('complaints', [
            'penghuni_id' => $penghuni->id,
            'judul' => 'AC tidak dingin',
            'status' => 'baru',
        ]);
    }

    public function test_tenant_cannot_open_the_owner_panel(): void
    {
        [, , $penghuni] = $this->tenantOf('Kost Melati');
        $user = $this->activatedUser($penghuni);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_owner_cannot_open_the_tenant_portal(): void
    {
        [$property, $owner] = $this->propertyWithOwner('Kost Melati');

        $this->actingAs($owner)->get(route('penyewa.dashboard'))->assertForbidden();
    }

    public function test_owner_can_open_the_penghuni_pages_with_the_account_action(): void
    {
        [$property, $owner, $penghuni] = $this->tenantOf('Kost Melati');

        $this->actingAs($owner)
            ->get('/admin/penghunis')
            ->assertOk()
            ->assertSee('Akun Portal');

        $this->actingAs($owner)
            ->get('/admin/penghunis/'.$penghuni->id.'/edit')
            ->assertOk()
            ->assertSee('Buat Akun Penyewa');
    }

    public function test_owner_can_create_an_account_from_the_table_action(): void
    {
        [, $owner, $penghuni] = $this->tenantOf('Kost Melati');

        $this->actingAs($owner);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(ListPenghunis::class)
            ->callTableAction('aktifkanAkunPenyewa', $penghuni, data: [
                'phone' => '081200000077',
                'password' => 'rahasia123',
            ])
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('users', [
            'phone' => '6281200000077',
            'role' => 'penyewa',
        ]);

        $this->assertSame($penghuni->id, User::where('phone', '6281200000077')->first()?->penghuni?->id);
    }

    public function test_owner_can_open_the_tenant_login_link_action(): void
    {
        [$property, $owner, $penghuni] = $this->tenantOf('Kost Melati');

        $this->assertSame(
            route('penyewa.login', ['property' => $property->slug]),
            TenantAccount::loginUrl($penghuni),
        );

        $this->actingAs($owner);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(ListPenghunis::class)
            ->assertTableActionVisible('linkLoginPenyewa', $penghuni);

        Livewire::test(ListProperties::class)
            ->assertTableActionVisible('linkLoginPenyewa', $property);

        $this->actingAs($owner)
            ->get('/admin/properties/'.$property->id.'/edit')
            ->assertOk()
            ->assertSee('Link Login');
    }

    public function test_all_portal_pages_render_for_a_tenant(): void
    {
        [, , $penghuni, $contract] = $this->tenantOf('Kost Melati');
        $this->makePayment($contract, '2026-11', 'INV-001');
        $user = $this->activatedUser($penghuni);

        foreach ([
            route('penyewa.dashboard'),
            route('penyewa.tagihan'),
            route('penyewa.keluhan'),
            route('penyewa.kontrak'),
        ] as $url) {
            $this->actingAs($user)->get($url)->assertOk();
        }
    }

    public function test_deactivated_tenant_cannot_login(): void
    {
        [$property, , $penghuni] = $this->tenantOf('Kost Melati');
        $user = $this->activatedUser($penghuni);

        $user->forceFill(['is_active' => false])->save();

        $this->post(route('penyewa.login.attempt', ['property' => $property->slug]), [
            'identifier' => $penghuni->no_hp,
            'password' => 'rahasia123',
        ])->assertSessionHasErrors('identifier');

        $this->assertGuest();
    }

    /**
     * @return array{Property, User}
     */
    private function propertyWithOwner(string $name): array
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $property = Property::create([
            'nama' => $name,
            'alamat' => 'Jl. Mawar No. 1',
            'kota' => 'Surabaya',
            'no_hp' => '081200000001',
            'status' => 'aktif',
        ]);

        $owner->properties()->attach($property);

        return [$property, $owner];
    }

    /**
     * @return array{Property, User, Penghuni, Contract}
     */
    private function tenantOf(string $propertyName): array
    {
        [$property, $owner] = $this->propertyWithOwner($propertyName);

        $room = Room::create([
            'property_id' => $property->id,
            'nomor_kamar' => 'A'.fake()->unique()->numberBetween(1, 999),
            'harga' => 1500000,
            'status' => 'kosong',
        ]);

        $penghuni = Penghuni::create([
            'nama' => 'Penyewa '.fake()->unique()->numberBetween(1, 999),
            'no_hp' => '0812'.fake()->unique()->numerify('######'),
            'status' => 'aktif',
        ]);

        $contract = Contract::create([
            'property_id' => $property->id,
            'room_id' => $room->id,
            'penghuni_id' => $penghuni->id,
            'tanggal_mulai' => now()->subMonth()->toDateString(),
            'tanggal_selesai' => now()->addMonths(6)->toDateString(),
            'harga_sewa' => 1500000,
            'deposit' => 500000,
            'status' => 'aktif',
        ]);

        return [$property, $owner, $penghuni, $contract];
    }

    private function activatedUser(Penghuni $penghuni): User
    {
        $result = TenantAccount::activate($penghuni, $penghuni->no_hp, 'rahasia123');

        return $result['user']->fresh();
    }

    private function makePayment(Contract $contract, string $periode, string $invoice): Payment
    {
        return Payment::create([
            'contract_id' => $contract->id,
            'nomor_invoice' => $invoice,
            'periode' => $periode,
            'jatuh_tempo' => now()->addWeek()->toDateString(),
            'nominal' => 1500000,
            'status' => 'belum_lunas',
        ]);
    }
}
