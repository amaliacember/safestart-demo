{{--
    The frame around module 5's screens. The file tab names the company on
    the donor screens and the refurb partner on the status screen.
--}}
<div data-screen="{{ $screen }}">
    <x-module-sheet :tab="$screen === 'status' ? __('donor.status.tab') : $data['company']['name']">
        <x-slot:aside>
            <x-step-indicator :steps="$steps" heading="" :label="__('donor.progress.steps_label')" />
        </x-slot:aside>

        @include('modules.donor.'.$screen)
    </x-module-sheet>
</div>
