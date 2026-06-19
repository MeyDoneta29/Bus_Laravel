<?php

namespace App\Livewire;

use App\Models\Facture;
use App\Models\Paiement;
use Carbon\Carbon;
use Livewire\Component;

class FinanceChartComponent extends Component
{
    public $chartData = [];

    // This will be called by wire:init
    public function loadChartData()
    {
        $tickets = Facture::selectRaw('MONTH(date_facture) as month, SUM(montant) as total')
            ->where('date_facture', '>=', Carbon::now()->subYear())
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get()
            ->pluck('total', 'month');

        $subscriptions = Paiement::selectRaw('MONTH(date_paiement) as month, SUM(montant_paye) as total')
            ->where('date_paiement', '>=', Carbon::now()->subYear())
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get()
            ->pluck('total', 'month');

        $labels = [];
        $ticketData = [];
        $subscriptionData = [];

        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthKey = $month->month;
            $labels[] = $month->format('M Y');
            $ticketData[] = $tickets->get($monthKey, 0);
            $subscriptionData[] = $subscriptions->get($monthKey, 0);
        }

        $chartData = [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Ventes de tickets',
                    'data' => $ticketData,
                    'backgroundColor' => 'rgba(54, 162, 235, 0.5)',
                    'borderColor' => 'rgba(54, 162, 235, 1)',
                    'borderWidth' => 1,
                ],
                [
                    'label' => 'Paiements d\'abonnements',
                    'data' => $subscriptionData,
                    'backgroundColor' => 'rgba(255, 99, 132, 0.5)',
                    'borderColor' => 'rgba(255, 99, 132, 1)',
                    'borderWidth' => 1,
                ],
            ],
        ];

        $this->dispatch('update-chart', data: $chartData);
    }



    public function render()
    {
        return view('livewire.finance-chart-component');
    }
}
