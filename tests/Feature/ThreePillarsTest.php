<?php

namespace Tests\Feature;

use App\Filament\Pages\SimulasiTwin;
use App\Models\AuditLog;
use App\Models\Contract;
use App\Models\Expense;
use App\Models\FactOccupancy;
use App\Models\FactRevenue;
use App\Models\Payment;
use App\Models\Penghuni;
use App\Models\Property;
use App\Models\Room;
use App\Models\TwinScenario;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\DigitalTwin;
use App\Services\PaymentProofService;
use Filament\Facades\Filament;
use Illuminate\Auth\Events\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ThreePillarsTest extends TestCase
{
    use RefreshDatabase;

    public function test_contract_changes_are_written_to_a_verifiable_hash_chain(): void
    {
        [, , $contract] = $this->makeTenant('Kost Melati');

        $contract->update(['harga_sewa' => 1750000]);

        $this->assertDatabaseHas('audit_logs', [
            'module' => 'contract',
            'action' => 'updated',
            'subject_id' => $contract->id,
        ]);

        $chain = AuditLogger::verifyChain();

        $this->assertGreaterThanOrEqual(2, $chain['checked']);
        $this->assertSame([], $chain['broken']);
    }

    public function test_tampering_with_an_audit_row_breaks_the_chain(): void
    {
        $this->makeTenant('Kost Melati');

        AuditLog::query()->first()->forceFill(['description' => 'diubah diam-diam'])->save();

        $chain = AuditLogger::verifyChain();

        $this->assertNotSame([], $chain['broken']);
    }

    public function test_login_event_is_recorded(): void
    {
        $user = User::factory()->create(['role' => 'owner']);

        event(new Login('web', $user, false));

        $this->assertDatabaseHas('audit_logs', [
            'module' => 'auth',
            'action' => 'login',
            'actor_id' => $user->id,
        ]);
    }

    public function test_analytics_command_builds_the_monthly_mart(): void
    {
        [$property, , $contract] = $this->makeTenant('Kost Melati');
        $period = now()->format('Y-m');

        Payment::create([
            'contract_id' => $contract->id,
            'nomor_invoice' => 'INV-001',
            'periode' => $period,
            'nominal' => 1500000,
            'denda' => 0,
            'status' => 'lunas',
        ]);

        Expense::create([
            'property_id' => $property->id,
            'kategori' => 'listrik',
            'nominal' => 200000,
            'tanggal' => now()->toDateString(),
        ]);

        $this->artisan('analytics:build', ['period' => $period])->assertSuccessful();

        $revenue = FactRevenue::where('property_id', $property->id)->where('period', $period)->firstOrFail();
        $occupancy = FactOccupancy::where('property_id', $property->id)->where('period', $period)->firstOrFail();

        $this->assertSame(1500000.0, (float) $revenue->revenue);
        $this->assertSame(200000.0, (float) $revenue->expenses);
        $this->assertSame(1300000.0, (float) $revenue->profit);
        $this->assertSame(100.0, (float) $occupancy->occupancy_rate);
    }

    public function test_digital_twin_simulation_returns_twelve_months(): void
    {
        [$property] = $this->makeTenant('Kost Melati');

        $result = app(DigitalTwin::class)->simulate($property, [
            'rent_change_percent' => 10,
            'add_rooms' => 2,
            'occupancy_target' => 100,
        ]);

        $this->assertCount(12, $result['projection']);
        $this->assertSame(3, $result['summary']['rooms_after']);
        $this->assertSame(3, $result['summary']['occupied_after']);
        $this->assertGreaterThan(0, $result['summary']['profit_total']);
    }

    public function test_owner_can_run_and_save_a_twin_scenario(): void
    {
        [$property, $owner] = $this->makeTenant('Kost Melati');

        $this->actingAs($owner);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(SimulasiTwin::class)
            ->set('data.property_id', $property->id)
            ->set('data.name', 'Naikkan sewa 10%')
            ->set('data.rent_change_percent', 10)
            ->set('data.add_rooms', 1)
            ->set('data.occupancy_target', 100)
            ->call('simulate')
            ->assertHasNoFormErrors();

        $this->assertNotNull(TwinScenario::first());
        $this->assertSame('Naikkan sewa 10%', TwinScenario::first()->name);
    }

    public function test_payment_proof_can_be_verified_publicly_and_detects_tampering(): void
    {
        Storage::fake('public');

        [, , $contract] = $this->makeTenant('Kost Melati');

        $payment = Payment::create([
            'contract_id' => $contract->id,
            'nomor_invoice' => 'INV-001',
            'periode' => now()->format('Y-m'),
            'nominal' => 1500000,
            'status' => 'menunggu_verifikasi',
        ]);

        Storage::disk('public')->put('bukti-bayar/bukti.jpg', 'isi-asli');
        $proof = app(PaymentProofService::class)->record($payment, 'bukti-bayar/bukti.jpg');

        $this->get(route('verifikasi.bukti', ['proof' => $proof->public_id]))
            ->assertOk()
            ->assertSee('Terverifikasi');

        Storage::disk('public')->put('bukti-bayar/bukti.jpg', 'isi-diubah');

        $this->get(route('verifikasi.bukti', ['proof' => $proof->public_id]))
            ->assertOk()
            ->assertSee('Tidak cocok');
    }

    public function test_audit_and_analytics_pages_are_scoped_by_role(): void
    {
        [$property, $owner] = $this->makeTenant('Kost Melati');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($owner)->get('/admin/audit-logs')->assertOk();
        $this->actingAs($owner)->get('/admin/analitik')->assertOk();
        $this->actingAs($owner)->get('/admin/simulasi-twin')->assertOk();
        $this->actingAs($owner)->get('/admin/payments')->assertOk();

        $this->actingAs($admin)->get('/admin/audit-logs')->assertOk();
        $this->actingAs($admin)->get('/admin/analitik')->assertForbidden();
        $this->actingAs($admin)->get('/admin/simulasi-twin')->assertForbidden();
    }

    /**
     * @return array{Property, User, Contract}
     */
    private function makeTenant(string $propertyName): array
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $property = Property::create([
            'nama' => $propertyName,
            'alamat' => 'Jl. Mawar No. 1',
            'kota' => 'Surabaya',
            'status' => 'aktif',
        ]);
        $owner->properties()->attach($property);

        $room = Room::create([
            'property_id' => $property->id,
            'nomor_kamar' => 'A1',
            'harga' => 1500000,
            'status' => 'kosong',
        ]);

        $penghuni = Penghuni::create([
            'nama' => 'Penyewa Satu',
            'no_hp' => '081200000001',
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

        return [$property, $owner, $contract];
    }
}
