<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'FitTermin') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100 text-gray-900">
        <div class="min-h-screen flex flex-col items-center justify-center px-6 text-center">
            <x-application-logo class="w-16 h-16 fill-current text-indigo-600" />
            <h1 class="mt-4 text-3xl font-bold">FitTermin</h1>
            <p class="mt-2 max-w-md text-gray-600">
                Rezervacija mesta na grupnim treninzima u teretani – pregledajte raspored,
                rezervišite mesto i otkažite kada vam se planovi promene.
            </p>
            <div class="mt-6 flex gap-3">
                <a href="{{ route('login') }}"><x-primary-button type="button">Prijava</x-primary-button></a>
                <a href="{{ route('register') }}"><x-secondary-button type="button">Registracija</x-secondary-button></a>
            </div>
        </div>
    </body>
</html>
