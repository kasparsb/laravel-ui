@extends('layout')

@section('content')


<x-ui::page class="v-top h-center">
    <x-ui::v-stack class="h-left gap-8">

        <x-ui::button-secondary
            menu="menu1"
            menuShow="onclick"
            menuPositionAtDir="right bottom"
            menuHide="">Show on click, hide auto</x-ui::button-secondary>

        <x-ui::button-secondary
            menu="menu1"
            menuShow="onclick"
            menuHide="onclick.outside">Show on click, hide onclick.outside</x-ui::button-secondary>

        <x-ui::button-secondary
            menu="menu2"
            menuShow="onclick"
            :menuHide="false">Menu dont hide</x-ui::button-secondary>

        <x-ui::button-secondary
            menu="menu1"
            menuShow="onclick"
            menuHide="onmouseout">Show on click, hide on mouseout</x-ui::button-secondary>

        <x-ui::button-secondary
            menu="menu1"
            menuShow="onhover"
            menuHide="onmouseout">Show on hover, hide on mouseout</x-ui::button-secondary>

        <x-ui::field-date />

        <x-ui::field-text />

        <x-ui::field-select :options="['viens', 'divi', 'trīs',]" value="0" />

    </x-ui::v-stack>
</x-ui::page>






<x-ui::dropdown-menu name="menu1" class="has-icons">
    <x-ui::menu-item>
        <x-slot:prefix>
            <x-tabler-edit />
        </x-slot:prefix>
        Edit
    </x-ui::menu-item>

    <div class="h-24 bg-c-blue-200 t-3.5">

        Free space

    </div>

    <x-ui::menu-item>
        <x-slot:prefix>
            <x-tabler-eye />
        </x-slot:prefix>
        View
    </x-ui::menu-item>
    <x-ui::delimiter dir="horizontal" />
    <x-ui::menu-item class="danger">Delete</x-ui::menu-item>

    <x-ui::button-secondary
        menu="menu11"
        menuShow="onclick"
        menuHide="">Open submenu</x-ui::button-secondary>
</x-ui::dropdown-menu>



<x-ui::dropdown-menu name="menu11" class="has-icons">
    <x-ui::menu-item>
        <x-slot:prefix>
            <x-tabler-edit />
        </x-slot:prefix>
        Level 2 1
    </x-ui::menu-item>

    <div class="h-24 bg-c-blue-200 t-3.5">

        Free space

    </div>

    <x-ui::menu-item>
        <x-slot:prefix>
            <x-tabler-eye />
        </x-slot:prefix>
        Level 2 2
    </x-ui::menu-item>
    <x-ui::menu-item>
        <x-slot:prefix>
            <x-tabler-eye />
        </x-slot:prefix>
        Level 2 3
    </x-ui::menu-item>

    <x-ui::button-secondary
        menu="menu111"
        menuShow="onclick"
        menuHide="">Open submenu</x-ui::button-secondary>
</x-ui::dropdown-menu>


<x-ui::dropdown-menu name="menu111" class="has-icons">
    <x-ui::menu-item>
        <x-slot:prefix>
            <x-tabler-edit />
        </x-slot:prefix>
        Level 3 1
    </x-ui::menu-item>
    <x-ui::menu-item>
        <x-slot:prefix>
            <x-tabler-eye />
        </x-slot:prefix>
        Level 3 2
    </x-ui::menu-item>
    <x-ui::menu-item>
        <x-slot:prefix>
            <x-tabler-eye />
        </x-slot:prefix>
        Level 3 3
    </x-ui::menu-item>
</x-ui::dropdown-menu>



<x-ui::dropdown-menu name="menu2">
    <x-ui::v-stack class="p-4">
        <div class="t-4">Hide menu on hideMenu button</div>
        <x-ui::button :menuHide="true">Close menu</x-ui::button>
    </x-ui::v-stack>
    <x-ui::menu-item>
        <x-slot:prefix>
            <x-tabler-edit />
        </x-slot:prefix>
        Menu item by default closes Dropdown menu
    </x-ui::menu-item>
</x-ui::dropdown-menu>

@endsection

@section('scripts')
<script>

</script>
<style>

</style>
@endsection