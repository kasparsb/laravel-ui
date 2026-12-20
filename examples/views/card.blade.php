@inject('helpers', 'Kasparsb\Ui\Helpers')

@extends('layout')

@section('content')

<x-ui::page>

    <x-ui::card>
        <x-slot:title>Default card</x-slot:title>
        <x-slot:title-description>Default description for card title</x-slot:title-description>

        Card content

    </x-ui::card>

    <x-ui::card class="compact">
        <x-slot:title>Compact card</x-slot:title>
        <x-slot:title-description>Default description for compact card title</x-slot:title-description>

        Card content

    </x-ui::card>

    <x-ui::card class="p-2">
        <x-slot:title>Card with custom padding p-2</x-slot:title>
        <x-slot:title-description>Default description for card title</x-slot:title-description>

        Card content

    </x-ui::card>

    <x-ui::card class="compact p-2">
        <x-slot:title>Compact card with custom padding p-2</x-slot:title>
        <x-slot:title-description>Default description for card title</x-slot:title-description>

        Card content

    </x-ui::card>

    <x-ui::card class="px-8">
        <x-slot:title>Card with custom padding px-8</x-slot:title>
        <x-slot:title-description>Default description for card title</x-slot:title-description>

        Card content

    </x-ui::card>

    <x-ui::card class="py-8">
        <x-slot:title>Card with custom padding py-8</x-slot:title>
        <x-slot:title-description>Default description for card title</x-slot:title-description>

        Card content

    </x-ui::card>

    <x-ui::card class="px-4 py-8">
        <x-slot:title>Card with custom padding px-4 py-8</x-slot:title>
        <x-slot:title-description>Default description for card title</x-slot:title-description>

        Card content

    </x-ui::card>

</x-ui::page>
@endsection