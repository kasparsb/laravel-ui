@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">

    @include('parts.test-dropdown-menu-cases-menu', ['selected' => 'dropdown-menu'])

    <x-ui::v-stack class="h-left">
        <p class="t-4">Show on click, never hide</p>
        <x-ui::button-secondary
            menu="menu1"
            menu-show="onclick"
            :menu-hide="false">Menu</x-ui::button-secondary>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <p class="t-4">Show on click, hide on mouse out</p>
        <x-ui::button-secondary menu="menu1" menuShow="onclick" menuHide="onmouseout">Menu</x-ui::button-secondary>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <p class="t-4">Show on hover, hide on mouse out</p>
        <x-ui::button-secondary menu="menu1" menuShow="onhover" menuHide="onmouseout">Menu</x-ui::button-secondary>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <p class="t-4">Show on hover, hide on outside click</p>
        <x-ui::button-secondary menu="menu1" menuShow="onhover" menuHide="onclick.outside">Menu</x-ui::button-secondary>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <p class="t-4">Show on click, hide on outside click</p>
        <x-ui::button-secondary menu="menu1" menuShow="onclick" menuHide="onclick.outside">Menu</x-ui::button-secondary>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <p class="t-4">Custom menu show on click, hide onclik.outside</p>
        <x-ui::button-secondary
            menu="menu2"
            menuShow="onclick"
            menuHide="onclick.outside"
            menuResetForm
            >
            Custom menu 1
        </x-ui::button-secondary>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <p class="t-4">Dropdown menu in dropdown menu</p>
        <x-ui::button-secondary
            menu="menu7"
            menuShow="onclick"
            menuHide="onclick.outside"
            menuResetForm
            >
            Custom menu 2
        </x-ui::button-secondary>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <p class="t-4">Dropdown menu in dropdown menu</p>
        <x-ui::button-secondary
            menu="menu8"
            menuShow="onclick"
            menuHide="onclick.outside"
            menuResetForm
            >
            Custom menu 4
        </x-ui::button-secondary>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <p class="t-4">Dropdown menu in dropdown menu</p>
        <x-ui::button-secondary
            menu="menu9"
            menuShow="onclick"
            menuHide="onclick.outside"
            menuResetForm
            >
            Custom menu 5
        </x-ui::button-secondary>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <p class="t-4">Dropdown menu on focus</p>
        <x-ui::field-text
            label="Menu input field"
            description="Focus field to open menu"
            menu="menu4"
            menuShow="onfocusin"
            menuHide="onclick.outside"
            />
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <p class="t-4">Full screen menu</p>
        <x-ui::button-secondary
            menu="fullscreen"
            menu-show="onclick"
            :menu-hide="false"
            >
            Open fullscreen
        </x-ui::button-secondary>
    </x-ui::v-stack>


    <x-ui::dropdown-menu
        name="fullscreen"
        css-position="fixed"
        position-at="viewport"
        position-at-dir="top left"
        position-dir="right bottom"
        :scroll-lock="true"
        style="width: 100vw; height: 100vh; opacity: 0.5"
        >
        asdasd
        <div class="bg-c-700 p-4 m-4">
            dfgdfgdfg
        </div>
        <x-ui::button menu-hide="_container">Close</x-ui::button>
    </x-ui::dropdown-menu>


    <x-ui::dropdown-menu name="menu1" class="has-icons">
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
        <x-ui::menu-item
            class="danger"
            as="delete"
            :link="route('sampledelete')">
            <x-slot:prefix>
                <x-tabler-trash />
            </x-slot:prefix>
            Delete
        </x-ui::menu-item>
    </x-ui::dropdown-menu>

    <x-ui::dropdown-menu name="menu2">
        <div class="menu-content">
            <x-ui::v-stack class="mt-2">
                <x-ui::title class="t-3.5 mb-3">Copy times to</x-ui::title>
                <x-ui::checkbox label="Select all" />
                <x-ui::checkbox label="Monday" />
                <x-ui::checkbox label="Thuesday" />
                <x-ui::checkbox label="Wednesday" />
                <x-ui::checkbox label="Thursday" />
                <x-ui::checkbox label="Friday" />
                <x-ui::checkbox label="Saturday" />
                <x-ui::checkbox label="Sunday" />
            </x-ui::v-stack>
        </div>
        <x-ui::delimiter dir="horizontal" />
        <div class="menu-content">
            <x-ui::h-stack>
                <x-ui::button-ghost menuHide="">Cancel</x-ui::button-ghost>
                <x-ui::button-primary loading="onclick" name="apply">Apply</x-ui::button-primary>
            </x-ui::h-stack>
        </div>
    </x-ui::dropdown-menu>

    <x-ui::dropdown-menu name="menu4">
        <div class="menu-content">
            <x-ui::v-stack>
                <x-ui::title class="t-4">Menu where other menu will be opened</x-ui::title>
                <x-ui::field-date label="Date" description="Select date" />
                <x-ui::button class="h-right">Apply</x-ui::button>
            </x-ui::v-stack>
        </div>
    </x-ui::dropdown-menu>

    <x-ui::dropdown-menu name="menu7">
        <div class="menu-content">
            <x-ui::v-stack>
                <x-ui::title class="t-4">Menu with input fields</x-ui::title>
                <x-ui::field-text label="Name" description="Your name" />
                <x-ui::field-date label="Date" description="Your asdadasasdad" />
                <x-ui::button class="h-right" menuHide>Close</x-ui::button>
            </x-ui::v-stack>
        </div>
    </x-ui::dropdown-menu>

    <x-ui::dropdown-menu name="menu71">
        <div class="menu-content">
            <x-ui::v-stack>
                <x-ui::title class="t-4">Menu with input fields</x-ui::title>
                <x-ui::field-text label="Name" description="Your name" />
                <x-ui::field-date label="Date" description="Your asdadasasdad" />
                <x-ui::button class="h-right" menuHide>Close</x-ui::button>
            </x-ui::v-stack>
        </div>
    </x-ui::dropdown-menu>


    <x-ui::dropdown-menu name="menu8">
        <div class="menu-content">
            <x-ui::v-stack>
                <x-ui::title class="t-4">Menu with input fields</x-ui::title>
                <x-ui::field-text label="Te būs dropdpwn" description="Your name" menu="menu7" menuShow="onfocusin" />
                <x-ui::field-text label="Surname" description="Your surname" menu="menu71" menuShow="onfocusin" />
                <x-ui::button class="h-right">Apply</x-ui::button>
            </x-ui::v-stack>
        </div>
    </x-ui::dropdown-menu>

    <x-ui::dropdown-menu name="menu9">
        <div class="menu-content">
            <x-ui::v-stack>
                <x-ui::title class="t-4">Menu with input fields</x-ui::title>
                <x-ui::field-text label="Name" description="Your name" />
                <x-ui::field-text label="Surname" description="Your surname" />
                <x-ui::button class="h-right" menuHide>Apply</x-ui::button>
            </x-ui::v-stack>
        </div>
    </x-ui::dropdown-menu>

</x-ui::page>
@endsection

@section('scripts')
<script>
    // let click = webit.domHelpers.click;

    // click('[name=apply]', function(ev, buttonEl){
    //     setTimeout(function(){
    //         console.log('--------------------');
    //         let menuEl = webit.ui.DropdownMenu.getByChild(buttonEl);
    //         let openTriggerEl = webit.ui.DropdownMenu.getOpenTrigger(menuEl);
    //         console.log(openTriggerEl);
    //         console.log(menuEl);
    //         webit.ui.DropdownMenu.close(menuEl);
    //         webit.ui.ButtonLoading.idle(ev.target);
    //     }, 1000)
    // })
</script>
@endsection