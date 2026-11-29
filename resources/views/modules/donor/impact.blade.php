{{-- Screen 2 (task "data"): the company's donation in numbers, and a sample wiping certificate. --}}
@php
    $c = $data['certificate'];
    $donated = $data['donated'];
    $usable = $data['usable'];
    $certificate = [
        'number' => $c['number'],
        'device' => __('donor.impact.device_value'),
        'serial' => $c['serial'],
        'imei' => $c['imei'],
        'standard' => $c['standard'],
        'result' => __('donor.impact.result_value'),
        'wiped_on' => $date($c['wiped_on'], 'D j M Y'),
        'wiped_by' => $data['partner'],
        'batch' => $c['batch'],
    ];
@endphp

<h1 id="screen-title" tabindex="-1" class="text-[1.75rem] sm:text-[2rem]">{{ __('donor.impact.title') }}</h1>

<p class="mt-4 max-w-prose">{{ __('donor.impact.lead') }}</p>

<dl class="mt-6 grid grid-cols-3 gap-4 text-small">
    <div>
        <dt class="text-ink-soft">{{ __('donor.impact.company') }}</dt>
        <dd class="font-bold">{{ $data['company']['name'] }}</dd>
    </div>
    <div>
        <dt class="text-ink-soft">{{ __('donor.impact.sector') }}</dt>
        <dd class="font-bold">{{ __('donor.impact.sector_value') }}</dd>
    </div>
    <div>
        <dt class="text-ink-soft">{{ __('donor.impact.employees') }}</dt>
        <dd class="font-bold tabular-nums">{{ $data['company']['employees'] }}</dd>
    </div>
</dl>

<h2 class="mt-8 text-[1.25rem]">{{ __('donor.impact.donation_title') }}</h2>
<dl class="mt-3 border-t border-line">
    @foreach ([
        'donated' => $donated,
        'certificates' => __('donor.impact.certificates_value', ['n' => $donated, 'total' => $donated]),
        'packages' => $usable,
        'recycled' => $donated - $usable,
    ] as $label => $value)
        <div class="flex items-baseline justify-between gap-4 border-b border-line py-3">
            <dt class="text-ink-soft">{{ __("donor.impact.{$label}") }}</dt>
            <dd class="font-bold tabular-nums">{{ $value }}</dd>
        </div>
    @endforeach
</dl>

<div class="mt-4 border-l-4 border-amber bg-amber-wash px-4 py-3">
    <p class="font-bold">{{ __('donor.impact.assumption_title') }}</p>
    <p class="mt-1 text-small">{{ __('donor.impact.assumption_text') }}</p>
</div>

<h2 class="mt-8 text-[1.25rem]">{{ __('donor.impact.certificate_title') }}</h2>
<section class="mt-3 rounded-[var(--radius-sheet)] border border-edge px-4 py-4 sm:px-5" aria-labelledby="certificate-heading">
    <div class="flex flex-col gap-1 border-b border-line pb-3 sm:flex-row sm:items-baseline sm:justify-between">
        <h3 id="certificate-heading" class="text-[1.125rem]">{{ __('donor.impact.certificate_heading') }}</h3>
        <p class="text-note text-ink-soft">{{ __('donor.impact.certificate_index', ['n' => $c['index'], 'total' => $donated]) }}</p>
    </div>

    {{-- Phone: label above value. Wider: label left, value right. --}}
    <dl>
        @foreach ($certificate as $field => $value)
            <div class="border-b border-line py-3 sm:flex sm:items-baseline sm:justify-between sm:gap-4">
                <dt class="text-small text-ink-soft">{{ __("donor.impact.fields.{$field}") }}</dt>
                <dd class="font-bold break-words sm:text-right">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    <p class="mt-3 text-note text-ink-soft">{{ __('donor.impact.certificate_note', ['total' => $donated]) }}</p>
</section>

<x-actions>
    <button type="button" wire:click="next" class="btn-primary">{{ __('donor.impact.next') }}</button>
</x-actions>
