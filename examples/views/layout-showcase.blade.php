<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UI</title>
    <x-ui::style />
</head>
<body>

    <x-ui::page class="v-top h-center">
        @yield('content')
    </x-ui::page>

    <x-ui::svgs />
    <x-ui::script />

    <script src="{{ asset('dom-helpers.min.js') }}"></script>

    @yield('scripts')
</body>
</html>