<?php

namespace App\Filament\Auth;

use App\Models\Property;
use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use SensitiveParameter;

class Register extends BaseRegister
{
    protected ?string $namaKost = null;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getNamaKostFormComponent(),
                $this->getNameFormComponent(),
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
            ]);
    }

    protected function getNamaKostFormComponent(): TextInput
    {
        return TextInput::make('nama_kost')
            ->label('Nama kost')
            ->placeholder('Contoh: Kost Melati')
            ->helperText('Bisa diubah nanti, dan Anda bisa menambah properti lain.')
            ->required()
            ->maxLength(255)
            ->autofocus();
    }

    protected function getNameFormComponent(): Component
    {
        return parent::getNameFormComponent()
            ->label('Nama pemilik')
            ->autofocus(false);
    }

    public function getHeading(): string | Htmlable | null
    {
        return 'Buat akun pemilik';
    }

    public function getSubheading(): string | Htmlable | null
    {
        if (! filament()->hasLogin()) {
            return null;
        }

        return new HtmlString('Sudah punya akun? '.$this->loginAction->toHtml());
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeRegister(#[SensitiveParameter] array $data): array
    {
        $this->namaKost = $data['nama_kost'] ?? null;

        unset($data['nama_kost']);

        $data['role'] = 'owner';

        return $data;
    }

    protected function handleRegistration(#[SensitiveParameter] array $data): Model
    {
        $user = parent::handleRegistration($data);

        $property = Property::create([
            'nama' => $this->namaKost ?: 'Kost '.$user->name,
            'status' => 'aktif',
        ]);

        $user->properties()->attach($property->getKey());

        return $user;
    }
}
