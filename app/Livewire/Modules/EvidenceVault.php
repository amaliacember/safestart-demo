<?php

namespace App\Livewire\Modules;

use App\Support\Vault\EvidenceHash;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Locked;

/**
 * Module 3: the evidence vault.
 *
 *   intro (shared) -> messages -> notes -> package -> results (shared)
 *
 * A caseworker saves made-up harassing messages to the vault, adds a
 * ready-made note to each, and checks the evidence package (a print-friendly
 * preview with a real SHA-256 hash per message). One timed task per screen:
 * save, note, export. The data is in config/safestart/vault.php, the text in
 * lang/{nl,en}/vault.php.
 */
class EvidenceVault extends Module
{
    /** The screens in order; each one belongs to the task with the same index. */
    private const SCREENS = ['messages', 'notes', 'package'];

    private const TASKS = ['save', 'note', 'export'];

    /** Form field: the ids ticked "save to vault". Validated in toNotes(). */
    public array $saved = [];

    /** Form field: message id => note key. Validated in toPackage(). */
    public array $notes = [];

    /** The checked list of saved ids. Only the server sets it. */
    #[Locked]
    public array $kept = [];

    // ---------------------------------------------------------------------
    // Module settings
    // ---------------------------------------------------------------------

    public static function key(): string
    {
        return 'vault';
    }

    public static function tasks(): array
    {
        return self::TASKS;
    }

    public static function outcomes(): array
    {
        return ['all' => 'good', 'some' => 'warn', 'done' => 'good'];
    }

    /** For the save task: how many of the messages were kept. */
    public static function taskDetail(array $task): ?string
    {
        $saved = $task['details']['saved'] ?? null;

        if (! is_array($saved)) {
            return null;
        }

        return __('vault.results.saved', [
            'n' => count($saved),
            'total' => count(config('safestart.vault.messages')),
        ]);
    }

    protected function remember(): array
    {
        return ['saved', 'notes', 'kept'];
    }

    protected function freshState(): void
    {
        $this->saved = [];
        $this->notes = [];
        $this->kept = [];
    }

    protected function afterIntro(): void
    {
        $this->startTask('save');
        $this->enterScreen('messages', 'save');
    }

    // ---------------------------------------------------------------------
    // One public method per button
    // ---------------------------------------------------------------------

    /** Messages screen, "Next": keep the ticked messages. */
    public function toNotes(): void
    {
        if ($this->screen !== 'messages') {
            return;
        }

        $ids = array_keys(config('safestart.vault.messages'));

        $this->validate(
            [
                'saved' => ['required', 'array', 'min:1'],
                'saved.*' => ['string', Rule::in($ids)],
            ],
            [
                'saved.required' => __('vault.messages_screen.required'),
                'saved.min' => __('vault.messages_screen.required'),
                'saved.*.string' => __('vault.messages_screen.required'),
                'saved.*.in' => __('vault.messages_screen.required'),
            ],
        );

        // Config order, no duplicates, whatever order the browser sent.
        $this->kept = array_values(array_intersect($ids, $this->saved));
        $this->notes = Arr::only($this->notes, $this->kept);

        // The first time through only: a finished task does not change any
        // more, so coming back here and saving others leaves the timing as is.
        $this->record('save', ['saved' => $this->kept]);
        $this->setOutcome('save', count($this->kept) === count($ids) ? 'all' : 'some');
        $this->finishTask('save');

        $this->startTask('note');
        $this->enterScreen('notes', $this->activeTask());
    }

    /** Notes screen, "Next": one ready-made note per kept message. */
    public function toPackage(): void
    {
        if ($this->screen !== 'notes' || $this->kept === []) {
            return;
        }

        $rules = [];
        $messages = [];
        foreach ($this->kept as $id) {
            $rules["notes.{$id}"] = ['required', Rule::in(config('safestart.vault.notes'))];
            $messages["notes.{$id}.required"] = __('vault.notes_screen.required');
            $messages["notes.{$id}.in"] = __('vault.notes_screen.required');
        }

        $this->validate($rules, $messages);

        $this->notes = Arr::only($this->notes, $this->kept);

        $this->record('note', ['notes' => $this->notes]);
        $this->setOutcome('note', 'done');
        $this->finishTask('note');

        $this->startTask('export');
        $this->enterScreen('package', $this->activeTask());
    }

