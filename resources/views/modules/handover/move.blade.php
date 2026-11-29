{{-- Screen 1 (task 1): for each item, does it move to the new phone or stay behind? --}}
<h1 id="screen-title" tabindex="-1" class="text-[1.75rem] sm:text-[2rem]">{{ __('handover.move.title') }}</h1>

<p class="case-note mt-4 max-w-prose">{{ __('handover.move.case') }}</p>
<p class="mt-4 max-w-prose">{{ __('handover.move.lead') }}</p>

<form wire:submit="submitMove" class="mt-6" novalidate>
    @if ($errors->any())
        <p role="alert" class="mb-2 border-l-4 border-alert bg-alert-wash px-4 py-3 font-bold text-alert">
            {{ __('handover.move.errors') }}
        </p>
    @endif

    @php($options = collect($moveChoices)->mapWithKeys(fn ($choice) => [$choice => __('handover.choices.'.$choice)])->all())
    @foreach (array_keys($moveItems) as $i => $item)
        @include('modules.handover.choice', [
            'field' => 'moves',
            'item' => $item,
            'number' => $i + 1,
            'label' => __('handover.move.items.'.$item),
            'options' => $options,
        ])
    @endforeach

    {{-- No back button on the first screen of the module. --}}
    <x-actions :back="false">
        <button type="submit" class="btn-primary">{{ __('handover.move.next') }}</button>
    </x-actions>
</form>
