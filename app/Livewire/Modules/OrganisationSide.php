<?php

namespace App\Livewire\Modules;

use Illuminate\Support\Facades\App;
use Illuminate\View\View;
use Livewire\Attributes\Locked;

class OrganisationSide extends Module
{
    private const SUBSCRIPTION = 'subscription';

    private const CALCULATOR = 'calculator';

    private const PILOT = 'pilot';

    #[Locked]
    public string $activeTask = self::SUBSCRIPTION;

    #[Locked]
    public ?array $estimate = null;

    public mixed $cases = '';

    public mixed $packageShare = '';

    public static function key(): string
    {
        return 'organisation';
    }

    public static function tasks(): array
    {
        return [self::SUBSCRIPTION, self::CALCULATOR, self::PILOT];
    }

    public static function outcomes(): array
    {
        return ['reviewed' => 'good', 'calculated' => 'good', 'pilot_found' => 'good'];
    }

    public static function taskDetail(array $task): ?string
    {
        $estimate = $task['details'] ?? [];

        if (! isset($estimate['annual_cost_eur'])) {
            return null;
        }

        return __('organisation.calculator.result_detail', [
            'cases' => $estimate['cases'],
            'share' => $estimate['package_share'],
            'packages' => $estimate['packages'],
            'total' => self::euro($estimate['annual_cost_eur']),
        ]);
    }

    public function mount(): void
    {
        parent::mount();

        if ($this->estimate !== null) {
            $this->cases = $this->estimate['cases'];
            $this->packageShare = $this->estimate['package_share'];
        }
    }

    protected function remember(): array
    {
        return ['activeTask', 'estimate'];
    }

    protected function freshState(): void
    {
        $this->activeTask = self::SUBSCRIPTION;
        $this->estimate = null;
        $this->cases = '';
        $this->packageShare = '';
    }

    protected function afterIntro(): void
    {
        $this->startTask(self::SUBSCRIPTION);
        $this->enterScreen(self::SUBSCRIPTION, self::SUBSCRIPTION);
    }

    public function openCalculator(): void
    {
        if ($this->screen !== self::SUBSCRIPTION) {
            return;
        }

        if ($this->activeTask === self::SUBSCRIPTION) {
            $this->finishTask(self::SUBSCRIPTION, 'reviewed');
            $this->activeTask = self::CALCULATOR;
            $this->startTask(self::CALCULATOR);
        }

        $this->enterScreen(self::CALCULATOR, $this->activeTask);
    }

    public function calculate(): void
    {
        if ($this->screen !== self::CALCULATOR || $this->activeTask !== self::CALCULATOR) {
            return;
        }

        $this->estimate = null;
        $this->resetValidation();
        [$cases, $share] = $this->validateInputs();

        // Budget for a whole package whenever forecast demand is fractional.
        $packages = intdiv($cases * $share + 99, 100);
        $subscription = config('safestart.organisation.subscription_eur');
        $packageCost = $packages * config('safestart.organisation.package_eur');
        $annualCost = $subscription + $packageCost;

        $this->estimate = [
            'cases' => $cases,
            'package_share' => $share,
            'packages' => $packages,
            'subscription_eur' => $subscription,
            'package_cost_eur' => $packageCost,
            'annual_cost_eur' => $annualCost,
            'cost_per_client_cents' => $cases === 0 ? null : (int) round($annualCost * 100 / $cases),
        ];
    }

    public function openPilot(): void
    {
        if ($this->screen !== self::CALCULATOR || $this->estimate === null) {
            return;
        }

        if ($this->activeTask === self::CALCULATOR) {
            [$cases, $share] = $this->validateInputs();

            if ($this->estimate['cases'] !== $cases || $this->estimate['package_share'] !== $share) {
                $this->estimate = null;
                $this->addError('estimate', __('organisation.calculator.recalculate_error'));

                return;
            }

            $this->record(self::CALCULATOR, $this->estimate);
            $this->finishTask(self::CALCULATOR, 'calculated');
            $this->activeTask = self::PILOT;
            $this->startTask(self::PILOT);
        }

        $this->enterScreen(self::PILOT, self::PILOT);
    }

