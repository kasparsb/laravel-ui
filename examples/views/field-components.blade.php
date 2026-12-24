@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">

    <x-ui::title class="t-3">Field components</x-ui::title>
    <x-ui::text class="t-3.5 mb-6">
        Overview of all available field components with their main options:
        basic usage, values, descriptions, placeholders, disabled/readonly
        states and error states.
    </x-ui::text>

    <x-ui::v-stack class="w-96 gap-18">

        {{-- ================= text ================= --}}
        <x-ui::title class="t-4">Field text</x-ui::title>

        <x-ui::field-text
            label="Your name"
            description="Enter your name"
            name="name" />

        <x-ui::field-text
            label="Your name"
            description="Field with value"
            name="name"
            value="Jānis Bērziņš" />

        <x-ui::field-text
            label="Placeholder"
            description="Placeholder when empty"
            name="name"
            placeholder="Type something..." />

        <x-ui::field-text
            label="Disabled"
            description="Disabled field"
            name="name"
            value="Cannot edit me"
            :disabled="true" />

        <x-ui::field-text
            label="Readonly"
            description="Readonly field"
            name="name"
            value="Can select but not edit"
            :readonly="true" />

        <x-ui::field-text
            label="Error"
            description="Field with error message"
            name="name"
            error-message="You should enter your name"
            :has-error="true" />

        <x-ui::field-text
            label="With prefix and sufix"
            name="price"
            value="12.50">
            <x-slot:prefix>
                <span class="t-4">€</span>
            </x-slot:prefix>
            <x-slot:sufix>
                <span class="t-4">/ month</span>
            </x-slot:sufix>
        </x-ui::field-text>

        <x-ui::field-text
            label="Username"
            description="max-length and min-length (3-20 characters)"
            name="username"
            :max-length="20"
            :min-length="3" />

        <x-ui::field-text
            label="Code"
            description="maxLength=5"
            name="code"
            :max-length="5" />

        <x-ui::field-text
            label="Invalid length is ignored"
            description="max-length='-5' and min-length='abc' are not rendered (HTML spec: invalid values are ignored)"
            name="username2"
            max-length="-5"
            min-length="abc" />

        {{-- ================= textarea ================= --}}
        <x-ui::title class="t-4">Field textarea</x-ui::title>

        <x-ui::field-textarea
            label="Description"
            description="Enter your textarea"
            name="body" />

        <x-ui::field-textarea
            label="Description"
            description="Textarea with value"
            name="body"
            value="Some long text content here" />

        <x-ui::field-textarea
            label="Description"
            description="Textarea with error"
            name="body"
            error-message="Textarea is required"
            :has-error="true" />

        <x-ui::field-textarea
            label="Comment"
            description="Textarea with max-length (280)"
            name="comment"
            :max-length="280" />

        {{-- ================= password ================= --}}
        <x-ui::title class="t-4">Field password</x-ui::title>

        <x-ui::field-password
            label="Password"
            description="Enter your password"
            name="password" />

        <x-ui::field-password
            label="Password"
            description="Password with error"
            name="password"
            error-message="Password is too short"
            :has-error="true" />

        <x-ui::field-password
            label="Password"
            description="Password with min-length (8)"
            name="password2"
            :min-length="8" />

        {{-- ================= select ================= --}}
        <x-ui::title class="t-4">Field select</x-ui::title>

        <x-ui::field-select
            label="Select"
            description="Options from array"
            name="select1"
            :options="['viens', 'divi', 'trīs']" />

        <x-ui::field-select
            label="Select"
            description="Options from array with values and labels"
            name="select2"
            :options="['one' => 'One', 'two' => 'Two', 'three' => 'Three']"
            value="two" />

        <x-ui::field-select
            label="Select"
            description="Options as slot components"
            name="select3">
            <x-ui::option value="viens">Viens</x-ui::option>
            <x-ui::option value="divi">Divi</x-ui::option>
            <x-ui::option value="tris" :disabled="true">Trīs (disabled)</x-ui::option>
        </x-ui::field-select>

        <x-ui::field-select
            label="Select"
            description="Searchable select"
            name="select4"
            :searchable="true"
            search-placeholder="Search options..."
            :options="['viens', 'divi', 'trīs', 'četri', 'pieci']" />

        <x-ui::field-select
            label="Select"
            description="Select with empty option"
            name="select5"
            :empty="true"
            :options="['viens', 'divi', 'trīs']" />

        <x-ui::field-select
            label="Select"
            description="Select with custom empty option label"
            name="select6"
            empty="Not selected"
            :options="['viens', 'divi', 'trīs']" />

        <x-ui::field-select
            label="Select"
            description="Select with error"
            name="select7"
            :options="['viens', 'divi', 'trīs']"
            error-message="Select an option"
            :has-error="true" />

        <x-ui::field-select
            label="Select"
            description="Disabled select"
            name="select8"
            :options="['viens', 'divi', 'trīs']"
            value="divi"
            :disabled="true" />

        {{-- ================= date ================= --}}
        <x-ui::title class="t-4">Field date</x-ui::title>

        <x-ui::field-date
            label="Date"
            description="Field date"
            name="date1" />

        <x-ui::field-date
            label="Date"
            description="Date with value"
            name="date2"
            value="2024-07-22" />

        <x-ui::field-date
            label="Date"
            description="Date with min/max and clearable"
            name="date3"
            min-date="2024-01-01"
            max-date="2024-12-31"
            :clearable="true" />

        <x-ui::field-date
            label="Date"
            description="Date with error"
            name="date4"
            error-message="Date is required"
            :has-error="true" />

        {{-- ================= datetime ================= --}}
        <x-ui::title class="t-4">Field date time</x-ui::title>

        <x-ui::field-date-time
            label="Start datetime"
            description="Datetime when everything starts"
            name="datetime1" />

        <x-ui::field-date-time
            label="Start datetime"
            description="Datetime with value and default time"
            name="datetime2"
            value="2024-07-22 12:34:00"
            default-time="09:22" />

        {{-- ================= hours minutes ================= --}}
        <x-ui::title class="t-4">Field hours minutes</x-ui::title>

        <x-ui::field-hours-minutes
            label="Start time"
            description="Time when everything starts"
            name="hoursminutes1" />

        <x-ui::field-hours-minutes
            label="Start time"
            description="Time with value"
            name="hoursminutes2"
            value="12:22" />

        {{-- ================= increment ================= --}}
        <x-ui::title class="t-4">Field increment</x-ui::title>

        <x-ui::field-increment
            label="Increment"
            description="Increment description"
            name="inc1" />

        <x-ui::field-increment
            label="Increment"
            description="Increment with value"
            name="inc2"
            class="w-32"
            value="5" />

        <x-ui::field-increment
            label="Increment"
            description="Increment with min/max"
            name="inc3"
            class="w-32"
            value="5"
            min="0"
            max="10" />

        <x-ui::field-increment
            label="Minute increment"
            description="Time format increment"
            name="inc4"
            format="time"
            class="w-36"
            value="11:00" />

        <x-ui::field-increment
            label="Hour increment"
            description="Time format, step 60 minutes, with min/max"
            name="inc5"
            format="time"
            step="60"
            min="04:00"
            max="17:00"
            class="w-36"
            value="11:00" />

        <x-ui::field-increment
            label="Increment with error"
            name="inc6"
            error-message="Increment error"
            :has-error="true" />

        {{-- ================= radio buttons ================= --}}
        <x-ui::title class="t-4">Field radio buttons</x-ui::title>

        <x-ui::field-radio-buttons
            label="Favorite season"
            description="Select your favorite season"
            name="season1">
            <x-ui::radio-button value="winter" :selected="true">Winter</x-ui::radio-button>
            <x-ui::radio-button value="spring">Spring</x-ui::radio-button>
            <x-ui::radio-button value="summer">Summer</x-ui::radio-button>
            <x-ui::radio-button value="autumn">Autumn</x-ui::radio-button>
        </x-ui::field-radio-buttons>

        <x-ui::field-radio-buttons
            label="Favorite season"
            description="Radio buttons with error"
            name="season2"
            error-message="Select your favorite season"
            :has-error="true">
            <x-ui::radio-button value="winter">Winter</x-ui::radio-button>
            <x-ui::radio-button value="summer">Summer</x-ui::radio-button>
        </x-ui::field-radio-buttons>

        {{-- ================= toggle switch ================= --}}
        <x-ui::title class="t-4">Field toggle switch</x-ui::title>

        <x-ui::field-toggle-switch
            label="High priority"
            description="Toggle switch description"
            name="priority1" />

        <x-ui::field-toggle-switch
            label="High priority"
            description="Toggle switch checked"
            name="priority2"
            :checked="true" />

        <x-ui::field-toggle-switch
            label="High priority"
            description="Toggle switch with error"
            name="priority3"
            error-message="This field has an error"
            :has-error="true" />

        {{-- ================= checkbox ================= --}}
        <x-ui::title class="t-4">Checkbox</x-ui::title>

        <x-ui::checkbox
            label="Agree Tos"
            description="We need your agreement"
            name="agree_tos" />

        <x-ui::checkbox
            label="Checked"
            description="Checkbox with value"
            name="agree_tos"
            value="1"
            :checked="true" />

        <x-ui::checkbox
            label="Agree Tos"
            description="Checkbox with error"
            name="agree_tos"
            error-message="You must agree"
            :has-error="true" />

        {{-- ================= radio ================= --}}
        <x-ui::title class="t-4">Radio</x-ui::title>

        <x-ui::radio
            label="Option A"
            description="Single radio option"
            name="radio-group"
            value="a" />

        <x-ui::radio
            label="Option B"
            description="Checked radio"
            name="radio-group"
            value="b"
            :checked="true" />

        <x-ui::radio
            label="Option C"
            description="Radio with error"
            name="radio-group"
            value="c"
            error-message="Select an option"
            :has-error="true" />

        {{-- ================= radio buttons (primitives) ================= --}}
        <x-ui::title class="t-4">Radio buttons (primitives)</x-ui::title>

        <x-ui::radio-buttons name="rb1">
            <x-ui::radio-button value="viens" :selected="true">Viens</x-ui::radio-button>
            <x-ui::radio-button value="divi">Divi</x-ui::radio-button>
            <x-ui::radio-button value="trīs">Trīs</x-ui::radio-button>
        </x-ui::radio-buttons>

        {{-- ================= toggle switch (primitive) ================= --}}
        <x-ui::title class="t-4">Toggle switch (primitive)</x-ui::title>

        <x-ui::toggle-switch
            label="Check switch"
            name="toggle1" />

        <x-ui::toggle-switch
            label="Label on the left"
            name="toggle2"
            label-position="left"
            :checked="true" />

        {{-- ================= fieldable ================= --}}
        <x-ui::title class="t-4">Fieldable</x-ui::title>

        <x-ui::h-stack>
            <x-ui::field-text label="Datums" class="w-48" />

            <x-ui::fieldable :label="true">
                <x-ui::toggle-switch label="High priority" />
            </x-ui::fieldable>

            <x-ui::fieldable :label="true">
                <span class="t-5">kaut kas</span>
            </x-ui::fieldable>
        </x-ui::h-stack>

        {{-- ================= file components ================= --}}
        <x-ui::title class="t-4">File upload</x-ui::title>

        <x-ui::file-upload
            name="file1"
            filePickerLabel="Select one file"
            :link="route('ui::upload')" />

        <x-ui::file-upload
            name="file2"
            filePickerLabel="Select multiple files"
            :multiple="true"
            :link="route('ui::upload')" />

        <x-ui::file-upload
            name="file3"
            filePickerLabel="Select file with preview"
            :preview="true"
            :link="route('ui::upload')" />

        <x-ui::title class="t-4">File upload single file</x-ui::title>

        <x-ui::file-upload-single-file
            class="mw-112"
            state="ready"
            file-name="avatar.png"
            file-description="18.34 Mb" />

        <x-ui::file-upload-single-file
            class="mw-112"
            state="uploading"
            file-name="avatar.png"
            progress="60" />

        <x-ui::title class="t-4">File picker</x-ui::title>

        <x-ui::file-picker label="Select file" />

        <x-ui::file-picker label="Select files" :multiple="true" />

        {{-- ================= input value preview ================= --}}
        <x-ui::title class="t-4">Input value preview</x-ui::title>

        <x-ui::input-value-preview
            label="Country"
            description="Shows value via dropdown menu"
            name="country"
            placeholder="Select country..." />

    </x-ui::v-stack>

    {{-- ================= form with validation ================= --}}
    <x-ui::title class="t-3 mt-24">Form with all fields</x-ui::title>
    <x-ui::text class="t-3.5 mb-6">
        Same fields inside a form. Submitting posts to the validation example
        route, which dumps the posted data.
    </x-ui::text>

    <form method="post" action="{{ route('samplepostdump') }}" class="w-96">
        <x-ui::v-stack>

            <x-ui::field-text
                label="Title"
                description="Enter title"
                name="title" />

            <x-ui::field-textarea
                label="Description"
                description="Enter description"
                name="body" />

            <x-ui::field-password
                label="Password"
                name="password" />

            <x-ui::field-select
                label="Favorite number"
                description="Field select"
                name="favorite_number"
                :options="['viens', 'divi', 'trīs']" />

            <x-ui::field-date
                label="Date of birth"
                description="Field date"
                name="birth_date" />

            <x-ui::field-date-time
                label="Start datetime"
                name="datetime" />

            <x-ui::field-hours-minutes
                label="Start time"
                name="hoursminutes" />

            <x-ui::field-increment
                label="Quantity"
                name="quantity"
                min="1"
                max="10" />

            <x-ui::field-radio-buttons
                label="Favorite season"
                description="Select your favorite season"
                name="season">
                <x-ui::radio-button value="winter">Winter</x-ui::radio-button>
                <x-ui::radio-button value="summer">Summer</x-ui::radio-button>
            </x-ui::field-radio-buttons>

            <x-ui::checkbox
                label="Agree Tos"
                name="agree_tos"
                description="We need your agreement" />

            <x-ui::field-toggle-switch
                label="Toggle switch"
                description="Toggle switch desc"
                name="toggle" />

            <x-ui::field-select
                label="One option from source"
                description="Options loaded from source url"
                name="oneoptionfromsource"
                :source-url="route('optionslist')"
                :value-visual-url="route('options-single')"
                :load-initial-value-visual="true" />

            <x-ui::button loading="onsubmit" type="submit" class="h-center">Submit</x-ui::button>

        </x-ui::v-stack>
    </form>

</x-ui::page>

@endsection