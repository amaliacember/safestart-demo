<?php

use App\Livewire\Modules\PhoneHandover;
use App\Livewire\Results;
use Livewire\Livewire;

/*
| Module 2 (phone handover) start to finish, plus the outcomes of each task
| and the checks against crafted requests.
*/

beforeEach(function () {
    $this->freezeTime();
});

/** One logged task of the handover module. */
function handoverTask(string $task): array
{
    return session('safestart.log')['modules']['handover']['tasks'][$task];
}

/** The advised answers from the config, as the browser would send them. */
function advisedMoves(): array
{
    return config('safestart.handover.move_items');
}

function advisedOldPhone(): array
{
    return config('safestart.handover.old_phone_items');
}

/** Starts the module and fills in task 1 with the given choices. */
function handoverAtWorry(array $moves): \Livewire\Features\SupportTesting\Testable
{
    return Livewire::test(PhoneHandover::class)
        ->set('sessionCode', 'H1')->call('start')
        ->set('moves', $moves)->call('submitMove');
}

it('opens at /m/handover with the banner and the shared intro', function () {
    $this->get('/m/handover')
        ->assertOk()
        ->assertSee('Demo – fictieve gegevens, er wordt niets bewaard')
        ->assertSee('Overdracht van de gsm en gegevens')
        ->assertSee('Sessiecode');
});

it('runs from the intro to the shared results', function () {
    $module = Livewire::test(PhoneHandover::class)
        ->set('sessionCode', 'H1')
        ->call('start')
        ->assertSet('screen', 'move')
        ->assertSee('Wat gaat mee naar de nieuwe gsm?')
        ->assertSee('Kalvo Sync en Pernik System Service');

    // Nothing chosen: an error per item, and the screen stays.
    $module->call('submitMove')
        ->assertHasErrors(['moves.photos', 'moves.backup'])
        ->assertSet('screen', 'move');

    // Answering an item clears its error right away.
    $module->set('moves.photos', 'moves')->assertHasNoErrors('moves.photos');

    // One item wrong (contacts stay behind), the rest as advised.
    $moves = ['contacts' => 'stays'] + advisedMoves();
    $this->travel(40)->seconds();
    $module->set('moves', $moves)->call('submitMove')
        ->assertSet('screen', 'worry')
        ->assertSee('8 van 9 onderdelen zoals aangeraden');

    // Back is counted, then forward again with everything as advised.
    $module->call('back')->assertSet('screen', 'move');
    $module->set('moves', advisedMoves())->call('submitMove')->assertSet('screen', 'worry');

    $module->call('submitWorry')->assertHasErrors('worry');
    $this->travel(20)->seconds();
    $module->set('worry', 'copy')->call('submitWorry')
        ->assertSet('screen', 'accounts');

    // Task 2: all but one step ticked.
    $done = array_slice(config('safestart.handover.account_items'), 0, 9);
    $this->travel(30)->seconds();
    $module->set('done', $done)->call('submitAccounts')
        ->assertSet('screen', 'old-phone');

    // Task 3: everything as advised.
    $module->call('submitOldPhone')->assertHasErrors('advice.keep')->assertSet('screen', 'old-phone');
    $this->travel(25)->seconds();
    $module->set('advice', advisedOldPhone())->call('submitOldPhone')
        ->assertRedirect('/results');

    expect(handoverTask('move'))
        ->outcome->toBe('correct')
        ->back_clicks->toBe(1)
        ->details->toMatchArray(['matched' => 9, 'total' => 9, 'answer' => 'copy'])
        ->and(handoverTask('move')['finished_at'] - handoverTask('move')['started_at'])->toBe(60_000);

    expect(handoverTask('accounts'))
        ->outcome->toBe('incomplete')
        ->details->toMatchArray(['matched' => 9, 'total' => 10, 'done' => $done])
        ->and(handoverTask('accounts')['finished_at'] - handoverTask('accounts')['started_at'])->toBe(30_000);

    expect(handoverTask('old_phone'))
        ->outcome->toBe('correct')
        ->details->toMatchArray(['matched' => 6, 'total' => 6]);

    Livewire::test(Results::class)
        ->assertSee('Overdracht van de gsm en gegevens')
        ->assertSee('Wat gaat mee naar de nieuwe gsm: 1:00, 9 van 9 onderdelen zoals aangeraden, antwoord aan Sara: kopiëren met kabel, zoals aangeraden, terugklikken: 1')
        ->assertSee('Checklist nieuwe accounts: 0:30, 9 van 10 stappen klaar, stappen open gelaten, terugklikken: 0')
        ->assertSee('Advies over de oude gsm: 0:25, 6 van 6 zoals aangeraden, zoals aangeraden, terugklikken: 0');
});

