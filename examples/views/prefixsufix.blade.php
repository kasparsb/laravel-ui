@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">

    <x-ui::field-text
        label="Name"
        description="Field description"
        placeholder="Type to search"
        >
        <x-slot:prefix>
            <x-tabler-search />
        </x-slot:prefix>
        <x-slot:sufix>
            <x-tabler-chevrons-down />
        </x-slot:sufix>
    </x-ui::field-text>

    <x-ui::field-text
        class="bw-0"
        label="No border"
        description="Field description"
        placeholder="Type to search"
        >
        <x-slot:prefix>
            <x-tabler-search />
        </x-slot:prefix>
        <x-slot:sufix>
            <x-tabler-chevrons-down />
        </x-slot:sufix>
    </x-ui::field-text>

    <x-ui::field-date label="Date" description="Field description" />
    <x-ui::field-date label="Date" description="Field description">
        <x-slot:prefix>
            <x-tabler-calendar-clock />
        </x-slot:prefix>
    </x-ui::field-date>

    <x-ui::field-select
        label="Field select"
        description="Field description"
        placeholder="select value"
        :empty="false"
        :options="['viens', 'divi', 'trīs',]"
        />

    <x-ui::field-select
        label="Field select"
        description="Field description"
        placeholder="select value"
        :empty="false"
        :options="['viens', 'divi', 'trīs',]"
        >
        <x-slot:prefix>
            <x-tabler-brand-dribbble />
        </x-slot:prefix>
    </x-ui::field-select>

    <x-ui::field-increment label="Increment" description="Field descrition" />

    <x-ui::field-increment label="Incr width" description="Field descrition" class="w-28" />

    <x-ui::field-increment label="Incr width" description="Field descrition" class="w-48">
        <x-slot:prefix>
            <x-tabler-brand-dribbble />
        </x-slot:prefix>
        <x-slot:sufix>
            <x-tabler-trash />
        </x-slot:sufix>
    </x-ui::field-increment>

    <x-ui::field-date-time label="Date time" description="Field description" />

    <x-ui::field-hours-minutes
        value="12:22"
        label="Start time"
        description="Time when everything starts"
        name="hoursminutes" />

    <x-ui::h-stack>
        <x-ui::field-text
            class="bw-0"
            label="No border"
            description="Field description"
            placeholder="Type to search"
            >
            <x-slot:prefix>
                <x-tabler-search />
            </x-slot:prefix>
            <x-slot:sufix>
                <x-tabler-chevrons-down />
            </x-slot:sufix>
        </x-ui::field-text>

        <x-ui::field-text
            class=""
            label="With border"
            description="Field description"
            placeholder="Type to search"
            >
            <x-slot:prefix>
                <x-tabler-search />
            </x-slot:prefix>
            <x-slot:sufix>
                <x-tabler-chevrons-down />
            </x-slot:sufix>
        </x-ui::field-text>
    </x-ui::h-stack>

    <x-ui::field-text label="API key" name="copy1">
        <x-slot:sufix>
            <x-ui::button-ghost class="icon small" as="copy:[name=copy1]">
                <x-tabler-copy />
            </x-ui::button-ghost>
        </x-slot:sufix>
    </x-ui::field-text>

</x-ui::page>

@endsection

@section('scripts')
<script>

</script>
@endsection