<div class="kost-chat">
    @if (! $open)
        <button type="button" class="kost-chat__launcher" wire:click="toggle" aria-label="Buka Asisten Kost">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a8 8 0 0 1-8 8H8l-5 3 1.5-4.5A8 8 0 1 1 21 12Z"/>
                <path stroke-linecap="round" d="M8.5 11h.01M12 11h.01M15.5 11h.01"/>
            </svg>
            <span class="kost-chat__dot"></span>
        </button>
    @else
        <section class="kost-chat__panel" aria-label="Asisten Kost">
            <header class="kost-chat__head">
                <span class="kost-chat__avatar">AI</span>
                <div class="kost-chat__identity">
                    <p class="kost-chat__title">Asisten Kost</p>
                    <p class="kost-chat__status"><span></span> Online &middot; Asisten AI</p>
                </div>
                <button type="button" class="kost-chat__close" wire:click="toggle" aria-label="Tutup chat">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/>
                    </svg>
                </button>
            </header>

            <div class="kost-chat__body">
                @foreach (array_reverse($messages) as $message)
                    <div @class([
                        'kost-chat__msg',
                        'kost-chat__msg--user' => $message['role'] === 'user',
                        'kost-chat__msg--assistant' => $message['role'] !== 'user',
                    ]) wire:key="msg-{{ $loop->index }}">
                        {{ $message['content'] }}
                    </div>
                @endforeach

                <div class="kost-chat__typing" wire:loading wire:target="send">
                    Asisten sedang mengetik&hellip;
                </div>
            </div>

            @error('input')
                <p class="kost-chat__error">{{ $message }}</p>
            @enderror

            <form class="kost-chat__form" wire:submit="send">
                <input
                    type="text"
                    wire:model="input"
                    placeholder="Tanya soal kost Anda&hellip;"
                    maxlength="500"
                    autocomplete="off"
                    aria-label="Pesan"
                >
                <button type="submit" wire:loading.attr="disabled" aria-label="Kirim pesan">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 12 20 4l-6 16-3-6-7-2Z"/>
                    </svg>
                </button>
            </form>
        </section>
    @endif
</div>
