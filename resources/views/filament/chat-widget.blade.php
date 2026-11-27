@if (filament()->auth()->check())
    @livewire(\App\Livewire\KostChat::class)
@endif
