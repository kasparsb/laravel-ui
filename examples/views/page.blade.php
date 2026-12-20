@extends('layout')

@section('content')

<x-ui::page>

    <x-slot:header>
        <x-ui::header>
            <x-slot:title>Regular page</x-slot:title>
            <x-slot:aside>
                <x-ui::button>Button</x-ui::button>
            </x-slot:aside>
        </x-ui::header>
    </x-slot:header>

    @for ($i = 0; $i < 30; $i++)
    <div>line {{ $i }}</div>
    @endfor

</x-ui::page>

<x-ui::page
    as="form"
    :action="route('samplepostdump')"
    method="post"
    :fetchSubmit="true"
    replaceHtml="child:[data-page-form]"
    >

    <x-slot:header>
        <x-ui::header>
            <x-slot:title>Page as form</x-slot:title>
            <x-slot:aside>
                <x-ui::button type="submit">Submit</x-ui::button>
            </x-slot:aside>
        </x-ui::header>
    </x-slot:header>

    <x-ui::v-stack data-page-form>
        <x-ui::field-text label="Name" name="Name" />
    </x-ui::v-stack>

</x-ui::page>

@endsection