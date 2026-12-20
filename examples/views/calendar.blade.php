@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">

    <x-ui::v-stack>
        <x-ui::title class="t-4">Week view</x-ui::title>

        <x-ui::calendar-week />

    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Submit on date select</x-ui::title>

        <x-ui::form
            method="post"
            :fetch-submit="true"
            :replace-html="true"
            :action="route('post-return-form')"
            >
            <x-ui::calendar on-date-select="submit" />
        </x-ui::form>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Field min date is other Field</x-ui::title>
        <div class="row-items">
            <x-ui::field-date label="date 1"
                name="date2"
                :state-url="route('calendar.status')"
                />

            <x-ui::field-date label="date 2"
                max-date="calendar:date2"
                />
        </div>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">From till</x-ui::title>
        <div class="row-items">
            <x-ui::field-date label="from"
                name="from"
                max-date="calendar:till"
                />

            <x-ui::field-date label="till"
                name="till"
                min-date="calendar:from"
                />
        </div>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Field min date is calendar</x-ui::title>
        <div class="row-items">
            <x-ui::field-date label="date 3"
                name="date1"
                />

            <x-ui::calendar
                name="calendar2"
                max-date="calendar:date1"
                />
        </div>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Calendar min date is Field</x-ui::title>
        <div class="row-items">
            <x-ui::calendar
                name="calendar3"
                />

            <x-ui::field-date label="date 4"
                min-date="calendar:calendar3"
                />
        </div>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Calendar min date is Calendar</x-ui::title>
        <div class="row-items">
            <x-ui::calendar
                name="calendar4"
                />

            <x-ui::calendar
                max-date="calendar:calendar4"
                />
        </div>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Static max date values</x-ui::title>
        <div class="row-items">
            <x-ui::calendar
                max-date="2024-05-22"
                />

            <x-ui::field-date label="date 5"
                max-date="2024-05-22"
                />
        </div>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">No max date values</x-ui::title>
        <div class="row-items">
            <x-ui::calendar />
            <x-ui::field-date label="date 5" />
        </div>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Field with empty model with defaultValue as now()</x-ui::title>
        <div class="row-items">
            <x-ui::field-date label="Product date" name="date" :model="new Kasparsb\Ui\Examples\Models\Product()" :defaultValue="now()" />
        </div>
    </x-ui::v-stack>


    <x-ui::v-stack>
        <x-ui::title class="t-4">Field with empty model without defaultValue</x-ui::title>
        <div class="row-items">
            <x-ui::field-date label="Product date" name="date" :model="new Kasparsb\Ui\Examples\Models\Product()" />
        </div>
    </x-ui::v-stack>

    @php
        $productWithDateValue = new Kasparsb\Ui\Examples\Models\Product();
        $productWithDateValue->date = new Carbon\Carbon('2024-04-20');
    @endphp
    <x-ui::v-stack>
        <x-ui::title class="t-4">Field with filled model without defaultValue</x-ui::title>
        <div class="row-items">
            <x-ui::field-date label="Product date" name="date" :model="$productWithDateValue" />
        </div>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Field with filled model with defaultValue</x-ui::title>
        <div class="row-items">
            <x-ui::field-date label="Product date" name="date" :model="$productWithDateValue" defaultValue="2024-03-12" />
        </div>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Field value plain text</x-ui::title>
        <div class="row-items">
            <x-ui::field-date label="Product date" name="date" value="2024-05-10" />
        </div>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Field value Carbon date object</x-ui::title>
        <div class="row-items">
            <x-ui::field-date label="Product date" name="date" :value="now()" />
        </div>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Field clearable</x-ui::title>
        <div class="row-items">
            <x-ui::field-date label="Clearable" name="date" :value="now()" :clearable="true" />
        </div>
    </x-ui::v-stack>

</x-ui::page>

@endsection