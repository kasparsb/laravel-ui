@extends('layout')

@section('content')

@php
    $table1Rows = [
        [
            'id' => '111',
            'number' => 'number 1',
            'total' => '2024-01-01',
            'email' => '1',
            'favorite_number' => 'viens',
        ],
        [
            'id' => '222',
            'number' => 'number 2',
            'total' => '2024-02-01',
            'email' => '0',
            'favorite_number' => '',
        ],
        [
            'number' => 'number 3',
            'total' => '2024-03-21',
            'email' => '0',
            'favorite_number' => 'divi',
        ],
        [
            'number' => 'number 4',
            'total' => '2024-04-20',
            'email' => '1',
        ],
        [
            'number' => 'number 5',
            'total' => '2024-05-12',
            'email' => '1',
        ],
    ];
    $selectOptions = [
        'viens' => 'Viens',
        'divi' => 'Divi',
        'tris' => 'Trīs',
    ];
@endphp

<x-ui::page class="scroll-beyond">

    <form method="post" action="{{ route('samplepostdump') }}">
    <x-ui::v-stack>
        <x-ui::table
            :rows="$table1Rows"
            name="table22"
            :trackDeleted="true"
            >

            <x-ui::table-col-checkbox />

            <x-ui::table-col
                name="number"
                class="w-36 h-center"
                type="field-text"
                >
                <x-tabler-edit />Total
            </x-ui::table-col>
            <x-ui::table-col
                type="field-date"
                name="total"
                >
                Total
            </x-ui::table-col>
            <x-ui::table-col
                type="field-select"
                name="visual_type"
                :select-options="$selectOptions"
                >
                Select1
            </x-ui::table-col>
            <x-ui::table-col
                type="field-select"
                name="visual_type2"
                :select-source-url="route('optionslist')"
                >
                Select2
            </x-ui::table-col>
            <x-ui::table-col
                type="toggle-switch"
                name="email"
                class="w-28 h-right"
                >Email</x-ui::table-col>
            <x-ui::table-col
                type="field-select"
                name="favorite_number"
                class="w-28 h-left"
                placeholder="select number one three double bone"
                :selectOptions="['viens' => 'Viens', 'divi' => 'Divi']"
                >Favorite number</x-ui::table-col>
            <x-ui::table-col-actions menu="actions2" />
        </x-ui::table>
        <x-ui::button-outline
            class="h-left"
            as="add.tableRow"
            table="table22"
            >
            Add row
        </x-ui::button-outline>
        <x-ui::button type="submit" class="h-left">
            Submit
        </x-ui::button>
    </x-ui::v-stack>
    </form>

    <x-ui::v-stack>
        <x-ui::table
            :rows="[]"
            name="table224"
            >

            <x-ui::table-col-checkbox name="id" />

            <x-ui::table-col
                name="number"
                class="w-36 h-center"
                type="field-text"
                >
                <x-tabler-edit />Total
            </x-ui::table-col>
            <x-ui::table-col
                type="field-date"
                name="total"
                >
                Total
            </x-ui::table-col>
            <x-ui::table-col
                type="toggle-switch"
                name="email"
                class="w-28 h-right"
                >Email</x-ui::table-col>
            <x-ui::table-col
                type="field-select"
                name="favorite_number"
                class="w-28 h-left"
                placeholder="select number one three double bone"
                :selectOptions="['viens' => 'Viens', 'divi' => 'Divi']"
                >Favorite number</x-ui::table-col>
            <x-ui::table-col-actions menu="actions2" />
        </x-ui::table>
        <x-ui::button-outline
            class="h-left"
            as="add.tableRow"
            table="table224"
            >
            Add row
        </x-ui::button-outline>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::table
            :rows="$table1Rows"
            data-name="table22"
            >

            <x-ui::table-col-checkbox name="id" />

            <x-ui::table-col
                name="number"
                class="w-36"
                >
                <x-tabler-edit />Total
            </x-ui::table-col>
            <x-ui::table-col
                name="total"
                >
                Total
            </x-ui::table-col>
            <x-ui::table-col
                name="email"
                class="w-28"
                >Email</x-ui::table-col>
            <x-ui::table-col
                name="favorite_number"
                class="w-28"
                >Favorite number</x-ui::table-col>
            <x-ui::table-col-actions menu="actions2" />
        </x-ui::table>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::table
            :rows="$table1Rows"
            data-name="table24"
            >

            <x-ui::table-col-delete />

            <x-ui::table-col-checkbox name="id" />

            <x-ui::table-col
                name="number"
                class="w-36"
                >
                <x-tabler-edit />Total
            </x-ui::table-col>
            <x-ui::table-col
                name="total"
                >
                Total
            </x-ui::table-col>
            <x-ui::table-col
                name="email"
                class="w-28"
                >Email</x-ui::table-col>
            <x-ui::table-col
                name="favorite_number"
                class="w-28"
                >Favorite number</x-ui::table-col>
            <x-ui::table-col-actions
                menu="actions2"
                menuPositionDir="left top"
                menuPositionAtDir="right top"
                />
        </x-ui::table>
    </x-ui::v-stack>


    <x-ui::v-stack>
        <x-ui::title>Table with hidden column</x-ui::title>
        <x-ui::table :rows="$table1Rows">
            <x-ui::table-col name="number">Number</x-ui::table-col>
            <x-ui::table-col name="total">Total</x-ui::table-col>
            <x-ui::table-col-hidden name="email">Email</x-ui::table-col>
        </x-ui::table>
    </x-ui::v-stack>

    <x-ui::dropdown-menu name="actions2" align="right">
        <x-ui::menu-item>
            <x-slot:prefix>
                <x-tabler-edit />
            </x-slot:prefix>
            Profile
        </x-ui::menu-item>
        <x-ui::menu-item>
            Logout
        </x-ui::menu-item>
        <x-ui::menu-item>
            <x-slot:prefix>
                <x-tabler-settings />
            </x-slot:prefix>
            Settings
        </x-ui::menu-item>
        <x-ui::delimiter direction="horizontal" />
        <x-ui::menu-item class="danger" as="delete.tableRow">
            <x-slot:prefix>
                <x-tabler-trash />
            </x-slot:prefix>
            Delete
        </x-ui::menu-item>
    </x-ui::dropdown-menu>

</x-ui::page>

@endsection