@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">

    <x-ui::tabs selected="orders">
        <x-ui::tab>first</x-ui::tab>
        <x-ui::tab>second</x-ui::tab>
    </x-ui::tabs>

</x-ui::page>

@endsection