@extends('layout')

@section('content')

<form action="{{ route('samplepostdump') }}" method="post">
<x-ui::page class="scroll-beyond">

    <x-ui::v-stack>
        <x-ui::field-date-time
            label="Start datetime"
            description="Datetime when everything starts"
            name="datetime"
            value="2024-07-22 12:34:00"
            />

        <x-ui::field-date-time
            label="Start datetime 2"
            description="Datetime when everything starts"
            name="datetime2"
            defaultTime="09:22"
            />

        <x-ui::field-hours-minutes
            value="12:22"
            label="Start time"
            description="Time when everything starts"
            name="hoursminutes" />

        <x-ui::button type="submit" class="h-left">Submit</x-ui::button>

        <x-ui::button-outline name="settime" class="h-left">Set time</x-ui::button-outline>
    </x-ui::v-stack>

    <x-ui::time-picker-menu />

    <x-ui::h-stack>
        <x-ui::v-stack class="gap-0">
            <div class="t-3.5">2022</div>
            <div class="t-3.5">2023</div>
            <div class="t-3.5">2024</div>
            <div class="t-3.5">2025</div>
        </x-ui::v-stack>
        <div class="grid rows-4">
            <div class="t-3.5">Jan</div>
            <div class="t-3.5">Feb</div>
            <div class="t-3.5">Mar</div>
            <div class="t-3.5">Apr</div>
            <div class="t-3.5">May</div>
            <div class="t-3.5">Jun</div>
            <div class="t-3.5">Jul</div>
            <div class="t-3.5">Aug</div>
            <div class="t-3.5">Sep</div>
            <div class="t-3.5">Okt</div>
            <div class="t-3.5">Nov</div>
            <div class="t-3.5">Dec</div>
        </div>
    </x-ui::h-stack>

    <x-ui::field-date
        label="Start date"
        description="When everything starts"
        name="datetime"
        value="2024-08-22"
        class="w-44"
        />

</x-ui::page>
</form>

@endsection

@section('scripts')
<script>
    let q = window.webit.domHelpers.q;
    let click = window.webit.domHelpers.click;

    let FieldDateTime = window.webit.ui.FieldDateTime;

    click('[name=settime]', () => {
        FieldDateTime.setValue(q('[name=datetime]'), '2024-02-02 11:23:33')
    })
</script>
@endsection