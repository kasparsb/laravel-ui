@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">

    <x-ui::v-stack>
        <x-ui::title class="t-4">Basic empty state</x-ui::title>
        <x-ui::empty-state>
            <x-slot:icon>
                <x-tabler-trash />
            </x-slot:icon>
            <x-slot:title>There is no data</x-slot:title>
            <x-slot:title-description>Create some data</x-slot:title-description>
        </x-ui::empty-state>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">No border empty state</x-ui::title>
        <x-ui::empty-state class="bw-0">
            <x-slot:icon>
                <x-tabler-trash />
            </x-slot:icon>
            <x-slot:title>There is no data</x-slot:title>
            <x-slot:title-description>Create some data</x-slot:title-description>
        </x-ui::empty-state>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Custom style border empty state</x-ui::title>
        <x-ui::empty-state class="b-s-dashed bw-4">
            <x-slot:icon>
                <x-tabler-trash />
            </x-slot:icon>
            <x-slot:title>There is no data</x-slot:title>
            <x-slot:title-description>Create some data</x-slot:title-description>
        </x-ui::empty-state>
    </x-ui::v-stack>

</x-ui::page>
@endsection

@section('scripts')

@endsection