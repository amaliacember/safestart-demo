{{--
    One item with two fixed answers (Moves / Stays behind, Advise / Don't
    advise). Same look as the shared <x-tri-choice>, which only fits a field
    called "answers"; this one takes any array property.

    field:   the property, e.g. "moves"; the value lands in $moves[item]
    item:    the item key
    number:  shown in front of the item
    label:   the item text
    options: ['moves' => 'Moves', 'stays' => 'Stays behind']
--}}
@php
    $model = "{$field}.{$item}";
    $errorId = "error-{$field}-{$item}";
@endphp

<fieldset
    class="border-t border-line py-5 first:border-t-0"
    @error($model) aria-describedby="{{ $errorId }}" @enderror
>
    <legend class="float-left flex w-full gap-3 font-bold leading-snug">
        <span class="w-5 shrink-0 font-serif text-ink-soft tabular-nums">{{ $number }}</span>
        <span>{{ $label }}</span>
    </legend>

    <div class="clear-both grid grid-cols-2 gap-2 pt-3 sm:max-w-md sm:pl-8">
        @foreach ($options as $answer => $answerLabel)
            <label class="group relative">
                <input
                    type="radio"
                    name="{{ $field }}-{{ $item }}"
                    value="{{ $answer }}"
                    wire:model.live="{{ $model }}"
                    class="peer sr-only"
                    @error($model) aria-invalid="true" @enderror
                >
                <span class="flex min-h-12 cursor-pointer items-center justify-center rounded-[var(--radius-control)] border-2 border-edge bg-sheet px-2 text-center font-bold leading-tight text-ink
                             peer-checked:border-pine peer-checked:bg-pine-wash peer-checked:text-pine
                             peer-focus-visible:outline-3 peer-focus-visible:outline-offset-3 peer-focus-visible:outline-pine
                             group-hover:border-pine">
                    {{-- A tick, so the choice does not rely on colour alone. --}}
                    <svg class="mr-1.5 hidden size-4 shrink-0 group-has-checked:block" viewBox="0 0 16 16" aria-hidden="true" focusable="false">
                        <path fill="currentColor" d="M6.2 11.6 2.6 8l1.3-1.3 2.3 2.3 5.9-5.9 1.3 1.3-7.2 7.2Z"/>
                    </svg>
                    {{ $answerLabel }}
                </span>
            </label>
        @endforeach
    </div>

    @error($model)
        <p id="{{ $errorId }}" class="field-error sm:pl-8">{{ $message }}</p>
    @enderror
</fieldset>
