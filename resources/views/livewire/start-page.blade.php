{{-- Start page: language, what SafeStart is, and the five modules. --}}
<div data-screen="start">
    <main class="mx-auto max-w-2xl px-4 pb-16 pt-8 sm:px-6 sm:pt-14">
        <div class="flex items-center justify-between gap-4">
            <h1 id="screen-title" tabindex="-1" class="text-[2rem] sm:text-[2.5rem]">{{ __('demo.start.title') }}</h1>
            <x-language-toggle />
        </div>

        <p class="mt-6 max-w-prose font-serif text-[1.3125rem] leading-snug">{{ __('demo.start.lead') }}</p>

        <p class="mt-6 max-w-prose border-l-4 border-amber bg-amber-wash px-4 py-3">{{ __('demo.start.privacy') }}</p>

        {{-- The modules as the index of a file: number, title, one line. --}}
        <nav aria-label="{{ __('demo.start.modules_label') }}" class="mt-10">
            <ol class="divide-y divide-line overflow-hidden rounded-[var(--radius-sheet)] border border-edge bg-sheet">
                @foreach ($modules as $module)
                    {{-- The link stretches over the whole row (after:inset-0), so the row is the tap target. --}}
                    <li @class(['relative flex items-baseline gap-4 px-4 py-4 sm:px-6', 'hover:bg-pine-wash' => $module['available']])>
                        <span class="w-7 shrink-0 font-serif text-[1.5rem] font-semibold text-ink tabular-nums" aria-hidden="true">{{ $module['number'] }}</span>
                        <div class="min-w-0 flex-1">
                            <span class="sr-only">{{ __('demo.start.module_number', ['n' => $module['number']]) }}:</span>
                            @if ($module['available'])
                                <a href="{{ route('module.'.$module['key']) }}" class="font-serif text-[1.25rem] font-semibold text-pine decoration-2 underline-offset-4 after:absolute after:inset-0 hover:text-pine-deep hover:underline focus-visible:underline">
                                    {{ __('demo.modules.'.$module['key'].'.title') }}
                                </a>
                            @else
                                <span class="font-serif text-[1.25rem] font-semibold text-ink-soft">{{ __('demo.modules.'.$module['key'].'.title') }}</span>
                                <span class="ml-2 inline-block border border-edge px-2 text-[0.875rem] font-bold text-ink-soft">{{ __('demo.start.coming_soon') }}</span>
                            @endif
                            <p class="mt-1 text-ink-soft">{{ __('demo.modules.'.$module['key'].'.summary') }}</p>
                        </div>
                        @if ($module['available'])
                            <svg class="size-6 shrink-0 self-center text-pine" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        @endif
                    </li>
                @endforeach
            </ol>
        </nav>
    </main>
</div>
