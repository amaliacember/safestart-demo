<?php

use App\Livewire\Modules\PhoneDonor;
use App\Livewire\Results;
use Livewire\Livewire;

/*
| Module 5, phone donor and refurb partner, start to finish.
*/

beforeEach(function () {
    $this->freezeTime();
});

/** A logged task of the donor module. */
function donorTask(string $task): array
{
    return session('safestart.log')['modules']['donor']['tasks'][$task];
}

it('opens at /m/donor with the banner and the shared intro', function () {
    $this->get('/m/donor')
        ->assertOk()
        ->assertSee('Demo – fictieve gegevens, er wordt niets bewaard')
        ->assertSee('Gsm-donor en refurbpartner')
        ->assertSee('Sessiecode');
});

it('runs from the intro to the shared results', function () {
    $module = Livewire::test(PhoneDonor::class)
        ->set('sessionCode', 'D1')
        ->call('start')
        ->assertSet('screen', 'how')
        ->assertSee('Zo werkt schenken')
        ->assertSee('Tweede Ronde Refurb');

    $this->travel(30)->seconds();
    $module->call('next')
        ->assertSet('screen', 'impact')
        ->assertSee('Veldmans Logistiek')
        ->assertSee('DEMO-WC-031-07')
        ->assertSee('di. 10 nov. 2026');  // Dutch date, so the locale reaches Carbon

    // Back is counted on the task still running (data), then forward again.
    $this->travel(20)->seconds();
    $module->call('back')->assertSet('screen', 'how');
    $module->call('next')->assertSet('screen', 'impact');

    $module->call('next')
        ->assertSet('screen', 'status')
        ->assertSee('KWB-2026-044')
        ->assertSee('nu: getest')
        ->assertSee('VLG-2026-031: van ophaling tot CAW-kantoor in 5 werkdagen');

    $this->travel(10)->seconds();
    $module->call('finishModule')->assertRedirect('/results');

    expect(donorTask('how'))
        ->outcome->toBe('done')
        ->back_clicks->toBe(0)
        ->and(donorTask('how')['finished_at'] - donorTask('how')['started_at'])->toBe(30_000)
        ->and(donorTask('data'))
        ->back_clicks->toBe(1)
        ->and(donorTask('data')['finished_at'] - donorTask('data')['started_at'])->toBe(20_000)
        ->and(donorTask('status')['finished_at'])->not->toBeNull();

    Livewire::test(Results::class)
        ->assertSee('Gsm-donor en refurbpartner')
        ->assertSee('Zoek uit hoe schenken werkt: 0:30, klaar');
});

it('shows the screens in English', function () {
    session(['locale' => 'en']);
    app()->setLocale('en');

    Livewire::test(PhoneDonor::class)
        ->set('sessionCode', 'D1')->call('start')
        ->assertSee('How donating works')
        ->call('next')
        ->assertSee('Tue 10 Nov 2026')
        ->assertSee('7 out of 10');
});

it('ignores buttons of another screen', function () {
    Livewire::test(PhoneDonor::class)
        ->set('sessionCode', 'D1')->call('start')
        ->call('back')->call('finishModule')
        ->assertSet('screen', 'how')
        ->assertNoRedirect()
        ->call('next')->call('next')->call('next')
        ->assertSet('screen', 'status');
});
