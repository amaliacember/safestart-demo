<?php

namespace App\Livewire\Modules;

use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Module 2: phone handover and data transfer. Sara (case A from module 1)
 * gets her new phone; the caseworker goes through handover day:
 *
 *   intro -> move -> worry -> accounts -> old-phone -> results
 *            '--- task 1 ---'   task 2      task 3
 *
 * Task 1 spans two screens, so "Back" only exists on "worry": once a task's
 * timer stops it cannot change any more (see Module::finishTask).
 *
 * The browser may change $moves, $worry, $done and $advice (form fields);
 * every one is validated against config/safestart/handover.php before use.
 */
class PhoneHandover extends Module
{
    private const SCREENS = ['move', 'worry', 'accounts', 'old-phone'];

    /** @var array<string, string|null> item => moves|stays */
    public array $moves = [];

    public ?string $worry = null;

    /** @var list<string> the ticked checklist items */
    public array $done = [];

    /** @var array<string, string|null> item => advise|dont */
    public array $advice = [];

    // ---------------------------------------------------------------------
    // Module settings
    // ---------------------------------------------------------------------

    public static function key(): string
    {
        return 'handover';
    }

    public static function tasks(): array
    {
        return ['move', 'accounts', 'old_phone'];
    }

    public static function outcomes(): array
    {
        return [
            'correct' => 'good',
            'some_wrong' => 'warn',
            'incomplete' => 'warn',
            'risky' => 'bad',
        ];
    }

    /** "7 of 9 items as advised", and for task 1 the answer to Sara. */
    public static function taskDetail(array $task): ?string
    {
        // The row has no task key of its own, so each task records it.
        $details = $task['details'];

        if (! isset($details['task'], $details['matched'], $details['total'])) {
            return null;
        }

        // Task 1 left on its first screen: no answer to Sara yet.
        if ($details['task'] === 'move' && ! isset($details['answer'])) {
            return null;
        }

        return __("handover.detail.{$details['task']}", [
            'n' => $details['matched'],
            'total' => $details['total'],
            'answer' => isset($details['answer']) ? __('handover.answer_short.'.$details['answer']) : '',
        ]);
    }

    protected function remember(): array
    {
        return ['moves', 'worry', 'done', 'advice'];
    }

    protected function freshState(): void
    {
        $this->moves = array_fill_keys(array_keys(config('safestart.handover.move_items')), null);
        $this->worry = null;
        $this->done = [];
        $this->advice = array_fill_keys(array_keys(config('safestart.handover.old_phone_items')), null);
    }

    protected function afterIntro(): void
    {
        $this->startTask('move');
        $this->enterScreen('move', 'move');
    }

    // ---------------------------------------------------------------------
    // Task 1: what moves, and Sara's worry
    // ---------------------------------------------------------------------

    public function submitMove(): void
    {
        if ($this->screen !== 'move') {
            return;
        }

        $items = config('safestart.handover.move_items');
        $this->validateChoices('moves', array_keys($items), config('safestart.handover.move_choices'), 'handover.move.required');

        $moves = Arr::only($this->moves, array_keys($items));

        $this->record('move', [
            'task' => 'move',
            'choices' => $moves,
            'matched' => $this->matched($moves, $items),
            'total' => count($items),
        ]);

        $this->enterScreen('worry', 'move');
    }

    public function submitWorry(): void
    {
        if ($this->screen !== 'worry') {
            return;
        }

        $this->validate(
            ['worry' => ['required', Rule::in(config('safestart.handover.worry_answers'))]],
            ['worry.required' => __('handover.worry.required'), 'worry.in' => __('handover.worry.required')],
        );

        $this->record('move', ['answer' => $this->worry]);
        $this->finishTask('move', $this->moveOutcome());

        $this->startTask('accounts');
        $this->enterScreen('accounts', 'accounts');
    }

    /** From "worry" back to "move", counted in the results. */
    public function back(): void
    {
        if ($this->screen !== 'worry') {
            return;
        }

        $this->countBack('move');
        $this->enterScreen('move', 'move');
    }

    // ---------------------------------------------------------------------
    // Task 2: the new-accounts checklist
    // ---------------------------------------------------------------------

    public function submitAccounts(): void
    {
        if ($this->screen !== 'accounts') {
            return;
        }

        $items = config('safestart.handover.account_items');

        // Open items are allowed; only unknown values are dropped.
        $done = array_values(array_intersect($items, $this->done));

        $this->record('accounts', [
            'task' => 'accounts',
            'done' => $done,
            'matched' => count($done),
            'total' => count($items),
        ]);
        $this->finishTask('accounts', count($done) === count($items) ? 'correct' : 'incomplete');

        $this->startTask('old_phone');
        $this->enterScreen('old-phone', 'old_phone');
    }

