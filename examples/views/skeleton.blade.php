@inject('helpers', 'Kasparsb\Ui\Helpers')

@extends('layout')

@section('content')

<x-ui::page>

    <x-ui::v-stack>
        <x-ui::title class="t-3.5">Skeleton line</x-ui::title>
        <div class="skeleton-line"></div>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-3.5">Title default</x-ui::title>
        <x-ui::h-stack>
            <x-ui::title class="">Title without skeleton</x-ui::title>
            <x-ui::title class="skeleton">Title as skeleton</x-ui::title>
        </x-ui::h-stack>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-3.5">Skeleton text line</x-ui::title>
        <x-ui::h-stack>
            <div class="skeleton-text w-72 t-8"></div>
            <div class="skeleton-text w-72 t-3.5"></div>
            <div class="skeleton-text w-72"></div>
        </x-ui::h-stack>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-3.5">Title 3.5</x-ui::title>
        <x-ui::h-stack>
            <x-ui::title class="t-3.5">Title without skeleton</x-ui::title>
            <div class="skeleton-text t-3.5 w-72"></div>
        </x-ui::h-stack>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-3.5">Title default, multiline</x-ui::title>
        <x-ui::h-stack>
            <x-ui::title class="w-72">Title without skeleton multi line</x-ui::title>
            <div class="skeleton-text t-8 w-72"></div>
        </x-ui::h-stack>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-3.5">Title skeleton with skeleton-line</x-ui::title>
        <x-ui::h-stack>
            <x-ui::title class="t-3.5">Title without skeleton</x-ui::title>
            <div class="skeleton-text t-3.5 w-72"></div>
        </x-ui::h-stack>
    </x-ui::v-stack>

</x-ui::page>
@endsection