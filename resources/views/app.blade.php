<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <script>
            (function () {
                var preference = 'system';

                try {
                    var stored = window.localStorage.getItem('theme');

                    if (
                        stored === 'light' ||
                        stored === 'dark' ||
                        stored === 'system'
                    ) {
                        preference = stored;
                    }
                } catch (error) {}

                var isDark =
                    preference === 'dark' ||
                    (preference === 'system' &&
                        window.matchMedia('(prefers-color-scheme: dark)')
                            .matches);

                document.documentElement.dataset.theme = isDark
                    ? 'dark'
                    : 'light';
                document.documentElement.classList.toggle('dark', isDark);
            })();
        </script>

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
        <x-inertia::head>
            <title>{{ config('app.name', 'Laravel') }}</title>
        </x-inertia::head>
    </head>
    <body class="font-sans antialiased">
        <x-inertia::app />
    </body>
</html>
