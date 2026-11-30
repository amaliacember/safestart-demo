<h1 id="screen-title" tabindex="-1" class="text-[1.75rem] sm:text-[2rem]">{{ __('organisation.pilot.title') }}</h1>
@unless ($pilotConfirmed)
    <p class="mt-4 max-w-prose">{{ __('organisation.pilot.lead') }}</p>
@endunless

<div role="status">
    @if ($pilotConfirmed)
        <p class="mt-4 border-l-2 border-ink pl-3">{{ __('organisation.pilot.confirmed') }}</p>
    @endif
</div>

<x-actions :back="! $pilotConfirmed">
    @if ($pilotConfirmed)
        <button type="button" wire:key="organisation-results" wire:click="finishModule" wire:loading.attr="disabled" class="btn-primary">
            {{ __('organisation.pilot.finish') }}
        </button>
    @else
        <button type="button" wire:key="organisation-request-pilot" wire:click="requestPilot" wire:loading.attr="disabled" class="btn-primary">
            {{ __('organisation.pilot.request') }}
        </button>
    @endif
</x-actions>
