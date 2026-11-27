<?php

namespace Tests\Feature;

use App\Filament\Resources\Rooms\RoomResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\Property;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPropertyScopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_only_sees_rooms_from_owned_properties(): void
    {
        [$ownProperty, $otherProperty] = $this->twoProperties();

        $owner = User::factory()->create(['role' => 'owner']);
        $owner->properties()->attach($ownProperty);

        $ownRoom = $this->makeRoom($ownProperty, 'A1');
        $this->makeRoom($otherProperty, 'B1');

        $this->actingAs($owner);

        $this->assertSame([$ownRoom->id], RoomResource::getEloquentQuery()->pluck('id')->all());
    }

    public function test_owner_without_property_sees_nothing(): void
    {
        [$firstProperty] = $this->twoProperties();

        $owner = User::factory()->create(['role' => 'owner']);

        $this->makeRoom($firstProperty, 'A1');

        $this->actingAs($owner);

        $this->assertCount(0, RoomResource::getEloquentQuery()->get());
    }

    public function test_admin_cannot_open_kost_operations(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $routes = [
            '/admin/rooms',
            '/admin/penghunis',
            '/admin/contracts',
            '/admin/payments',
            '/admin/expenses',
            '/admin/facilities',
            '/admin/complaints',
            '/admin/repairs',
            '/admin/properties',
            '/admin/laporan-keuangan',
        ];

        foreach ($routes as $route) {
            $this->actingAs($admin)->get($route)->assertForbidden();
        }
    }

    public function test_only_admin_can_manage_owner_accounts(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($owner)->get('/admin/users')->assertForbidden();
    }

    public function test_owner_list_only_contains_owner_accounts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($admin);

        $visibleUserIds = UserResource::getEloquentQuery()->pluck('id')->all();

        $this->assertContains($owner->id, $visibleUserIds);
        $this->assertNotContains($admin->id, $visibleUserIds);
    }

    /**
     * @return array{Property, Property}
     */
    private function twoProperties(): array
    {
        return [
            Property::create(['nama' => 'Kost Satu', 'status' => 'aktif']),
            Property::create(['nama' => 'Kost Dua', 'status' => 'aktif']),
        ];
    }

    private function makeRoom(Property $property, string $number): Room
    {
        return Room::create([
            'property_id' => $property->id,
            'nomor_kamar' => $number,
            'harga' => 1500000,
            'status' => 'kosong',
        ]);
    }
}