    public function back(): void
    {
        $previous = match ($this->screen) {
            self::CALCULATOR => self::SUBSCRIPTION,
            self::PILOT => self::CALCULATOR,
            default => null,
        };

        if ($previous === null || $this->pilotConfirmed()) {
            return;
        }

        $this->resetValidation();
        $this->countBack($this->activeTask);
        $this->enterScreen($previous, $this->activeTask);
    }

    public function requestPilot(): void
    {
        if ($this->screen === self::PILOT && ! $this->pilotConfirmed()) {
            $this->finishTask(self::PILOT, 'pilot_found');
        }
    }

    public function finishModule(): void
    {
        if ($this->screen === self::PILOT && $this->pilotConfirmed()) {
            $this->finish();
        }
    }

    protected function renderScreen(): View
    {
        $steps = [];
        $screens = self::tasks();
        $current = array_search($this->screen, $screens, true);

        foreach ($screens as $index => $screen) {
            $steps[] = [
                'label' => __("organisation.steps.{$screen}"),
                'state' => $index < $current ? 'done' : ($index === $current ? 'current' : 'todo'),
            ];
        }

        $config = config('safestart.organisation');
        $dashboard = $config['dashboard'];
        $spent = $dashboard['packages_used'] * $config['package_eur'];
        $estimate = $this->estimate;

        return view('modules.organisation.page', [
            'steps' => $steps,
            'dashboard' => $dashboard,
            'subscriptionPrice' => self::euro($config['subscription_eur']),
            'packagePrice' => self::euro($config['package_eur']),
            'packageBudget' => self::euro($dashboard['package_budget_eur']),
            'spent' => self::euro($spent),
            'remaining' => self::euro($dashboard['package_budget_eur'] - $spent),
            'maxCases' => $config['max_cases'],
            'canCalculate' => $this->activeTask === self::CALCULATOR,
            'estimatePrices' => $estimate === null ? [] : [
                'subscription' => self::euro($estimate['subscription_eur']),
                'packages' => self::euro($estimate['package_cost_eur']),
                'annual' => self::euro($estimate['annual_cost_eur']),
                'perClient' => $estimate['cost_per_client_cents'] === null
                    ? __('organisation.calculator.no_client_cost')
                    : self::euro($estimate['cost_per_client_cents'] / 100, 2),
            ],
            'pilotConfirmed' => $this->pilotConfirmed(),
        ]);
    }

    private function pilotConfirmed(): bool
    {
        return $this->log()->isFinished(self::key(), self::PILOT);
    }

    private function validateInputs(): array
    {
        $maxCases = config('safestart.organisation.max_cases');
        $casesError = __('organisation.calculator.cases_error', ['max' => $maxCases]);
        $shareError = __('organisation.calculator.share_error');

        $validated = $this->validate([
            'cases' => ['bail', 'required', 'integer', "between:0,{$maxCases}", 'regex:/\A[0-9]+\z/'],
            'packageShare' => ['bail', 'required', 'integer', 'between:0,100', 'regex:/\A[0-9]+\z/'],
        ], [
            'cases.required' => $casesError,
            'cases.integer' => $casesError,
            'cases.between' => $casesError,
            'cases.regex' => $casesError,
            'packageShare.required' => $shareError,
            'packageShare.integer' => $shareError,
            'packageShare.between' => $shareError,
            'packageShare.regex' => $shareError,
        ]);

        return [(int) $validated['cases'], (int) $validated['packageShare']];
    }

    private static function euro(int|float $amount, int $decimals = 0): string
    {
        return App::isLocale('nl')
            ? '€ '.number_format($amount, $decimals, ',', '.')
            : '€'.number_format($amount, $decimals, '.', ',');
    }
}
