@extends('layout')

@section('content')
<x-ui::page class="scroll-beyond">

    <x-ui::avatar :src="asset('images/unnamed.webp')">
        <x-ui::title class="t-4">Master flowmaster</x-ui::title>
    </x-ui::avatar>

    <x-ui::avatar class="rounded-square" :src="asset('images/unnamed.webp')">
        <x-ui::title class="t-4">Master flowmaster</x-ui::title>
    </x-ui::avatar>

    <x-ui::avatar class="rounded-square-md" :src="asset('images/unnamed.webp')">
        <x-ui::title class="t-4">Master flowmaster</x-ui::title>
    </x-ui::avatar>

    <x-ui::avatar class="rounded-square-lg" :src="asset('images/unnamed.webp')">
        <x-ui::title class="t-4">Master flowmaster</x-ui::title>
    </x-ui::avatar>

    <x-ui::avatar :src="asset('images/unnamed.webp')" class="w-112">
        <x-ui::title class="t-4">Master flowmaster</x-ui::title>
        <x-slot:actions>
            <x-ui::button-ghost class="icon compact">
                <x-tabler-dots />
            </x-ui::button-ghost>
        </x-slot>
    </x-ui::avatar>

    <x-ui::avatar :src="asset('images/unnamed.webp')" class="w-112">
        <x-ui::title class="t-4">Master flowmaster</x-ui::title>
        <x-ui::title-description>Visu zina neko nedara</x-ui::title-description>
        <x-slot:actions>
            <x-ui::button-ghost class="icon compact">
                <x-tabler-dots />
            </x-ui::button-ghost>
        </x-slot>
    </x-ui::avatar>

    <x-ui::card class="w-112 compact">
        <x-ui::avatar :src="asset('images/unnamed.webp')">
            <x-ui::title class="t-4">Master flowmaster</x-ui::title>
            <x-ui::title-description>Visu zina neko nedara</x-ui::title-description>
            <x-slot:actions>
                <x-ui::button-ghost class="icon compact">
                    <x-tabler-dots />
                </x-ui::button-ghost>
            </x-slot>
        </x-ui::avatar>
    </x-ui::card>

    <x-ui::card class="w-112 compact">
        <x-ui::avatar :src="asset('images/unnamed.webp')">

            <div>
                <span class="t-3.5 fw-b">Master flowmaster</span>
                <span class="t-3.5 c-muted">@@picaflow</span>
            </div>
            <div class="t-4 mt-1">
                New Laravel 11 applications now ship with a freshly designed, minimal default exception page when your application is in debug mode.
                If you would like to use the maintained "Ignition" exception page, you can just run "composer install spatie/ignition". 👍
            </div>


            <x-slot:actions>
                <x-ui::button-ghost class="icon compact">
                    <x-tabler-dots />
                </x-ui::button-ghost>
            </x-slot>
        </x-ui::avatar>
    </x-ui::card>

    <x-ui::avatar :src="asset('images/unnamed.webp')" class="s-12">
        <x-ui::title class="t-4">Master flowmaster</x-ui::title>
    </x-ui::avatar>

    <x-ui::avatar :src="asset('images/unnamed.webp')" class="s-4">
        <x-ui::title class="t-4">Master flowmaster</x-ui::title>
    </x-ui::avatar>

    <x-ui::avatar :src="asset('images/unnamed.webp')">
        <x-ui::title class="t-4">Master flowmaster</x-ui::title>
        <x-ui::title-description class="t-4">Visu zina neko nedara</x-ui::title-description>
    </x-ui::avatar>

    <x-ui::avatar :src="asset('images/unnamed.webp')">
        <div class="col-items">
            <div>
                <x-ui::title class="t-4">Master flowmaster</x-ui::title>
                <x-ui::title-description class="t-4">Visu zina neko nedara</x-ui::title-description>
            </div>
            <div>
                asdasd<br />
                asdasd<br />
                asdasd<br />asdasd<br />
                asdasd<br />
                asdasd<br />
                asdasd
            </div>
        </div>
    </x-ui::avatar>

    <x-ui::avatar :src="asset('images/unnamed.webp')">
    New Laravel 11 applications now ship with a freshly designed, minimal default exception page when your application is in debug mode.
    If you would like to use the maintained "Ignition" exception page, you can just run "composer install spatie/ignition". 👍
    </x-ui::avatar>

    <x-ui::card class="compact">
        <x-ui::avatar :src="asset('images/unnamed.webp')">
        New Laravel 11 applications now ship with a freshly designed, minimal default exception page when your application is in debug mode.
        If you would like to use the maintained "Ignition" exception page, you can just run "composer install spatie/ignition". 👍
        </x-ui::avatar>
    </x-ui::card>

    <x-ui::card class="compact">
        <x-ui::avatar :src="asset('images/unnamed.webp')">
            <div class="col-items">
                <div>
                    <x-ui::title class="t-4">Master flowmaster</x-ui::title>
                    <x-ui::title-description class="t-4">Visu zina neko nedara</x-ui::title-description>
                </div>
                New Laravel 11 applications now ship with a freshly designed, minimal default exception page when your application is in debug mode.
                If you would like to use the maintained "Ignition" exception page, you can just run "composer install spatie/ignition". 👍
            </div>
        </x-ui::avatar>
    </x-ui::card>

    <x-ui::card class="compact">
        <x-ui::avatar :src="asset('images/unnamed.webp')">
            <div class="col-items">
                <div>
                    <x-ui::title class="t-4">Master flowmaster</x-ui::title>
                    <x-ui::title-description class="t-4">Visu zina neko nedara</x-ui::title-description>
                </div>
                New Laravel 11 applications now ship with a freshly designed, minimal default exception page when your application is in debug mode.
                If you would like to use the maintained "Ignition" exception page, you can just run "composer install spatie/ignition". 👍
            </div>


            <x-slot:actions>
                <x-ui::button-ghost class="icon">
                    <x-tabler-dots />
                </x-ui::button-ghost>
            </x-slot>
        </x-ui::avatar>
    </x-ui::card>

</x-ui::page>
@endsection