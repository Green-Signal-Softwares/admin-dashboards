<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Editar Dashboard
        </h2>
    </x-slot>

<div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Editar Dashboard</h1>
            <p class="mt-1 text-sm text-slate-600">Atualize as configuracoes de exibicao.</p>
        </div>
        <a href="{{ route('dashboards.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">Voltar</a>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('dashboards.update', $dashboard) }}" method="POST" class="space-y-6 rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
        @csrf
        @method('PUT')

        <div>
            <label for="nome" class="mb-2 block text-sm font-semibold text-slate-800">Nome</label>
            <input type="text" id="nome" name="nome" value="{{ old('nome', $dashboard->nome) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-900 outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200">
        </div>

        <div>
            <label for="link" class="mb-2 block text-sm font-semibold text-slate-800">Link</label>
            <input type="url" id="link" name="link" value="{{ old('link', $dashboard->link) }}" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-900 outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200">
        </div>

        <div>
            <label for="tempo" class="mb-2 block text-sm font-semibold text-slate-800">Tempo (segundos)</label>
            <input type="number" id="tempo" name="tempo" value="{{ old('tempo', $dashboard->tempo) }}" min="1" required class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-slate-900 outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200">
        </div>

        <label class="inline-flex items-center gap-3">
            <input type="checkbox" name="ativo" value="1" {{ old('ativo', $dashboard->ativo) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-400">
            <span class="text-sm font-medium text-slate-800">Ativo</span>
        </label>

        <div class="flex justify-end gap-3">
            <button type="submit" class="inline-flex items-center rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-slate-700">
                Atualizar Dashboard
            </button>
        </div>
    </form>
</div>
</x-app-layout>
