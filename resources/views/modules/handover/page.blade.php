{{--
    Module 2's frame around every screen: the case-file sheet with Sara's
    tab, the step index, and the current screen inside it. data-screen lets
    the browser code (and the Playwright tests) see which screen is showing.
--}}
<div data-screen="{{ $screen }}">
    <x-module-sheet :tab="__('handover.tab')">
        <x-slot:aside>
            <x-step-indicator :steps="$steps" heading="" :label="__('handover.progress.steps_label')" />
        </x-slot:aside>

        @include('modules.handover.'.$screen)
    </x-module-sheet>
</div>
