{{-- Screen 1 (task "how"): the four steps from the cupboard to a CAW office. --}}
<h1 id="screen-title" tabindex="-1" class="text-[1.75rem] sm:text-[2rem]">{{ __('donor.how.title') }}</h1>

<p class="case-note mt-4 max-w-prose">{{ __('donor.how.situation', ['company' => $data['company']['name']]) }}</p>

<h2 class="sr-only">{{ __('donor.how.steps_label') }}</h2>
<ol class="mt-6 border-t border-line">
    @foreach (array_keys(__('donor.how.steps')) as $key)
        <li class="flex gap-4 border-b border-line py-5 last:border-b-0 sm:gap-6">
            <span class="w-5 shrink-0 font-serif text-[1.25rem] leading-snug text-ink-soft tabular-nums sm:text-[1.5rem]" aria-hidden="true">{{ $loop->iteration }}</span>
            <div class="max-w-prose">
                <h3 class="font-sans font-bold">{{ __("donor.how.steps.{$key}.title") }}</h3>
                <p class="mt-1 text-ink-soft">{{ __("donor.how.steps.{$key}.text", ['partner' => $data['partner']]) }}</p>
            </div>
        </li>
    @endforeach
</ol>

{{-- No back button on the first screen: going back to the intro would restart the module. --}}
<x-actions :back="false">
    <button type="button" wire:click="next" class="btn-primary">{{ __('donor.how.next') }}</button>
</x-actions>
