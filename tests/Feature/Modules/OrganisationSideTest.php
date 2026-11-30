<?php

use App\Livewire\Modules\OrganisationSide;
use App\Livewire\Results;
use Illuminate\Support\Arr;
use Livewire\Livewire;

it('opens from the start page with the banner and intro', function () {
    $this->get('/')->assertSee('href="'.route('module.organisation').'"', escape: false);

    $this->get('/m/organisation')
        ->assertOk()
        ->assertSee('Demo – fictieve gegevens, er wordt niets bewaard')
        ->assertSee('Kant van de organisatie')
        ->assertSee('Sessiecode');
});

it('times all three tasks and exports the accepted estimate in the shared results', function () {
    $this->freezeTime();

    $module = Livewire::test(OrganisationSide::class)
        ->set('sessionCode', 'O4')->call('start')
        ->assertSet('screen', 'subscription')
        ->assertSee('€ 1.800 per jaar')
        ->assertSee('€ 350 per gsm-pakket')
        ->assertSee('Resterend pakketbudget')
        ->assertSee('€ 2.100');

    $this->travel(7)->seconds();
    $module->call('openCalculator')->assertSet('screen', 'calculator')
        ->set('cases', '15')->set('packageShare', '30')->call('calculate')
        ->assertSee('€ 3.550')->assertSee('€ 236,67');

    $module->call('back')->assertSet('screen', 'subscription')
        ->call('openCalculator')->assertSee('€ 3.550');

    $this->travel(13)->seconds();
    $module->call('openPilot')->assertSet('screen', 'pilot')
        ->call('back')->assertSet('screen', 'calculator')
        ->assertDontSee('Bereken opnieuw')
        ->call('openPilot')->assertSet('screen', 'pilot');

    $this->travel(4)->seconds();
    $module->call('requestPilot')->assertSee('Er is niets verstuurd.')
        ->call('finishModule')->assertRedirect('/results');

    Livewire::test(Results::class)
        ->assertSee('15 dossiers bij 30%, 5 pakketten, € 3.550 per jaar')
        ->assertSee('aanvraagknop gevonden');

    $tasks = session('safestart.log.modules.organisation.tasks');
    foreach (['subscription' => 7000, 'calculator' => 13000, 'pilot' => 4000] as $task => $elapsed) {
        expect($tasks[$task]['finished_at'] - $tasks[$task]['started_at'])->toBe($elapsed);
    }

    $this->get('/results/download')->assertOk()
        ->assertJsonPath('modules.0.tasks.0.outcome', 'reviewed')
        ->assertJsonPath('modules.0.tasks.1.outcome', 'calculated')
        ->assertJsonPath('modules.0.tasks.1.back_clicks', 1)
        ->assertJsonPath('modules.0.tasks.1.details.cases', 15)
        ->assertJsonPath('modules.0.tasks.1.details.package_share', 30)
        ->assertJsonPath('modules.0.tasks.1.details.packages', 5)
        ->assertJsonPath('modules.0.tasks.1.details.annual_cost_eur', 3550)
        ->assertJsonPath('modules.0.tasks.1.details.cost_per_client_cents', 23667)
        ->assertJsonPath('modules.0.tasks.2.outcome', 'pilot_found')
        ->assertJsonPath('modules.0.tasks.2.back_clicks', 1);

    Livewire::test(Results::class)->call('closeSession')->assertRedirect('/');
    expect(session('safestart'))->toBeNull();
});

it('validates calculator inputs and accepts zero cases', function () {
    Livewire::test(OrganisationSide::class)
        ->set('sessionCode', 'O4')->call('start')->call('openCalculator')
        ->call('calculate')->assertHasErrors(['cases' => 'required', 'packageShare' => 'required'])
        ->set('cases', '-1')->set('packageShare', '101')
        ->call('calculate')->assertHasErrors(['cases' => 'between', 'packageShare' => 'between'])
        ->set('cases', '10.5')->set('packageShare', '25.5')
        ->call('calculate')->assertHasErrors(['cases' => 'integer', 'packageShare' => 'integer'])
        ->set('cases', '10001')->set('packageShare', '25')
        ->call('calculate')->assertHasErrors(['cases' => 'between'])
        ->set('cases', '0')->set('packageShare', '100')
        ->call('calculate')->assertHasNoErrors()
        ->assertSet('estimate.packages', 0)
        ->assertSet('estimate.annual_cost_eur', 1800)
        ->assertSet('estimate.cost_per_client_cents', null)
        ->assertSee('Niet beschikbaar bij nul dossiers');
});

it('requires a current estimate and ignores actions on the wrong screen', function () {
    Livewire::test(OrganisationSide::class)
        ->call('requestPilot')->call('finishModule')->assertNoRedirect()->assertSet('screen', 'intro')
        ->set('sessionCode', 'O4')->call('start')
        ->call('openPilot')->assertSet('screen', 'subscription')
        ->call('openCalculator')->call('openPilot')->assertSet('screen', 'calculator')
        ->set('cases', '20')->set('packageShare', '25')->call('calculate')
        ->assertSee('€ 177,50')
        ->set('cases', '40')->call('openPilot')
        ->assertSet('screen', 'calculator')->assertSet('estimate', null)
        ->assertSee('Bereken de raming opnieuw om je aangepaste cijfers te gebruiken.')
        ->call('calculate')->assertSet('estimate.packages', 10)
        ->call('openPilot')->call('finishModule')->assertNoRedirect()->assertSet('screen', 'pilot');

    Livewire::test(OrganisationSide::class)
        ->assertSet('screen', 'pilot')
        ->assertSet('estimate.packages', 10)
        ->call('requestPilot')->call('finishModule')->assertRedirect('/results');
});

it('has the same Dutch and English translation keys', function () {
    $dutch = require lang_path('nl/organisation.php');
    $english = require lang_path('en/organisation.php');

    expect(array_keys(Arr::dot($dutch)))->toBe(array_keys(Arr::dot($english)));
});
