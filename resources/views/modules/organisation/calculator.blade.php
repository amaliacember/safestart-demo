<h1 id="screen-title" tabindex="-1" class="text-[1.75rem] sm:text-[2rem]">{{ __('organisation.calculator.title') }}</h1>

@if ($canCalculate)
    <p class="mt-4 max-w-prose">{{ __('organisation.calculator.lead') }}</p>

    <div class="mt-5 grid gap-4 sm:grid-cols-2">
        <div>
            <label for="organisation-cases" class="field-label">{{ __('organisation.calculator.cases') }}</label>
            <input
                id="organisation-cases" type="number" min="0" max="{{ $maxCases }}" step="1" inputmode="numeric"
                wire:model="cases" class="field-input max-w-full"
                @error('cases') aria-invalid="true" aria-describedby="organisation-cases-error" @enderror
            >
            @error('cases')
                <p id="organisation-cases-error" class="field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="organisation-share" class="field-label">{{ __('organisation.calculator.share') }}</label>
            <input
                id="organisation-share" type="number" min="0" max="100" step="1" inputmode="numeric"
                wire:model="packageShare" class="field-input max-w-full"
                @error('packageShare') aria-invalid="true" aria-describedby="organisation-share-error" @enderror
            >
            @error('packageShare')
                <p id="organisation-share-error" class="field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>
    </div>

    @error('estimate')
        <p class="field-error" role="alert">{{ $message }}</p>
    @enderror
@endif

<div aria-live="polite">
    @if ($estimate !== null)
        <section class="mt-6 border-y border-line py-4" aria-labelledby="organisation-estimate-title">
            <h2 id="organisation-estimate-title" class="text-xl">{{ __('organisation.calculator.estimate') }}</h2>
            <p class="mt-1 text-ink-soft">{{ __('organisation.calculator.inputs', [
                'cases' => $estimate['cases'],
                'share' => $estimate['package_share'],
            ]) }}</p>
            <dl class="mt-3 divide-y divide-line">
                <div class="flex justify-between gap-4 py-2">
                    <dt>{{ __('organisation.calculator.packages') }}</dt>
                    <dd class="tabular-nums">{{ $estimate['packages'] }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-2">
                    <dt>{{ __('organisation.calculator.fixed_cost') }}</dt>
                    <dd class="whitespace-nowrap tabular-nums">{{ $estimatePrices['subscription'] }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-2">
                    <dt>{{ __('organisation.calculator.package_cost') }}</dt>
                    <dd class="whitespace-nowrap tabular-nums">{{ $estimatePrices['packages'] }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-2 font-bold">
                    <dt>{{ __('organisation.calculator.annual_cost') }}</dt>
                    <dd class="whitespace-nowrap tabular-nums">{{ $estimatePrices['annual'] }}</dd>
                </div>
                <div class="flex justify-between gap-4 pt-2">
                    <dt>{{ __('organisation.calculator.cost_per_client') }}</dt>
                    <dd @class(['text-right tabular-nums', 'whitespace-nowrap' => $estimate['cost_per_client_cents'] !== null])>
                        {{ $estimatePrices['perClient'] }}
                    </dd>
                </div>
            </dl>
        </section>
    @endif
</div>

<p class="mt-4 max-w-prose text-sm text-ink-soft">{{ __('organisation.calculator.assumptions') }}</p>
<p class="mt-2 max-w-prose text-sm text-ink-soft">{{ __('organisation.calculator.funding') }}</p>

<x-actions>
    @if ($estimate !== null)
        <button type="button" wire:key="organisation-open-pilot" wire:click="openPilot" wire:loading.attr="disabled" class="btn-primary">
            {{ __('organisation.calculator.next') }}
        </button>
    @endif

    @if ($canCalculate)
        <button type="button" wire:key="organisation-calculate" wire:click="calculate" wire:loading.attr="disabled"
            @class(['btn-primary' => $estimate === null, 'btn-secondary' => $estimate !== null])>
            {{ __($estimate === null ? 'organisation.calculator.calculate' : 'organisation.calculator.recalculate') }}
        </button>
    @endif
</x-actions>
