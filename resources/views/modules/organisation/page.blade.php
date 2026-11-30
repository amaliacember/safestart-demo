<div data-screen="{{ $screen }}">
    <x-module-sheet :tab="__('organisation.intro.title')">
        <x-slot:aside>
            <x-step-indicator :steps="$steps" heading="" :label="__('organisation.progress.steps_label')" />
        </x-slot:aside>

        <div wire:key="organisation-{{ $screen }}">
            @include('modules.organisation.'.$screen)
        </div>
    </x-module-sheet>
</div>
