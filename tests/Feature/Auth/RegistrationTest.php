<?php

namespace Tests\Feature\Auth;

use App\Filament\Auth\Register;
use App\Models\Property;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_redirects_to_the_panel_registration(): void
    {
        $this->get('/register')->assertRedirect('/admin/register');
    }

    public function test_panel_registration_screen_can_be_rendered(): void
    {
        $this->get('/admin/register')->assertOk();
    }

    public function test_new_users_register_as_owner_with_their_own_property(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(Register::class)
            ->fillForm([
                'nama_kost' => 'Kost Melati',
                'name' => 'Pemilik Baru',
                'email' => 'pemilik@example.com',
                'password' => 'password',
                'passwordConfirmation' => 'password',
            ])
            ->call('register')
            ->assertHasNoFormErrors();

        $user = User::where('email', 'pemilik@example.com')->first();

        $this->assertNotNull($user);
        $this->assertSame('owner', $user->role);
        $this->assertTrue(
            Property::query()
                ->where('nama', 'Kost Melati')
                ->whereHas('users', fn ($query) => $query->whereKey($user->getKey()))
                ->exists()
        );
    }
}
