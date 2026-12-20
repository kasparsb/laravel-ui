@extends('layout')

@section('content')

<form method="post" action="{{ route('postvalidate') }}" class="w-96">
<x-ui::page class="scroll-beyond">

    <x-ui::v-stack>
        <x-ui::title>Post and validate</x-ui::title>
        <x-ui::field-text label="Title" description="Enter title" name="title" />

        <x-ui::button loading="onclick" class="h-center">Submit</x-ui::button>
    </x-ui::v-stack>

</x-ui::page>
</form>

@endsection