    // ---------------------------------------------------------------------
    // Task 3: advice about the old phone
    // ---------------------------------------------------------------------

    public function submitOldPhone(): void
    {
        if ($this->screen !== 'old-phone') {
            return;
        }

        $items = config('safestart.handover.old_phone_items');
        $this->validateChoices('advice', array_keys($items), config('safestart.handover.old_phone_choices'), 'handover.old_phone.required');

        $advice = Arr::only($this->advice, array_keys($items));
        $matched = $this->matched($advice, $items);

        $this->record('old_phone', [
            'task' => 'old_phone',
            'choices' => $advice,
            'matched' => $matched,
            'total' => count($items),
        ]);
        $this->finishTask('old_phone', $this->outcomeFor($advice, $items, config('safestart.handover.old_phone_risky')));

        $this->finish();
    }

    /**
     * Clears an item's error as soon as it is answered. $item is null when
     * the whole array changes at once; then every item's error goes.
     */
    public function updatedMoves(mixed $value, ?string $item = null): void
    {
        $this->clearErrors('moves', $item);
    }

    public function updatedWorry(): void
    {
        $this->resetErrorBag('worry');
    }

    public function updatedAdvice(mixed $value, ?string $item = null): void
    {
        $this->clearErrors('advice', $item);
    }

    // ---------------------------------------------------------------------
    // Rendering
    // ---------------------------------------------------------------------

    protected function renderScreen(): View
    {
        $current = array_search($this->screen, self::SCREENS, true);

        $steps = [];
        foreach (self::SCREENS as $i => $screen) {
            $steps[] = [
                'label' => __("handover.steps.{$screen}"),
                'state' => $i < $current ? 'done' : ($i === $current ? 'current' : 'todo'),
            ];
        }

        $moveItems = config('safestart.handover.move_items');

        return view('modules.handover.page', [
            'steps' => $steps,
            'moveItems' => $moveItems,
            'moveChoices' => config('safestart.handover.move_choices'),
            'moveMatched' => $this->screen === 'worry' ? $this->matched(Arr::only($this->moves, array_keys($moveItems)), $moveItems) : null,
            'worryAnswers' => config('safestart.handover.worry_answers'),
            'accountItems' => config('safestart.handover.account_items'),
            'oldPhoneItems' => config('safestart.handover.old_phone_items'),
            'oldPhoneChoices' => config('safestart.handover.old_phone_choices'),
        ]);
    }

    // ---------------------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------------------

    /**
     * Every item of $property must have one of $choices.
     *
     * @param  list<string>  $items
     * @param  list<string>  $choices
     */
    private function validateChoices(string $property, array $items, array $choices, string $message): void
    {
        $rules = [];
        $messages = [];
        foreach ($items as $item) {
            $rules["{$property}.{$item}"] = ['required', Rule::in($choices)];
            $messages["{$property}.{$item}.required"] = __($message);
            $messages["{$property}.{$item}.in"] = __($message);
        }

        $this->validate($rules, $messages);
    }

    private function clearErrors(string $property, ?string $item): void
    {
        $this->resetErrorBag($item !== null
            ? "{$property}.{$item}"
            : array_map(fn ($key) => "{$property}.{$key}", array_keys($this->{$property})));
    }

    /** How many choices match the advice. */
    private function matched(array $choices, array $advised): int
    {
        return count(array_filter($advised, fn ($answer, $item) => ($choices[$item] ?? null) === $answer, ARRAY_FILTER_USE_BOTH));
    }

    /**
     * correct = everything as advised; risky = a risky item was wrong;
     * some_wrong otherwise.
     */
    private function outcomeFor(array $choices, array $advised, array $risky): string
    {
        foreach ($risky as $item) {
            if (($choices[$item] ?? null) !== $advised[$item]) {
                return 'risky';
            }
        }

        return $this->matched($choices, $advised) === count($advised) ? 'correct' : 'some_wrong';
    }

    /** Task 1 counts the items and the answer to Sara together. */
    private function moveOutcome(): string
    {
        $outcome = $this->outcomeFor(
            Arr::only($this->moves, array_keys(config('safestart.handover.move_items'))),
            config('safestart.handover.move_items'),
            config('safestart.handover.move_risky'),
        );

        if ($outcome === 'risky' || in_array($this->worry, config('safestart.handover.worry_risky'), true)) {
            return 'risky';
        }

        if ($this->worry !== config('safestart.handover.worry_best')) {
            return 'some_wrong';
        }

        return $outcome;
    }
}
