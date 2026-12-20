@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond mw-112">

    <x-ui::v-stack>

        @include('parts.lazy-load-blocks', [
            'startIndex' => 0,
            'count' => 10,
        ])

    </x-ui::v-stack>

</x-ui::page>

@endsection