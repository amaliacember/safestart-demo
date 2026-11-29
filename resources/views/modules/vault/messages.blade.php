{{--
    Screen 1 (task "save"): three made-up messages, each with a "save to
    vault" tick box. The messages are plain chat bubbles, not copies of a
    real app. Data: config/safestart/vault.php, text: lang/<locale>/vault.php.
--}}
<h1 id="screen-title" tabindex="-1" class="text-[1.75rem] sm:text-[2rem]">{{ __('vault.messages_screen.title') }}</h1>

<p class="case-note mt-4 max-w-prose">{{ __('vault.messages_screen.situation') }}</p>

<form wire:submit="toNotes" class="mt-6" novalidate>
    <fieldset @error('saved') aria-describedby="saved-error" @enderror>
        <legend class="field-label">{{ __('vault.messages_screen.label') }}</legend>

        <ol class="mt-3 grid gap-4">
            @foreach ($messages as $i => $msg)
                <li class="border-t border-line pt-4 first:border-t-0 first:pt-0">
                    <p class="text-[0.9375rem] text-ink-soft">
                        <span class="font-bold text-ink">{{ __('vault.platforms.'.$msg['platform']) }}</span>
                        · {{ $msg['sender'] }}
                    </p>

                    <p id="message-{{ $msg['id'] }}" class="mt-2 max-w-prose rounded-[var(--radius-sheet)] rounded-tl-none border-2 border-line bg-paper px-4 py-3">
                        {{ $msg['text'] }}
                    </p>

                    <p class="mt-1 text-[0.875rem] tabular-nums text-ink-soft">{{ $msg['date'] }} · {{ $msg['time'] }}</p>

                    <label class="mt-2 inline-flex min-h-12 cursor-pointer items-center gap-3 font-bold text-pine">
                        <input
                            type="checkbox"
                            value="{{ $msg['id'] }}"
                            wire:model.live="saved"
                            class="size-5 shrink-0 accent-pine"
                            aria-describedby="message-{{ $msg['id'] }}"
                            @error('saved') aria-invalid="true" @enderror
                        >
                        <span>
                            {{ __('vault.messages_screen.save') }}
                            <span class="sr-only">({{ __('vault.item', ['n' => $i + 1]) }})</span>
                        </span>
                    </label>
                </li>
            @endforeach
        </ol>

        @error('saved')
            <p id="saved-error" class="field-error">{{ $message }}</p>
        @enderror
    </fieldset>

    {{-- No back button on the first screen of the module. --}}
    <x-actions :back="false">
        <button type="submit" class="btn-primary">{{ __('vault.messages_screen.next') }}</button>
    </x-actions>
</form>
