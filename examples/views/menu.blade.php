@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">

<x-ui::v-stack>
    <x-ui::title class="t-5">Nav menu horizontal</x-ui::title>
    <x-ui::nav-menu
        class="nav-menu-horizontal"
        selected="partners">
        <x-ui::menu-item name="invoices">
            <x-slot:prefix>
                <x-tabler-bone />
            </x-slot:prefix>
            Invoices
        </x-ui:menu-item>
        <x-ui::menu-item name="partners">
            <x-slot:prefix>
                <x-tabler-alert-circle />
            </x-slot:prefix>
            Partners
        </x-ui:menu-item>
        <x-ui::menu-item name="invoices" class="icon">
            <x-slot:prefix>
                <x-tabler-bell-up />
            </x-slot:prefix>
        </x-ui:menu-item>
    </x-ui::nav-menu>
</x-ui::v-stack>

<x-ui::v-stack>
    <x-ui::title class="t-5">Nav menu vertical</x-ui::title>
    <x-ui::nav-menu selected="partners">
        <x-ui::menu-item name="invoices">
            <x-slot:prefix>
                <x-tabler-bone />
            </x-slot:prefix>
            Invoices
        </x-ui:menu-item>
        <x-ui::menu-item name="partners">
            <x-slot:prefix>
                <x-tabler-alert-circle />
            </x-slot:prefix>
            Partners
        </x-ui:menu-item>
        <x-ui::menu-item name="invoices" class="icon">
            <x-slot:prefix>
                <x-tabler-bell-up />
            </x-slot:prefix>
        </x-ui:menu-item>
    </x-ui::nav-menu>
</x-ui::v-stack>


<x-ui::v-stack>
    <x-ui::title class="t-5">Dropdown menu</x-ui::title>
    <div
        class="dropdown-menu b-c-200"
        >
        <x-ui::menu-item name="invoices">
            <x-slot:prefix>
                <x-tabler-bone />
            </x-slot:prefix>
            Invoices
        </x-ui:menu-item>
        <x-ui::menu-item name="partners">
            <x-slot:prefix>
                <x-tabler-alert-circle />
            </x-slot:prefix>
            Partners
        </x-ui:menu-item>
        <x-ui::menu-item name="invoices" class="icon">
            <x-slot:prefix>
                <x-tabler-bell-up />
            </x-slot:prefix>
        </x-ui:menu-item>
    </div>
</x-ui::v-stack>

</x-ui::page>

@endsection