it('marks moving the backup or the spy apps as risky', function (string $item) {
    handoverAtWorry([$item => 'moves'] + advisedMoves())
        ->set('worry', 'copy')->call('submitWorry');

    expect(handoverTask('move')['outcome'])->toBe('risky');
})->with(['backup', 'spy_apps']);

it('rates the answer to Sara', function (string $answer, string $outcome) {
    handoverAtWorry(advisedMoves())
        ->set('worry', $answer)->call('submitWorry');

    expect(handoverTask('move')['outcome'])->toBe($outcome);
})->with([
    ['copy', 'correct'],
    ['leave', 'some_wrong'],
    ['restore', 'risky'],
]);

it('counts a fully ticked checklist as done', function () {
    handoverAtWorry(advisedMoves())
        ->set('worry', 'copy')->call('submitWorry')
        ->set('done', config('safestart.handover.account_items'))->call('submitAccounts');

    expect(handoverTask('accounts')['outcome'])->toBe('correct');
});

it('rates the advice about the old phone', function (array $change, string $outcome) {
    handoverAtWorry(advisedMoves())
        ->set('worry', 'copy')->call('submitWorry')
        ->call('submitAccounts')
        ->set('advice', $change + advisedOldPhone())->call('submitOldPhone');

    expect(handoverTask('old_phone')['outcome'])->toBe($outcome);
})->with([
    'a reset' => [['reset' => 'advise'], 'risky'],
    'deleting the apps' => [['delete_apps' => 'advise'], 'risky'],
    'giving it back' => [['give_back' => 'advise'], 'risky'],
    'not bringing it to the police' => [['police' => 'dont'], 'some_wrong'],
]);

it('rejects answers that are not in the config', function () {
    Livewire::test(PhoneHandover::class)
        ->set('sessionCode', 'H1')->call('start')
        ->set('moves', ['photos' => 'maybe'] + advisedMoves())->call('submitMove')
        ->assertHasErrors('moves.photos')
        ->assertSet('screen', 'move');

    handoverAtWorry(advisedMoves())
        ->set('worry', 'shrug')->call('submitWorry')
        ->assertHasErrors('worry')
        ->assertSet('screen', 'worry');
});

it('drops unknown checklist items and extra fields from the browser', function () {
    handoverAtWorry(['extra' => 'moves'] + advisedMoves())
        ->set('worry', 'copy')->call('submitWorry')
        ->set('done', ['email', 'hack'])->call('submitAccounts');

    expect(handoverTask('move')['details']['choices'])->not->toHaveKey('extra')
        ->and(handoverTask('accounts')['details']['done'])->toBe(['email']);
});

it('ignores buttons of another screen', function () {
    Livewire::test(PhoneHandover::class)
        ->set('sessionCode', 'H1')->call('start')
        ->call('submitWorry')->call('submitAccounts')->call('submitOldPhone')->call('back')
        ->assertSet('screen', 'move')
        ->assertNoRedirect();
});

it('resumes on the same screen after a reload', function () {
    handoverAtWorry(advisedMoves());

    Livewire::test(PhoneHandover::class)
        ->assertSet('screen', 'worry')
        ->assertSet('moves', advisedMoves());
});
