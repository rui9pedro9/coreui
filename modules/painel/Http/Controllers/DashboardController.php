<?php

namespace Modules\painel\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Encomenda;
use App\Models\Entrega;
use App\Models\Producao;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'encomendas_abertas' => Encomenda::whereNotIn('estado', ['Entregue', 'Cancelada'])->count(),
            'producao_ativa' => Producao::whereIn('estado', ['Em curso', 'Agendada'])->count(),
            'entregas_semana' => Entrega::whereBetween('data_envio', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count(),
        ];

        $encomendas = Encomenda::with('cliente')
            ->latest()
            ->take(8)
            ->get();

        return view('painel::index', compact('stats', 'encomendas'));
    }
}
