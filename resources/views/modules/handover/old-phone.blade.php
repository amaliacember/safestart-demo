{{--
    Screen 4 (task 3): which advice about the old phone would you give?
    The last screen: the button goes to the shared results.
--}}
<h1 id="screen-title" tabindex="-1" class="text-[1.75rem] sm:text-[2rem]">{{ __('handover.old_phone.title') }}</h1>

<p class="case-note mt-4 max-w-prose">{{ __('handover.old_phone.case') }}</p>
<p class="mt-4 max-w-prose">{{ __('handover.old_phone.lead') }}</p>

<form wire:submit="submitOldPhone" class="mt-6" novalidate>
    @if ($errors->any())
        <p role="alert" class="mb-2 border-l-4 border-alert bg-alert-wash px-4 py-3 font-bold text-alert">
            {{ __('handover.old_phone.errors') }}
        </p>
    @endif

    @php($options = collect($oldPhoneChoices)->mapWithKeys(fn ($choice) => [$choice => __('handover.choices.'.$choice)])->all())
    @foreach (array_keys($oldPhoneItems) as $i => $item)
        @include('modules.handover.choice', [
            'field' => 'advice',
            'item' => $item,
            'number' => $i + 1,
            'label' => __('handover.old_phone.items.'.$item),
            'options' => $options,
        ])
    @endforeach

    <x-actions :back="false">
        <button type="submit" class="btn-primary">{{ __('handover.old_phone.finish') }}</button>
    </x-actions>
</form>
