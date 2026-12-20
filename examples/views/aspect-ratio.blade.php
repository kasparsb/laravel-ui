@extends('layout')

@section('content')
<x-ui::page>
    <x-ui::aspect-ratio ratio="16/9" class="skeleton content-center border-md">
        16/9
    </x-ui::aspect-ratio>

    <x-ui::h-stack class="v-center">
        <x-ui::aspect-ratio ratio="16/9" class="bg-c-200 content-center w-40">
            16/9 in h-stack
        </x-ui::aspect-ratio>
        <span class="t-3.5 h-stretch">Second item</span>
    </x-ui::h-stack>
</x-ui::page>
@endsection