    /** Package screen: the participant has checked the package. */
    public function finishModule(): void
    {
        if ($this->screen !== 'package') {
            return;
        }

        // What ended up in the package, for the download.
        $package = [];
        foreach ($this->packageItems() as $item) {
            $package[$item['id']] = ['note' => $item['note'], 'sha256' => $item['hash']];
        }
        $this->record('export', ['package' => $package]);

        $this->finishTask('export', 'done');
        $this->finish();
    }

    /** Clears a "tick at least one" error as soon as something is ticked. */
    public function updatedSaved(): void
    {
        $this->resetErrorBag('saved');
    }

    /**
     * Clears a message's "choose a note" error as soon as a note is picked.
     * Livewire sends either one note ($id is "m2") or, when the array
     * changes shape, the whole array ($id is null).
     */
    public function updatedNotes(mixed $value, ?string $id = null): void
    {
        $picked = $id !== null ? [$id] : array_keys(array_filter((array) $value));

        foreach ($picked as $pickedId) {
            $this->resetErrorBag("notes.{$pickedId}");
        }
    }

    /** Back is counted against the task that is running. */
    public function back(): void
    {
        $previous = match ($this->screen) {
            'notes' => 'messages',
            'package' => 'notes',
            default => null,
        };

        if ($previous === null) {
            return;
        }

        $this->countBack($this->activeTask());
        $this->enterScreen($previous, $this->activeTask());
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
                'label' => __("vault.steps.{$screen}"),
                'state' => $i < $current ? 'done' : ($i === $current ? 'current' : 'todo'),
            ];
        }

        return view('modules.vault.page', [
            'steps' => $steps,
            'messages' => $this->screen === 'messages' ? $this->allMessages() : [],
            'items' => in_array($this->screen, ['notes', 'package'], true) ? $this->packageItems() : [],
            'noteOptions' => collect(config('safestart.vault.notes'))
                ->mapWithKeys(fn ($note) => [$note => __("vault.notes.{$note}")])
                ->all(),
        ]);
    }

    // ---------------------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------------------

    /**
     * The task the participant is in: the last one started. Tasks run one
     * after the other, so going back from a later screen counts there.
     */
    private function activeTask(): string
    {
        $log = $this->log();

        foreach (array_reverse(self::TASKS) as $task) {
            if ($log->hasStarted(self::key(), $task)) {
                return $task;
            }
        }

        return self::TASKS[0];
    }

    /** @return list<array<string, string>> every made-up message, ready to show */
    private function allMessages(): array
    {
        $messages = [];
        foreach (config('safestart.vault.messages') as $id => $message) {
            $sentAt = Carbon::createFromFormat('Y-m-d H:i', $message['sent_at']);

            $messages[] = [
                'id' => $id,
                'platform' => $message['platform'],
                'sender' => $message['sender'],
                'sent_at' => $message['sent_at'],
                'date' => $sentAt->format('d/m/Y'),
                'time' => $sentAt->format('H:i'),
                'text' => __("vault.messages.{$id}.text"),
            ];
        }

        return $messages;
    }

    /** @return list<array<string, ?string>> the kept messages with their note and hash */
    private function packageItems(): array
    {
        $items = [];
        foreach ($this->allMessages() as $message) {
            if (! in_array($message['id'], $this->kept, true)) {
                continue;
            }

            $note = $this->notes[$message['id']] ?? null;

            $items[] = $message + [
                'note' => in_array($note, config('safestart.vault.notes'), true) ? $note : null,
                'hash' => EvidenceHash::of($message),
            ];
        }

        return $items;
    }
}
