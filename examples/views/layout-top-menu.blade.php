<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UI Layout top menu</title>
    <x-ui::style />
</head>
<body>

    <x-ui::layout-top-menu>

        <x-slot:menu
            class="v-center h-space-between"
            >

            <div>Lui</div>
            <x-ui::nav-menu
                selected="first"
                class="nav-menu-horizontal menu-item-background">
                <x-ui::menu-item name="first">
                    <x-slot:prefix>
                        <x-tabler-trash />
                    </x-slot:prefix>
                    First
                </x-ui::menu-item>
                <x-ui::menu-item name="second">
                    <x-slot:prefix>
                        <x-tabler-bone />
                    </x-slot:prefix>
                </x-ui::menu-item>
                <x-ui::menu-item name="apple">
                    <x-slot:prefix>
                        <x-tabler-apple />
                    </x-slot:prefix>
                </x-ui::menu-item>
            </x-ui::nav-menu>

        </x-slot>

        <x-slot:content class="mt-0 mw-full">
            @yield('content')
        </x-slot:content>

    </x-ui::layout>

    <x-ui::svgs />
    <x-ui::script />

    <script src="{{ asset('dom-helpers.min.js') }}"></script>

    @yield('scripts')
</body>
</html>