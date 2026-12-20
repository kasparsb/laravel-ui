@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">

    <x-ui::card class="compact">
        <x-slot:title class="t-4">IP card with form in dropdown menu</x-slot:title>
        <x-ui::button as="link" :link="route('example-ip-card-with-dropdown-form')">Open</x-ui::button>
    </x-ui::card>

    <x-ui::card class="compact">
        <x-slot:title class="t-4">Lazy load list</x-slot:title>
        <x-ui::button as="link" :link="route('lazy-load')">Open</x-ui::button>
    </x-ui::card>

    <x-ui::card class="compact">
        <x-slot:title class="t-4">Lazy load independent blocks</x-slot:title>
        <x-ui::button as="link" :link="route('lazy-load-independent-blocks')">Open</x-ui::button>
    </x-ui::card>


    <x-ui::form method="post" :action="route('samplepostdump')" class="py-18">
        <x-ui::v-stack>
            <x-ui::title>Variable options list</x-ui::title>

            <x-ui::field-text label="Some other field 1" name="other1" />
            <x-ui::field-text label="Some other field 2" name="other2" />

            <x-ui::field-select
                label="Product 1"
                name="products[]"
                :source-url="route('optionslist-variable')"
                source-load-frequency="always"
                source-form-data="parent:form"
                source-self-name="0"
                />

            <x-ui::field-select
                label="Product 2"
                name="products[]"
                :source-url="route('optionslist-variable')"
                source-load-frequency="always"
                source-form-data="parent:form"
                source-self-name="1"
                />

            <x-ui::button type="submit">Submit</x-ui::button>
        </x-ui::v-stack>
    </x-ui::form>

</x-ui::page>

@endsection