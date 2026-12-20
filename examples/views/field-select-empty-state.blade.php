@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">

    <x-ui::field-select
        :searchable="true"

        value=""
        >
        <x-slot:empty-state class="p-4">
            <x-ui::empty-state class="bw-0">
                <x-slot:title>No records</x-slot:title>
                <x-slot:title-description>
                    Create new record
                </x-slot:title-description>
            </x-ui::empty-state>
            <x-ui::form
                method="post"
                :action="route('create-options-items')"
                :fetch-submit="true"
                :replace-html="false"
                :reset-form-after-submit="true">
                <x-ui::v-stack>
                    <x-ui::field-text
                        label="Value"
                        name="value" />
                    <x-ui::button
                        loading="onsubmit"
                        class="h-right"
                        type="submit"
                        >Submit</x-ui::button>
                </x-ui::v-stack>
            </x-ui::form>
        </x-slot:empty-state>
    </x-ui::field-select>

</x-ui::page>

@endsection