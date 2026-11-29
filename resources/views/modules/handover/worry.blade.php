{{--
    Screen 2 (still task 1): the advice per item, folded away so it does not
    take over the screen, then Sara hesitates and the caseworker answers.
    "Back" to the items is counted in the results.
--}}
<h1 id="screen-title" tabindex="-1" class="text-[1.75rem] sm:text-[2rem]">{{ __('handover.worry.title') }}</h1>

<details class="mt-6 border-l-4 border-pine bg-pine-wash px-4 py-3">
    <summary class="cursor-pointer font-bold text-pine">
        {{ __('handover.worry.recap', ['n' => $moveMatched, 'total' => count($moveItems)]) }}
    </summary>

    <dl class="mt-3 divide-y divide-line border-t border-line">
        @foreach ($moveItems as $item => $advised)
            @php($same = ($moves[$item] ?? null) === $advised)
            <div class="flex gap-3 py-3">
                <dt class="shrink-0">
                    @if ($same)
                        <svg class="mt-1 size-5 text-pine" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path fill="currentColor" d="M6.2 11.6 2.6 8l1.3-1.3 2.3 2.3 5.9-5.9 1.3 1.3-7.2 7.2Z"/></svg>
                    @else
                        <svg class="mt-1 size-5 text-alert" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path fill="currentColor" d="M4.4 3 8 6.6 11.6 3 13 4.4 9.4 8l3.6 3.6-1.4 1.4L8 9.4 4.4 13 3 11.6 6.6 8 3 4.4 4.4 3Z"/></svg>
                    @endif
                    <span class="sr-only">{{ $same ? __('handover.worry.same') : __('handover.worry.different') }}</span>
                </dt>
                <dd>
                    <p class="font-bold">{{ __('handover.move.items.'.$item) }}</p>
                    <p class="mt-1">
                        {{ __('handover.worry.advised') }} {{ __('handover.choices.'.$advised) }}.
                        @unless ($same)
                            <span class="text-alert">{{ __('handover.worry.yours') }} {{ __('handover.choices.'.$moves[$item]) }}.</span>
                        @endunless
                    </p>
                    <p class="mt-1 text-ink-soft">{{ __('handover.move.why.'.$item) }}</p>
                </dd>
            </div>
        @endforeach
    </dl>
</details>

{{-- What Sara says, set like a note in a case file. --}}
<blockquote class="case-note mt-6 max-w-prose border-l-4 border-amber bg-amber-wash px-4 py-3">
    {{ __('handover.worry.quote') }}
</blockquote>

<form wire:submit="submitWorry" class="mt-6" novalidate>
    <fieldset @error('worry') aria-describedby="worry-error" @enderror>
        <legend class="field-label">{{ __('handover.worry.label') }}</legend>

        <div class="mt-3 grid gap-2">
            @foreach ($worryAnswers as $answer)
                <label class="group relative">
                    <input type="radio" name="worry" value="{{ $answer }}" wire:model.live="worry" class="peer sr-only" @error('worry') aria-invalid="true" @enderror>
                    <span class="flex min-h-12 cursor-pointer items-center rounded-[var(--radius-control)] border-2 border-edge bg-sheet px-4 py-3 font-bold text-ink
                                 peer-checked:border-pine peer-checked:bg-pine-wash peer-checked:text-pine
                                 peer-focus-visible:outline-3 peer-focus-visible:outline-offset-3 peer-focus-visible:outline-pine
                                 group-hover:border-pine">
                        {{ __('handover.worry.answers.'.$answer) }}
                    </span>
                </label>
            @endforeach
        </div>

        @error('worry')
            <p id="worry-error" class="field-error">{{ $message }}</p>
        @enderror
    </fieldset>

    <x-actions>
        <button type="submit" class="btn-primary">{{ __('handover.worry.next') }}</button>
    </x-actions>
</form>
