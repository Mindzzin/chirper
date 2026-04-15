<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Chirper') }}</title>
        <link rel="icon" type="image/svg+xml" href="/favicon.svg">

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-950 text-slate-100">
        <header class="w-full border-b border-slate-800">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-5">
                <div class="flex items-center gap-3">
                    <x-application-logo class="h-10 w-10 text-orange-400" />
                    <span class="text-lg font-semibold">Chirper Brasil</span>
                </div>
                @if (Route::has('login'))
                    <nav class="flex items-center gap-3 text-sm">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="rounded-md border border-slate-700 px-4 py-2 hover:bg-slate-800">
                                Painel
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-md border border-slate-700 px-4 py-2 hover:bg-slate-800">
                                Entrar
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="rounded-md bg-orange-500 px-4 py-2 font-semibold text-slate-950 hover:bg-orange-400">
                                    Cadastrar
                                </a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </div>
        </header>

        <main class="mx-auto flex max-w-6xl flex-col items-start gap-8 px-6 py-16">
            <h1 class="text-4xl font-bold leading-tight">Publique ideias em tempo real.</h1>
            <p class="max-w-2xl text-slate-300">
                O Chirper agora tem visual escuro como tema único, com identidade renovada e interface em português do Brasil.
            </p>
            <div class="flex gap-3">
                <a href="{{ route('register') }}" class="rounded-md bg-orange-500 px-5 py-2.5 font-semibold text-slate-950 hover:bg-orange-400">Criar conta</a>
                <a href="{{ route('login') }}" class="rounded-md border border-slate-700 px-5 py-2.5 hover:bg-slate-800">Já tenho conta</a>
            </div>
        </main>
    </body>
</html>
