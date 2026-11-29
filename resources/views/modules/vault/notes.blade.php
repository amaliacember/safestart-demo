{{--
    Screen 2 (task "note"): one ready-made note per saved message. Fixed
    choices, no free text, so nothing real can be typed in.
--}}
<h1 id="screen-title" tabindex="-1" class="text-[1.75rem] sm:text-[2rem]">{{ __('vault.notes_screen.title') }}</h1>

<p class="mt-4 max-w-prose text-ink-soft">{{ __('vault.notes_screen.lead') }}</p>

<form wire:submit="toPackage" class="mt-6" novalidate>
    @foreach ($items as $i => $item)
        @php($field = 'notes.'.$item['id'])
        @php($errorId = 'error-note-'.$item['id'])

        <fieldset class="border-t border-line py-5 first:border-t-0 first:pt-0" @error($field) aria-describedby="{{ $errorId }}" @enderror>
            <legend class="font-bold">{{ __('vault.notes_screen.label', ['n' => $i + 1]) }}</legend>

            <p class="mt-2 max-w-prose rounded-[var(--radius-sheet)] rounded-tl-none border-2 border-line bg-paper px-4 py-3">{{ $item['text'] }}</p>
            <p class="mt-1 text-[0.875rem] tabular-nums text-ink-soft">
                {{ __('vault.platforms.'.$item['platform']) }} · {{ $item['date'] }} · {{ $item['time'] }}
            </p>

            <div class="mt-3 grid gap-2 sm:grid-cols-2">
                @foreach ($noteOptions as $note => $label)
                    <label class="group relative">
                        <input
                            type="radio"
                            name="note-{{ $item['id'] }}"
                            value="{{ $note }}"
                            wire:model.live="{{ $field }}"
                            class="peer sr-only"
                            @error($field) aria-invalid="true" @enderror
                        >
                        <span class="flex h-full min-h-12 cursor-pointer items-center rounded-[var(--radius-control)] border-2 border-edge bg-sheet px-4 py-2 font-bold leading-snug text-ink
                                     peer-checked:border-pine peer-checked:bg-pine-wash peer-checked:text-pine
                                     peer-focus-visible:outline-3 peer-focus-visible:outline-offset-3 peer-focus-visible:outline-pine
                                     group-hover:border-pine">
                            {{-- A tick, so the choice does not rely on colour alone. --}}
                            <svg class="mr-2 hidden size-4 shrink-0 group-has-checked:block" viewBox="0 0 16 16" aria-hidden="true" focusable="false">
                                <path fill="currentColor" d="M6.2 11.6 2.6 8l1.3-1.3 2.3 2.3 5.9-5.9 1.3 1.3-7.2 7.2Z"/>
                            </svg>
                            {{ $label }}
                        </span>
                    </label>
                @endforeach
            </div>

            @error($field)
                <p id="{{ $errorId }}" class="field-error">{{ $message }}</p>
            @enderror
        </fieldset>
    @endforeach

    <x-actions>
        <button type="submit" class="btn-primary">{{ __('vault.notes_screen.next') }}</button>
    </x-actions>
</form>
