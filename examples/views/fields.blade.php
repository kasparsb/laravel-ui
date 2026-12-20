@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">

    <x-ui::field-select
        label="With disabled options"
        description="This field select has one option disabled"
        name="name">
        <x-ui::option value="viens">Viens</x-ui::option>
        <x-ui::option value="divi" :disabled="true">Divi</x-ui::option>
        <x-ui::option value="tris">Trīs</x-ui::option>
    </x-ui::field-select>


    <x-ui::h-stack>
        <x-ui::field-text label="Datums" />

        <x-ui::fieldable :label="true">
            <x-ui::toggle-switch label="High priority" />
        </x-ui::fieldable>

        <x-ui::fieldable :label="true">
            <span class="t-5">kaut kas</span>
        </x-ui::fieldable>
    </x-ui::h-stack>

    <x-ui::v-stack class="w-96">

        <x-ui::field-text label="Your name" description="Enter your name" name="name" />

        <x-ui::field-text
            label="Your name"
            description="Enter your name"
            error="You should enter your name"
            name="name"
            :has-error="true"
            />

        <x-ui::field-textarea
            label="Textarea"
            description="Enter your textarea"
            error="You should enter your textarea"
            name="name"
            :has-error="true"
            />

        <x-ui::field-date label="Date" description="Field date" name="name" />
        <x-ui::field-date label="Date error" description="Field date" name="name" error="Field date error" :has-error="true" />

        <x-ui::checkbox label="Checkbox" description="Field checbox description" name="name" />
        <x-ui::checkbox label="Checkbox error" description="Field checbox" name="name" error="Field checkbox error" :has-error="true" />

        <x-ui::field-select label="Select" description="Field select" name="name" :options="['viens', 'divi', 'trīs']" />
        <x-ui::field-select label="Select error" description="Field select" name="name" :options="['viens', 'divi', 'trīs']" error="Field select error" :has-error="true" />

        <x-ui::file-upload label="File" description="File upload" name="file" link="" />
        <x-ui::file-upload label="File" description="File upload" name="file" link="" error="Field upload error" :has-error="true" />

        <x-ui::field-increment label="Increment" name="inc" description="Increment description" />
        <x-ui::field-increment label="Increment with error" name="inc" errorMessage="Increment error" :has-error="true" />
        <x-ui::field-increment label="Increment" name="inc" class="w-32" value="1" />
        <x-ui::field-increment label="Minute increment" name="incminute" format="time" class="w-36" value="11:00" />
        <x-ui::field-increment label="Hour increment" name="inchours" format="time" step="60" class="w-36" value="11:00" />
        <x-ui::field-increment label="Hour increment max 17:00" name="inchours2" format="time" step="60" max="17:00"  min="04:00" class="w-36" value="11:00" />
        <x-ui::field-increment label="Minutes increment max 14:22" name="inchours2" format="time" step="1" max="14:22"  min="04:00" class="w-36" value="11:00" />

        <x-ui::toggle-switch label="Toggle switch desc" description="Toggle switch desc" name="file" />
        <x-ui::toggle-switch label="Toggle switch" name="file" />
        <x-ui::toggle-switch label="Toggle switch error desc" description="Toggle switch desc" name="file" :hasError="true" errorMessage="check this switch" />
        <x-ui::toggle-switch label="Toggle switch error" name="file" :hasError="true" />

        <x-ui::field-toggle-switch label="Toggle switch no desc" name="file" />
        <x-ui::field-toggle-switch label="Toggle switch" description="Toggle switch desc" name="file" />
        <x-ui::field-toggle-switch label="Toggle switch errored" description="Toggle switch desc" name="file2" :hasError="true" errorMessage="Select this switch" />


        <x-ui::radio-buttons label="Radio buttons" description="Radio buttons desc" name="asdsdf">
            <x-ui::radio-button value="viens" :selected="true">Viens</x-ui::radio-button>
            <x-ui::radio-button value="divi">Divi</x-ui::radio-button>
            <x-ui::radio-button value="trīs">Trīs</x-ui::radio-button>
        </x-ui::radio-buttons>

        <x-ui::radio-buttons label="Radio buttons" description="Radio buttons desc" name="asdsdfasd" error="Radio buttons error" :has-error="true">
            <x-ui::radio-button value="viens" :selected="true">Viens</x-ui::radio-button>
            <x-ui::radio-button value="divi">Divi</x-ui::radio-button>
            <x-ui::radio-button value="trīs">Trīs</x-ui::radio-button>
        </x-ui::radio-buttons>
    </x-ui::v-stack>

    <form method="post" action="{{ route('postvalidate') }}" class="w-96" style="background-color:silver">
        <x-ui::v-stack>

            <x-ui::title>Post and validate</x-ui::title>

            <x-ui::field-text
                label="Title"
                description="Enter title"
                name="title" />
            <x-ui::field-textarea
                label="Description"
                description="Enter description"
                name="body" />
            <x-ui::field-select
                label="Select"
                description="Field select"
                name="favorite_number"
                :options="['viens', 'divi', 'trīs']" />
            <x-ui::field-date
                label="Date of birth"
                description="Field date"
                name="birth_date" />
            <x-ui::checkbox
                label="Agree Tos"
                name="agree_tos"
                description="We need your agreement" />
            <x-ui::field-toggle-switch
                label="Toggle switch"
                description="Toggle switch desc"
                name="file" />
            <x-ui::toggle-switch
                label="Check switch"
                name="file2" />
            <x-ui::field-radio-buttons
                label="Favorite season"
                description="Select your favorite season"
                name="season">
                <x-ui::radio-button value="winter">Winter</x-ui::radio-button>
                <x-ui::radio-button value="summer">Summer</x-ui::radio-button>
            </x-ui::field-radio-buttons>
            <x-ui::field-select
                label="Select one"
                description="Select one option"
                name="oneoption"
                :options="['one' => 'One', 'two' => 'Two', 'three' => 'Three']" />
            <x-ui::field-select
                label="Select one from source"
                description="Select one option from source"
                name="oneoptionfromsource"
                :source-url="route('optionslist')"
                :value-visual-url="route('options-single')"
                :load-initial-value-visual="true" />

            <x-ui::button loading="onclick" class="h-center" type="submit">Submit</x-ui::button>

        </x-ui::v-stack>
    </form>

</x-ui::page>

@endsection