{{--
    Screen 3 (task 2): the new-accounts checklist. Open items are allowed;
    the results show how many were done. No "Back": task 1 is closed.
--}}
<h1 id="screen-title" tabindex="-1" class="text-[1.75rem] sm:text-[2rem]">{{ __('handover.accounts.title') }}</h1>
<p class="mt-4 max-w-prose">{{ __('handover.accounts.lead') }}</p>

<form wire:submit="submitAccounts" class="mt-6" novalidate>
    <fieldset>
        <legend class="field-label">{{ __('handover.accounts.label') }}</legend>
        <p class="field-hint" aria-live="polite">
            {{ __('handover.accounts.count', ['n' => count(array_intersect($accountItems, $done)), 'total' => count($accountItems)]) }}
        </p>

        <div class="mt-3 grid gap-2">
            @foreach ($accountItems as $item)
                <label class="group relative" wire:key="account-{{ $item }}">
                    <input type="checkbox" value="{{ $item }}" wire:model.live="done" class="peer sr-only">
                    <span class="flex min-h-12 cursor-pointer items-center gap-3 rounded-[var(--radius-control)] border-2 border-edge bg-sheet px-4 py-3 text-ink
                                 peer-checked:border-pine peer-checked:bg-pine-wash peer-checked:text-pine
                                 peer-focus-visible:outline-3 peer-focus-visible:outline-offset-3 peer-focus-visible:outline-pine
                                 group-hover:border-pine">
                        {{-- The box: empty, or a tick when done. --}}
                        <span class="flex size-6 shrink-0 items-center justify-center rounded-[2px] border-2 border-edge bg-sheet group-has-checked:border-pine group-has-checked:bg-pine">
                            <svg class="hidden size-4 text-sheet group-has-checked:block" viewBox="0 0 16 16" aria-hidden="true" focusable="false">
                                <path fill="currentColor" d="M6.2 11.6 2.6 8l1.3-1.3 2.3 2.3 5.9-5.9 1.3 1.3-7.2 7.2Z"/>
                            </svg>
                        </span>
                        <span class="font-bold leading-snug">{{ __('handover.accounts.items.'.$item) }}</span>
                    </span>
                </label>
            @endforeach
        </div>
    </fieldset>

    <x-actions :back="false">
        <button type="submit" class="btn-primary">{{ __('handover.accounts.next') }}</button>
    </x-actions>
</form>
