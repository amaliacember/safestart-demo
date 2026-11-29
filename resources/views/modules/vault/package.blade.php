{{--
    Screen 3 (task "export"): the evidence package as a print-friendly
    preview. The browser's own print can turn it into a PDF; the app never
    creates or stores a file. The hash is computed for real in PHP
    (App\Support\Vault\EvidenceHash).
--}}
<h1 id="screen-title" tabindex="-1" class="text-[1.75rem] sm:text-[2rem]">{{ __('vault.package.title') }}</h1>

<p class="mt-4 max-w-prose text-ink-soft">{{ __('vault.package.lead') }}</p>

<dl class="mt-6 grid grid-cols-[auto_1fr] gap-x-6 gap-y-1 border-y-2 border-ink py-3">
    <dt class="font-bold">{{ __('vault.package.client') }}</dt>
    <dd>{{ __('vault.package.client_value') }}</dd>
    <dt class="font-bold">{{ __('vault.package.count') }}</dt>
    <dd class="tabular-nums">{{ count($items) }}</dd>
</dl>

<ol class="mt-6 grid gap-6">
    @foreach ($items as $i => $item)
        <li class="break-inside-avoid border-l-4 border-pine pl-4">
            <h2 class="text-[1.25rem]">{{ __('vault.item', ['n' => $i + 1]) }}</h2>

            <dl class="mt-3 grid gap-y-2 sm:grid-cols-[11rem_1fr] sm:gap-x-4">
                <dt class="font-bold">{{ __('vault.fields.date') }}</dt>
                <dd class="tabular-nums">{{ $item['date'] }}</dd>

                <dt class="font-bold">{{ __('vault.fields.time') }}</dt>
                <dd class="tabular-nums">{{ $item['time'] }}</dd>

                <dt class="font-bold">{{ __('vault.fields.platform') }}</dt>
                <dd>{{ __('vault.platforms.'.$item['platform']) }}</dd>

                <dt class="font-bold">{{ __('vault.fields.sender') }}</dt>
                <dd class="break-all">{{ $item['sender'] }}</dd>

                <dt class="font-bold">{{ __('vault.fields.message') }}</dt>
                <dd class="max-w-prose rounded-[var(--radius-sheet)] rounded-tl-none border-2 border-line bg-paper px-4 py-3">{{ $item['text'] }}</dd>

                <dt class="font-bold">{{ __('vault.fields.note') }}</dt>
                <dd>{{ $item['note'] ? __('vault.notes.'.$item['note']) : '' }}</dd>

                <dt class="font-bold">{{ __('vault.fields.hash') }}</dt>
                <dd class="break-all text-[0.875rem] tabular-nums" data-hash>{{ $item['hash'] }}</dd>
            </dl>
        </li>
    @endforeach
</ol>

<p class="mt-6 max-w-prose text-[0.9375rem] text-ink-soft">{{ __('vault.package.hash_explain') }}</p>

<p class="mt-4 max-w-prose border-l-4 border-amber bg-amber-wash px-4 py-3 print:hidden">{{ __('vault.package.print_hint') }}</p>

<div class="print:hidden">
    <x-actions>
        <button type="button" wire:click="finishModule" class="btn-primary">{{ __('vault.package.finish') }}</button>
    </x-actions>
</div>
