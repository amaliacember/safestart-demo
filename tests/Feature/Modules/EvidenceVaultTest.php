<?php

use App\Livewire\Modules\EvidenceVault;
use App\Livewire\Results;
use App\Support\Vault\EvidenceHash;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

/*
| Module 3, the evidence vault, start to finish: what it saves in the
| participant's session (session('safestart.log')) and what the results show.
*/

beforeEach(function () {
    $this->freezeTime();
});

/** One logged task of the vault module. */
function vaultTask(string $task): array
{
    return session('safestart.log')['modules']['vault']['tasks'][$task];
}

/** A started vault module, on the messages screen. */
function startedVault(): Testable
{
    return Livewire::test(EvidenceVault::class)
        ->set('sessionCode', 'V1')
        ->call('start');
}

it('opens at /m/vault with the banner and the shared intro', function () {
    $this->get('/m/vault')
        ->assertOk()
        ->assertSee('Demo – fictieve gegevens, er wordt niets bewaard')
        ->assertSee('Bewijskluis')
        ->assertSee('Sessiecode');
});

it('runs from the intro to the shared results', function () {
    $module = startedVault()
        ->assertSet('screen', 'messages')
        ->assertSee('Bewaar de berichten in de kluis')
        ->assertSee('@dries_v_fake');

    // Nothing saved yet: an error, and the screen stays.
    $module->call('toNotes')->assertHasErrors('saved')->assertSet('screen', 'messages');

    // Ticking a message clears the error right away.
    $module->set('saved', ['m3', 'm1'])->assertHasNoErrors('saved');

    $this->travel(20)->seconds();
    $module->call('toNotes')
        ->assertSet('screen', 'notes')
        ->assertSet('kept', ['m1', 'm3']);

    // Every kept message needs a note.
    $module->call('toPackage')
        ->assertHasErrors(['notes.m1', 'notes.m3'])
        ->assertSet('screen', 'notes');

    $module->set('notes.m1', 'location')->set('notes.m3', 'third_party');

    $this->travel(15)->seconds();
    $module->call('toPackage')
        ->assertSet('screen', 'package')
        ->assertSee('Bewijspakket')
        ->assertSee('Toont dat de afzender weet waar de cliënt was')
        ->assertDontSee('Antwoord me.');

    // Back is counted on the task that is running, then forward again.
    $module->call('back')->assertSet('screen', 'notes');
    $module->call('toPackage')->assertSet('screen', 'package');

    $this->travel(10)->seconds();
    $module->call('finishModule')->assertRedirect('/results');

    expect(vaultTask('save'))
        ->outcome->toBe('some')
        ->back_clicks->toBe(0)
        ->details->toBe(['saved' => ['m1', 'm3']])
        ->and(vaultTask('save')['finished_at'] - vaultTask('save')['started_at'])->toBe(20_000);

    expect(vaultTask('note'))
        ->outcome->toBe('done')
        ->details->toBe(['notes' => ['m1' => 'location', 'm3' => 'third_party']])
        ->and(vaultTask('note')['finished_at'] - vaultTask('note')['started_at'])->toBe(15_000);

    expect(vaultTask('export'))
        ->outcome->toBe('done')
        ->back_clicks->toBe(1)
        ->and(array_keys(vaultTask('export')['details']['package']))->toBe(['m1', 'm3'])
        ->and(vaultTask('export')['details']['package']['m3']['note'])->toBe('third_party')
        ->and(vaultTask('export')['details']['package']['m1']['sha256'])->toMatch('/^[0-9a-f]{64}$/')
        ->and(vaultTask('export')['finished_at'] - vaultTask('export')['started_at'])->toBe(10_000);

    Livewire::test(Results::class)
        ->assertSee('Bewijskluis')
        ->assertSee('Berichten in de kluis bewaren: 0:20, 2 van de 3 berichten bewaard, niet alles bewaard, terugklikken: 0')
        ->assertSee('Het bewijspakket controleren: 0:10, klaar, terugklikken: 1');
});

it('marks all messages saved', function () {
    startedVault()
        ->set('saved', ['m1', 'm2', 'm3'])->call('toNotes')
        ->assertSet('screen', 'notes');

    expect(vaultTask('save')['outcome'])->toBe('all');
});

it('shows the real SHA-256 hash of each message in the package', function () {
    $message = config('safestart.vault.messages.m2');
    $expected = EvidenceHash::of([
        'id' => 'm2',
        'platform' => $message['platform'],
        'sender' => $message['sender'],
        'sent_at' => $message['sent_at'],
        'text' => __('vault.messages.m2.text'),
    ]);

    startedVault()
        ->set('saved', ['m2'])->call('toNotes')
        ->set('notes.m2', 'pressure')->call('toPackage')
        ->assertSet('screen', 'package')
        ->assertSee($expected);
});

it('keeps the timing of a finished task when going back', function () {
    $module = startedVault()->set('saved', ['m1'])->call('toNotes');

    // Back to the messages and save another one: counted on the note task,
    // and the notes screen now asks for both.
    $module->call('back')->assertSet('screen', 'messages');
    $module->set('saved', ['m1', 'm2'])->call('toNotes')
        ->assertSet('kept', ['m1', 'm2'])
        ->call('toPackage')
        ->assertHasErrors(['notes.m1', 'notes.m2']);

    expect(vaultTask('save'))->back_clicks->toBe(0)->details->toBe(['saved' => ['m1']])
        ->and(vaultTask('note')['back_clicks'])->toBe(1);
});

it('clears the note errors when the browser sends all notes at once', function () {
    // Livewire sends the whole array instead of "notes.m2" once the array
    // changes shape, and then calls updatedNotes() without a key.
    startedVault()
        ->set('saved', ['m1', 'm2'])->call('toNotes')
        ->call('toPackage')->assertHasErrors(['notes.m1', 'notes.m2'])
        ->set('notes', ['m1' => 'location', 'm2' => 'pressure'])
        ->assertHasNoErrors()
        ->call('toPackage')
        ->assertSet('screen', 'package');
});

it('rejects a message that is not in the config', function () {
    startedVault()
        ->set('saved', ['m9'])->call('toNotes')
        ->assertHasErrors('saved.0')
        ->assertSet('screen', 'messages');
});

it('rejects a note that is not in the config', function () {
    startedVault()
        ->set('saved', ['m1'])->call('toNotes')
        ->set('notes.m1', 'made-up-note')->call('toPackage')
        ->assertHasErrors('notes.m1')
        ->assertSet('screen', 'notes');
});

it('does not let the browser change the kept messages', function () {
    startedVault()
        ->set('saved', ['m1'])->call('toNotes')
        ->set('kept', ['m1', 'm2', 'm3']);
})->throws(CannotUpdateLockedPropertyException::class);

it('ignores buttons of another screen', function () {
    startedVault()
        ->call('toPackage')->call('finishModule')->call('back')
        ->assertSet('screen', 'messages')
        ->assertNoRedirect();
});
