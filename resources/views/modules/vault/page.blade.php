{{--
    The frame around the vault's screens: the case-file sheet with the step
    index, and the current screen inside it. data-screen lets the browser
    code (and the Playwright tests) see which screen is showing.
--}}
<div data-screen="{{ $screen }}">
    <x-module-sheet :tab="__('vault.tab')">
        <x-slot:aside>
            <x-step-indicator :steps="$steps" heading="" :label="__('vault.progress.steps_label')" />
        </x-slot:aside>

        @include('modules.vault.'.$screen)
    </x-module-sheet>
</div>
