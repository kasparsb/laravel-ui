@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond mw-112">

    <x-ui::v-stack>

        @for ($i = 0; $i < 12; $i++)

        <x-ui::form
            :action="route('lazy-load-single-independent-block')"
            method="post"
            :replace-html="true"
            :fetch-submit="true"
            submit="onscrollintoviewport"

            data-ci="{{ $i }}"
            >
            This will be replaced with "block {{ $i }}" on blue background
            <input type="hidden" name="value" value="block {{ $i }}" />
        </x-ui::form>

        @endfor

    </x-ui::v-stack>

</x-ui::page>

@endsection