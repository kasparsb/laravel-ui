@extends('layout')

@section('content')

<x-ui::page class="h-center v-center">


    <x-ui::card class="w-112">
        <x-slot:title>ZIŅO</x-slot:title>
        <x-slot:title-description>Tavas ziņas mūsu ziņās.</x-slot:title-description>


        <x-ui::v-stack>
            <p class="t-4">Sūti mums savas bildes un video no karstāko notikumu vietām un nokļūsti LA.LV un TV24!</p>

            <x-ui::file-upload
                data-emptystate
                name="asd"
                :multiple="true"
                filePickerLabel="Pievienot failus"
                />
        </x-ui::v-stack>
    </x-ui::card>


    <x-ui::card class="w-112 style-red">
        <x-slot:title>ZIŅO</x-slot:title>
        <x-slot:title-description>Tavas ziņas mūsu ziņās.</x-slot:title-description>


        <x-ui::v-stack>
            <p class="t-4">Sūti mums savas bildes un video no karstāko notikumu vietām un nokļūsti LA.LV un TV24!</p>

            <x-ui::file-upload
                data-emptystate
                name="asd"
                :multiple="true"
                filePickerLabel="Pievienot failus"
                />
        </x-ui::v-stack>
    </x-ui::card>


    <x-ui::card class="w-112 style-black">
        <x-slot:title>ZIŅO</x-slot:title>
        <x-slot:title-description>Tavas ziņas mūsu ziņās.</x-slot:title-description>


        <x-ui::v-stack>
            <p class="t-4">Sūti mums savas bildes un video no karstāko notikumu vietām un nokļūsti LA.LV un TV24!</p>

            <x-ui::file-upload
                data-emptystate
                name="asd"
                :multiple="true"
                filePickerLabel="Pievienot failus"
                />
        </x-ui::v-stack>
    </x-ui::card>

</x-ui::page>

<style>
    .style-red {
        background-color: #dd2b30;
        color: #fff;
    }
    .style-red .title-description {
        color: #fff;
    }

    .style-black {
        background-color: #000;
        color: #fff;
    }
    .style-red .title-description {
        color: #fff;
    }
</style>
@endsection