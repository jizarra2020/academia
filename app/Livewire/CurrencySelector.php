<?php

namespace App\Livewire;

use App\Models\Setting;
use App\Support\CurrencyManager;
use Livewire\Component;

class CurrencySelector extends Component
{
    public string $selectedCurrency = '';

    public function mount(): void
    {
        $this->selectedCurrency = CurrencyManager::activeCurrency();
    }

    public function updatedSelectedCurrency(string $currency): void
    {
        $resolvedCurrency = strtoupper(trim($currency));

        if (! CurrencyManager::isSupported($resolvedCurrency)) {
            $this->selectedCurrency = CurrencyManager::activeCurrency();

            return;
        }

        session(['selected_currency' => $resolvedCurrency]);

        $this->selectedCurrency = $resolvedCurrency;

        $this->dispatch('currency-updated');
    }

    public function selectCurrency(string $currency): void
    {
        $this->updatedSelectedCurrency($currency);
    }

    public function getCurrenciesProperty(): array
    {
        return CurrencyManager::availableCurrencies()->all();
    }

    public function getCurrencyOptionsProperty(): array
    {
        return collect($this->currencies)
            ->map(function (array $currency): array {
                $code = strtoupper((string) ($currency['code'] ?? ''));

                return [
                    'code' => $code,
                    'name' => (string) ($currency['name'] ?? $code),
                    'symbol' => (string) ($currency['symbol'] ?? ''),
                    'icon_url' => $currency['icon_url'] ?? null,
                ];
            })
            ->values()
            ->all();
    }

    public function getSelectedCurrencyMetaProperty(): array
    {
        return collect($this->currencyOptions)
            ->firstWhere('code', $this->selectedCurrency)
            ?? [
                'code' => $this->selectedCurrency,
                'name' => $this->selectedCurrency,
                'symbol' => '',
                'icon_url' => null,
            ];
    }

    public function getShouldRenderProperty(): bool
    {
        return (bool) Setting::get('multicurrency_enabled', false)
            && count($this->currencies) > 1;
    }

    public function render()
    {
        return view('livewire.currency-selector');
    }
}
