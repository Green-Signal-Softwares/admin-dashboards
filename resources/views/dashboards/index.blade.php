<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Dashboards
        </h2>
    </x-slot>

<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-8 overflow-hidden rounded-3xl border border-slate-200 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 p-8 text-white shadow-2xl shadow-slate-900/20">
        <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.18em] text-slate-300">Painel de Sinalizacao</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">Dashboards</h1>
                <p class="mt-2 text-slate-300">Controle os links exibidos no app Android TV.</p>
            </div>
            <div class="rounded-2xl bg-white/10 px-6 py-4 backdrop-blur">
                <p class="text-xs uppercase tracking-[0.22em] text-slate-300">Ativos</p>
                <p class="mt-1 text-4xl font-semibold">{{ $ativosCount }}</p>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-xl font-semibold tracking-tight text-slate-900">Lista de Dashboards</h2>
        <a href="{{ route('dashboards.create') }}" class="inline-flex items-center rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-slate-700">
            Adicionar Novo Dashboard
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Nome</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Link</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Tempo (segundos)</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Acoes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($dashboards as $dashboard)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $dashboard->nome }}</td>
                            <td class="px-6 py-4 text-sm text-slate-700">
                                <a href="{{ $dashboard->link }}" target="_blank" class="line-clamp-1 text-blue-600 hover:text-blue-700 hover:underline">{{ $dashboard->link }}</a>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-700">{{ $dashboard->tempo }}</td>
                            <td class="px-6 py-4">
                                @if ($dashboard->ativo)
                                    <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Ativo</span>
                                @else
                                    <span class="inline-flex rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700">Inativo</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right text-sm">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('dashboards.edit', $dashboard) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 font-medium text-slate-700 transition hover:border-slate-400 hover:bg-slate-50">Editar</a>
                                    <form action="{{ route('dashboards.destroy', $dashboard) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este dashboard?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-rose-300 px-3 py-1.5 font-medium text-rose-700 transition hover:bg-rose-50">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">Nenhum dashboard cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</x-app-layout>
