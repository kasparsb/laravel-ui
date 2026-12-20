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
            'status' => \Kasparsb\Ui\Examples\Enums\InvoiceStatus::InProgress,
        ],
        [
            'id' => '222',
            'number' => 'number 2',
            'total' => '2024-02-01',
            'email' => '0',
            'favorite_number' => '',
            'status' => \Kasparsb\Ui\Examples\Enums\InvoiceStatus::Temp,
        ],
        [
            'number' => 'number 3',
            'total' => '2024-03-21',
            'email' => '0',
            'favorite_number' => 'divi',
            'status' => \Kasparsb\Ui\Examples\Enums\InvoiceStatus::Completed,
        ],
        [
            'number' => 'number 4',
            'total' => '2024-04-20',
            'email' => '1',
            'status' => \Kasparsb\Ui\Examples\Enums\InvoiceStatus::Temp,
        ],
        [
            'number' => 'number 5',
            'total' => '2024-05-12',
            'email' => '1',
            'status' => \Kasparsb\Ui\Examples\Enums\InvoiceStatus::InProgress,
        ],
    ];

@endphp

<x-ui::page class="scroll-beyond">


    <x-ui::table
        :rows="$table1Rows"
        >

        <x-ui::table-col
            name="status.name"
            >
            Status
        </x-ui::table-col>

        <x-ui::table-col
            name="number"
            class="w-36 h-center"
            type="field-text"
            >
            Total
        </x-ui::table-col>
        <x-ui::table-col
            name="total"
            >
            Total
        </x-ui::table-col>
        <x-ui::table-col
            name="visual_type2"
            >
            Select2
        </x-ui::table-col>
        <x-ui::table-col
            name="email"
            class="w-28 h-right"
            >Email</x-ui::table-col>
        <x-ui::table-col

            name="favorite_number"
            class="w-28 h-left"
            >Favorite number</x-ui::table-col>

    </x-ui::table>



</x-ui::page>

@endsection