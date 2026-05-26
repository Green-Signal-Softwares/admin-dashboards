<?php

namespace App\Http\Controllers;

use App\Models\Dashboard;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $dashboards = Dashboard::query()->latest()->get();
        $ativosCount = Dashboard::query()->where('ativo', true)->count();

        return view('dashboards.index', [
            'dashboards' => $dashboards,
            'ativosCount' => $ativosCount,
        ]);
    }

    public function create()
    {
        return view('dashboards.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'link' => ['required', 'url', 'max:2048'],
            'tempo' => ['required', 'integer', 'min:1'],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $data['ativo'] = $request->boolean('ativo');

        Dashboard::create($data);

        return redirect()->route('dashboards.index')->with('success', 'Dashboard criado com sucesso.');
    }

    public function edit(Dashboard $dashboard)
    {
        return view('dashboards.edit', [
            'dashboard' => $dashboard,
        ]);
    }

    public function update(Request $request, Dashboard $dashboard)
    {
        $data = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'link' => ['required', 'url', 'max:2048'],
            'tempo' => ['required', 'integer', 'min:1'],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $data['ativo'] = $request->boolean('ativo');

        $dashboard->update($data);

        return redirect()->route('dashboards.index')->with('success', 'Dashboard atualizado com sucesso.');
    }

    public function destroy(Dashboard $dashboard)
    {
        $dashboard->delete();

        return redirect()->route('dashboards.index')->with('success', 'Dashboard removido com sucesso.');
    }
}
