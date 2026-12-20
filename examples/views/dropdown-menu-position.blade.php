@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">

    @include('parts.test-dropdown-menu-cases-menu', ['selected' => 'dropdown-menu-position'])

    <div class="bg-c-green-100 p-4" data-position-at-me>This is element to position menu at</div>

    <x-ui::v-stack class="h-left">
        <p class="t-4">Position at any element</p>
        <x-ui::button-secondary
            menu-position-at="[data-position-at-me]"
            menu="menu1"
            menu-show="onclick"
            menu-hide="onclick:outside"
            >Menu</x-ui::button-secondary>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <p class="t-4">Default position, menu-position-at-dir="left bottom" menu-position-dir="right bottom"</b></p>
        <x-ui::button-secondary
            menu="menu1"
            menu-show="onclick"
            menu-hide="onclick:outside"
            >Menu</x-ui::button-secondary>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <p class="t-4">On button, menu-position-at-dir="right bottom" menu-position-dir=""</b></p>
        <x-ui::button-secondary
            menu="menu1"
            menu-show="onclick"
            menu-hide="onclick:outside"

            menu-position-at-dir="right bottom"

            >Menu</x-ui::button-secondary>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <p class="t-4">On button, menu-position-at-dir="right top" menu-position-dir=""</b></p>
        <x-ui::button-secondary
            menu="menu1"
            menu-show="onclick"
            menu-hide="onclick:outside"

            menu-position-at-dir="right top"

            >Menu</x-ui::button-secondary>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <p class="t-4">On button, menu-position-at-dir="left top" menu-position-dir=""</b></p>
        <x-ui::button-secondary
            menu="menu1"
            menu-show="onclick"
            menu-hide="onclick:outside"

            menu-position-at-dir="left top"

            >Menu</x-ui::button-secondary>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <p class="t-4">On Dropdown menu, position-at-dir="left top" position-dir=""</b></p>
        <x-ui::button-secondary
            menu="menu2"
            menu-show="onclick"
            menu-hide="onclick:outside"
            >Menu</x-ui::button-secondary>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <p class="t-4">On Dropdown menu, position-at-dir="right top" position-dir=""</b></p>
        <x-ui::button-secondary
            menu="menu3"
            menu-show="onclick"
            menu-hide="onclick:outside"
            >Menu</x-ui::button-secondary>
    </x-ui::v-stack>





    <x-ui::dropdown-menu
        name="menu1"
        class="has-icons"
        menu-position-at-dir="left bottom"
        >
        <x-ui::menu-item menu="menu7">
            <x-slot:prefix>
                <x-tabler-edit />
            </x-slot:prefix>
            Edit
        </x-ui::menu-item>
        <x-ui::menu-item>
            <x-slot:prefix>
                <x-tabler-eye />
            </x-slot:prefix>
            View
        </x-ui::menu-item>
        <x-ui::delimiter dir="horizontal" />
        <x-ui::menu-item class="danger">Delete</x-ui::menu-item>
    </x-ui::dropdown-menu>

    <x-ui::dropdown-menu
        name="menu2"
        class="has-icons"
        position-at-dir="left top"
        >
        <x-ui::menu-item menu="menu7">
            <x-slot:prefix>
                <x-tabler-edit />
            </x-slot:prefix>
            Edit
        </x-ui::menu-item>
        <x-ui::menu-item>
            <x-slot:prefix>
                <x-tabler-eye />
            </x-slot:prefix>
            View
        </x-ui::menu-item>
        <x-ui::delimiter dir="horizontal" />
        <x-ui::menu-item class="danger">Delete</x-ui::menu-item>
    </x-ui::dropdown-menu>

    <x-ui::dropdown-menu
        name="menu3"
        class="has-icons"
        position-at-dir="right top"
        position-dir="right top"
        >
        <x-ui::menu-item menu="menu7">
            <x-slot:prefix>
                <x-tabler-edit />
            </x-slot:prefix>
            Edit
        </x-ui::menu-item>
        <x-ui::menu-item>
            <x-slot:prefix>
                <x-tabler-eye />
            </x-slot:prefix>
            View
        </x-ui::menu-item>
        <x-ui::delimiter dir="horizontal" />
        <x-ui::menu-item class="danger">Delete</x-ui::menu-item>
    </x-ui::dropdown-menu>

</x-ui::page>
@endsection

@section('scripts')

@endsection