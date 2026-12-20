<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>UI</title>
    <x-ui::style :deferFont="false" />
</head>
<body>
    <x-ui::layout>
        <x-slot:menu>
            @include('nav-menu')
        </x-slot>

        <x-slot:menu-basement>
            @include('basement-menu')
        </x-slot>

        <x-slot:bottom-menu>
            @include('bottom-menu')
        </x-slot:bottom-menu>

        @yield('content')

    </x-ui::layout>

    <x-ui::svgs :defer="true" />
    <x-ui::script :defer="true"  />

    <script defer src="{{ asset('dom-helpers.min.js?v=2') }}"></script>

    @yield('scripts')
</body>
</html>