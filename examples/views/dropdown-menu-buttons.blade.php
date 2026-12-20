@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">

    @include('parts.test-dropdown-menu-cases-menu', ['selected' => 'dropdown-menu-buttons'])

    <x-ui::v-stack class="h-left">
        <p class="t-4">Menu item link with link from trigger button</b></p>
        <x-ui::button-secondary
            menu="menu1"
            data-link-for-menu-item="https://webit.lv"
            >Open menu</x-ui::button-secondary>
    </x-ui::v-stack>

    <x-ui::dropdown-menu
        name="menu1">
        <x-ui::menu-item
            as="link"
            link-source="data-link-for-menu-item"
            >
            <x-slot:prefix>
                <x-tabler-edit />
            </x-slot:prefix>
            Open link
        </x-ui::menu-item>
    </x-ui::dropdown-menu>

</x-ui::page>
@endsection

@section('scripts')

@endsection