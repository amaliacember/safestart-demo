{{--
    Screen 3 (task "status"): the refurb partner's batches. Each shows its
    progress as one segment per status (no inline widths: the CSP blocks
    style=""). A delivered batch also shows its full timeline.
--}}
@php
    $statuses = $data['statuses'];
@endphp

<h1 id="screen-title" tabindex="-1" class="text-[1.75rem] sm:text-[2rem]">{{ __('donor.status.title') }}</h1>

<p class="mt-4 max-w-prose">{{ __('donor.status.lead', ['partner' => $data['partner']]) }}</p>

<div class="mt-6 space-y-4">
    @foreach ($data['batches'] as $batch)
        @php
            $done = count($batch['dates']);
            $delivered = $done === count($statuses);
            $meta = __('donor.status.meta', ['company' => $batch['company'], 'phones' => $batch['phones'], 'date' => $date($batch['dates'][0])]);
            if (! $delivered) {
                $meta .= ' · '.__('donor.status.now', ['status' => Str::lower(__('donor.status.names.'.$statuses[$done - 1]))]);
            }
        @endphp

        <section class="rounded-[var(--radius-sheet)] border border-edge px-4 py-4 sm:px-5" aria-labelledby="batch-{{ $batch['id'] }}">
            <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                <h2 id="batch-{{ $batch['id'] }}" class="text-[1.125rem] tabular-nums">{{ $batch['id'] }}</h2>
                <p @class(['font-bold', 'text-pine' => $delivered, 'text-ink' => ! $delivered])>
                    {{ $delivered ? __('donor.status.delivered') : __('donor.status.in_progress') }}
                </p>
            </div>
            <p class="mt-1 text-small text-ink-soft">{{ $meta }}</p>

            <ol class="mt-3 flex gap-1.5" aria-hidden="true">
                @foreach ($statuses as $i => $status)
                    <li @class(['h-2 flex-1 rounded-[2px]', 'bg-pine' => $i < $done, 'bg-line' => $i >= $done])></li>
                @endforeach
            </ol>
            <p class="mt-2 text-small text-ink-soft">{{ __('donor.status.done', ['n' => $done, 'total' => count($statuses)]) }}</p>

            @if ($delivered)
                @php
                    $params = ['phones' => $batch['phones'], 'usable' => $batch['usable'], 'recycled' => $batch['phones'] - $batch['usable']];
                @endphp
                <ol class="mt-4 border-t border-line pt-4">
                    @foreach ($statuses as $i => $status)
                        <li class="relative flex gap-3 pb-4 last:pb-0">
                            {{-- The line between two ticks. --}}
                            @unless ($loop->last)
                                <span class="absolute left-[0.6875rem] top-6 bottom-0 w-0.5 bg-pine" aria-hidden="true"></span>
                            @endunless
                            <span class="relative flex size-6 shrink-0 items-center justify-center rounded-full bg-pine text-sheet" aria-hidden="true">
                                <svg class="size-3.5" viewBox="0 0 16 16" focusable="false">
                                    <path fill="currentColor" d="M6.2 11.6 2.6 8l1.3-1.3 2.3 2.3 5.9-5.9 1.3 1.3-7.2 7.2Z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="font-bold leading-snug">{{ __("donor.status.names.{$status}") }}</p>
                                <p class="text-small text-ink-soft">{{ $date($batch['dates'][$i]) }} · {{ __("donor.status.details.{$status}", $params) }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>

        @if ($delivered)
            @php
                $days = (int) Illuminate\Support\Carbon::parse($batch['dates'][0])->diffInWeekdays(end($batch['dates'])) + 1;
            @endphp
            <p class="border-l-4 border-pine bg-pine-wash px-4 py-3 font-bold text-pine">
                {{ __('donor.status.result_note', ['batch' => $batch['id'], 'days' => $days]) }}
            </p>
        @endif
    @endforeach
</div>

<x-actions>
    <button type="button" wire:click="finishModule" class="btn-primary">{{ __('donor.status.finish') }}</button>
</x-actions>
