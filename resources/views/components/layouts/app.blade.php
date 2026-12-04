
@props(['title'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} | Lending Demo</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="min-h-screen bg-white font-sans text-gray-900 antialiased">

        <header class="border-b border-gray-300 bg-white">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-8">

                <span class="text-lg font-semibold tracking-tight text-gray-900">
                    Lending Demo
                </span>

                <nav aria-label="Main navigation" class="flex gap-2">

                    <a href="{{ route('debtors.index') }}"
                        @if (request()->routeIs('debtors.index')) aria-current="page" @endif
                        class="px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-100 aria-[current=page]:border-b-2 aria-[current=page]:border-gray-900">
                        Debtors
                    </a>

                    <a href="{{ route('loans.index') }}"
                        @if (request()->routeIs('loans.*')) aria-current="page" @endif
                        class="px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-100 aria-[current=page]:border-b-2 aria-[current=page]:border-gray-900">
                        Loans
                    </a>

                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-8 sm:px-8 sm:py-12">
            {{ $slot }}
        </main>

    </body>
</html>
