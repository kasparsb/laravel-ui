@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">

    @include('parts.test-dropdown-menu-cases-menu', ['selected' => 'dropdown-menu-configuration'])

    <x-ui::v-stack class="gap-2">
        <x-ui::title class="t-3.5">Position at</x-ui::title>
        <x-ui::radio-buttons
            name="position_at"
            value="selector"
            >
            <x-ui::v-stack class="gap-2">
                <x-ui::radio-button
                    value="self">Self</x-ui::radio-button>
                <x-ui::radio-button
                    value="viewport">Viewport</x-ui::radio-button>
                <x-ui::h-stack>
                    <x-ui::radio-button
                        value="selector">
                        Selector
                    </x-ui::radio-button>
                    <x-ui::field-text name="position_at_selector" value="[data-el-1]" />
                </x-ui::h-stack>
            </x-ui::v-stack>
        </x-ui::radio-buttons>
    </x-ui::v-stack>

    <x-ui::v-stack class="gap-2">
        <x-ui::title class="t-3.5">Position at dir</x-ui::title>
        <x-ui::h-stack>
            <x-ui::radio-buttons
                name="position_at_dir_x"
                value="left"
                >
                <x-ui::radio-button
                    value="left">Left</x-ui::radio-button>
                <x-ui::radio-button
                    value="right">Right</x-ui::radio-button>
            </x-ui::radio-buttons>
            <x-ui::radio-buttons
                name="position_at_dir_y"
                value="bottom"
                >
                <x-ui::radio-button
                    value="top">Top</x-ui::radio-button>
                <x-ui::radio-button
                    value="bottom">Bottom</x-ui::radio-button>
            </x-ui::radio-buttons>
        </x-ui::h-stack>
    </x-ui::v-stack>

    <x-ui::v-stack class="gap-2">
        <x-ui::title class="t-3.5">Position dir</x-ui::title>
        <x-ui::h-stack>
            <x-ui::radio-buttons
                name="position_dir_x"
                value="right"
                >
                <x-ui::radio-button
                    value="left">Left</x-ui::radio-button>
                <x-ui::radio-button
                    value="right">Right</x-ui::radio-button>
            </x-ui::radio-buttons>
            <x-ui::radio-buttons
                name="position_dir_y"
                value="bottom"
                >
                <x-ui::radio-button
                    value="top">Top</x-ui::radio-button>
                <x-ui::radio-button
                    value="bottom">Bottom</x-ui::radio-button>
            </x-ui::radio-buttons>
        </x-ui::h-stack>
    </x-ui::v-stack>

    <x-ui::v-stack class="gap-2">
        <x-ui::title class="t-3.5">Position</x-ui::title>
        <x-ui::h-stack>
            <x-ui::field-text class="h-stretch" label="X" name="position_x" />
            <x-ui::field-text class="h-stretch"  label="Y" name="position_y" />
        </x-ui::h-stack>
    </x-ui::v-stack>

    <x-ui::v-stack class="gap-2">
        <x-ui::title class="t-3.5">Offset</x-ui::title>
        <x-ui::h-stack>
            <x-ui::field-text class="h-stretch" label="X" name="offset_x" />
            <x-ui::field-text class="h-stretch"  label="Y" name="offset_y" />
        </x-ui::h-stack>
    </x-ui::v-stack>

    <x-ui::v-stack class="gap-2">
        <x-ui::title class="t-3.5">CSS position</x-ui::title>
        <x-ui::radio-buttons
            name="css_position"
            value=""
            >
            <x-ui::radio-button
                value="">Default</x-ui::radio-button>
            <x-ui::radio-button
                value="absolute">Absolute</x-ui::radio-button>
            <x-ui::radio-button
                value="fixed">Fixed</x-ui::radio-button>
        </x-ui::radio-buttons>
    </x-ui::v-stack>

    <x-ui::v-stack class="gap-2">
        <x-ui::title class="t-3.5">Menu</x-ui::title>
        <x-ui::radio-buttons
            name="menu_type"
            value="menu-default"
            >
            <x-ui::radio-button
                value="menu-default">Default</x-ui::radio-button>
            <x-ui::radio-button
                value="menu-blank-full-width">Blank, full width</x-ui::radio-button>
            <x-ui::radio-button
                value="blank">Blank</x-ui::radio-button>
        </x-ui::radio-buttons>
    </x-ui::v-stack>

    <x-ui::h-stack class="h-center">
        <x-ui::button-outline
            data-open-menu-button
            :menu-hide="false"
            menu="menu-default"
            >Open menu</x-ui::button-outline>
    </x-ui::h-stack>

    <div class="bg-c-green-200 ta-center p-4" data-el-1>[data-el-1]</div>

</x-ui::page>


<x-ui::dropdown-menu-blank
    name="menu-blank-full-width"
    >
    <div class="p-4 bg-c-blue-200 w-100vw">
        content in menu
    </div>
</x-ui::dropdown-menu-blank>

<x-ui::dropdown-menu
    name="menu-default"
    class="has-icons"

    :position-is-fixed="true"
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
@endsection

@section('scripts')
<style>
    .w-100vw {
        width: 100vw;
    }
</style>
<script>
(function(){

    var change = window.webit.domHelpers.change;
    var value = window.webit.domHelpers.value;
    var q = window.webit.domHelpers.q;

    function collectConfig() {

        var buttonEl = q('[data-open-menu-button]');

        var positionAt = value('[name=position_at]:checked');
        switch (positionAt) {
            case 'self': break;
            case 'viewport':
                buttonEl.dataset.dropdownMenuPositionAt = 'viewport';
                break;
            case 'selector':
                buttonEl.dataset.dropdownMenuPositionAt = value('[name=position_at_selector]');
                break;
        }
        var cssPosition = value('[name=css_position]:checked');
        var menuType = value('[name=menu_type]:checked');

        buttonEl.dataset.dropdownMenuPositionAtDir = value('[name=position_at_dir_x]:checked')+' '+value('[name=position_at_dir_y]:checked');
        buttonEl.dataset.dropdownMenuPositionDir = value('[name=position_dir_x]:checked')+' '+value('[name=position_dir_y]:checked');

        buttonEl.dataset.dropdownMenuPositionX = value('[name=position_x]');
        buttonEl.dataset.dropdownMenuPositionY = value('[name=position_y]');

        buttonEl.dataset.dropdownMenuPositionXOffset = value('[name=offset_x]');
        buttonEl.dataset.dropdownMenuPositionYOffset = value('[name=offset_y]');

        if (cssPosition) {
            buttonEl.dataset.dropdownMenuCssPosition = cssPosition;
        }
        else {
            delete buttonEl.dataset.dropdownMenuCssPosition;
        }

        buttonEl.dataset.dropdownMenuTrigger = menuType;

    }
    change('[name=position_at]', collectConfig);
    change('[name=position_at_selector]', collectConfig);
    change('[name=position_at_dir_x]', collectConfig);
    change('[name=position_at_dir_y]', collectConfig);
    change('[name=position_dir_x]', collectConfig);
    change('[name=position_dir_y]', collectConfig);
    change('[name=position_x]', collectConfig);
    change('[name=position_y]', collectConfig);
    change('[name=offset_x]', collectConfig);
    change('[name=offset_y]', collectConfig);
    change('[name=css_position]', collectConfig);
    change('[name=menu_type]', collectConfig);


    collectConfig();

})()
</script>
@endsection