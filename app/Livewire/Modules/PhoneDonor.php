<?php

namespace App\Livewire\Modules;

use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Module 5: phone donor and refurb partner.
 *
 *   intro (shared) -> how -> impact -> status -> results (shared)
 *
 * A company IT manager reads how donating works, what it did for their
 * company, and where a donated batch is. One timed task per screen; "Next"
 * ends the task of the screen. Open it at /m/donor.
 */
class PhoneDonor extends Module
{
    /** Each screen and the task it times, in order. */
    private const SCREENS = ['how' => 'how', 'impact' => 'data', 'status' => 'status'];

    public static function key(): string
    {
        return 'donor';
    }

    public static function tasks(): array
    {
        return array_values(self::SCREENS);
    }

    protected function afterIntro(): void
    {
        $this->startTask('how');
        $this->enterScreen('how', 'how');
    }

    // ---------------------------------------------------------------------
    // Buttons
    // ---------------------------------------------------------------------

    public function next(): void
    {
        $screens = array_keys(self::SCREENS);
        $i = array_search($this->screen, $screens, true);

        // Not on a screen, or on the last one (that one has finishModule).
        if ($i === false || $i === count($screens) - 1) {
            return;
        }

        $nextScreen = $screens[$i + 1];
        $nextTask = self::SCREENS[$nextScreen];

        // Both are no-ops the second time, after Back and Next again.
        $this->finishTask(self::SCREENS[$this->screen], 'done');
        $this->startTask($nextTask);
        $this->enterScreen($nextScreen, $nextTask);
    }

    /** Back is counted on the task still running: the one of this screen. */
    public function back(): void
    {
        $screens = array_keys(self::SCREENS);
        $i = array_search($this->screen, $screens, true);

        if ($i === false || $i === 0) {
            return;
        }

        $task = self::SCREENS[$this->screen];
        $this->countBack($task);
        $this->enterScreen($screens[$i - 1], $task);
    }

    public function finishModule(): void
    {
        if ($this->screen !== 'status') {
            return;
        }

        $this->finishTask('status', 'done');
        $this->finish();
    }

    // ---------------------------------------------------------------------
    // Rendering
    // ---------------------------------------------------------------------

    protected function renderScreen(): View
    {
        $order = array_keys(self::SCREENS);
        $current = array_search($this->screen, $order, true);

        $steps = [];
        foreach ($order as $i => $screen) {
            $steps[] = [
                'label' => __("donor.steps.{$screen}"),
                'state' => $i < $current ? 'done' : ($i === $current ? 'current' : 'todo'),
            ];
        }

        return view('modules.donor.page', [
            'steps' => $steps,
            'data' => config('safestart.donor'),
            'date' => fn (string $date, string $format = 'D j M') => Carbon::parse($date)->locale(app()->getLocale())->translatedFormat($format),
        ]);
    }
}
