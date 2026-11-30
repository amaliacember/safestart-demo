<h1 id="screen-title" tabindex="-1" class="text-[1.75rem] sm:text-[2rem]">{{ __('organisation.subscription.title') }}</h1>
<p class="mt-2 text-ink-soft">{{ __('organisation.subscription.organisation', [
    'name' => __('organisation.subscription.organisation_name'),
    'count' => $dashboard['caseworkers'],
]) }}</p>

<dl class="mt-6 grid gap-5 border-y border-line py-5 sm:grid-cols-2">
    <div>
        <dt class="font-serif text-xl font-bold">{{ __('organisation.subscription.fixed_price', ['price' => $subscriptionPrice]) }}</dt>
        <dd class="mt-2">{{ __('organisation.subscription.includes') }}</dd>
    </div>
    <div>
        <dt class="font-serif text-xl font-bold">{{ __('organisation.subscription.package_price', ['price' => $packagePrice]) }}</dt>
        <dd class="mt-2">{{ __('organisation.subscription.package_includes') }}</dd>
    </div>
</dl>

<h2 class="mt-6 text-xl">{{ __('organisation.subscription.budget') }}</h2>
<dl class="mt-2 divide-y divide-line">
    <div class="flex justify-between gap-4 py-2">
        <dt>{{ __('organisation.subscription.usage') }}</dt>
        <dd class="whitespace-nowrap tabular-nums">{{ $dashboard['packages_used'] }}</dd>
    </div>
    <div class="flex justify-between gap-4 py-2">
        <dt>{{ __('organisation.subscription.total') }}</dt>
        <dd class="whitespace-nowrap tabular-nums">{{ $packageBudget }}</dd>
    </div>
    <div class="flex justify-between gap-4 py-2">
        <dt>{{ __('organisation.subscription.spent') }}</dt>
        <dd class="whitespace-nowrap tabular-nums">{{ $spent }}</dd>
    </div>
    <div class="flex justify-between gap-4 pt-3 font-bold">
        <dt>{{ __('organisation.subscription.remaining') }}</dt>
        <dd class="whitespace-nowrap tabular-nums">{{ $remaining }}</dd>
    </div>
</dl>

<x-actions :back="false">
    <button type="button" wire:click="openCalculator" wire:loading.attr="disabled" class="btn-primary">
        {{ __('organisation.subscription.next') }}
    </button>
</x-actions>
