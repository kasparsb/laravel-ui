@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">

    <div class="col-items">
        <x-ui::title class="t-4">File upload single file</x-ui::title>
        <x-ui::file-upload
            name="avatar"
            :link="route('ui::upload')"
            filePickerLabel="Select one file"
            />
    </div>

    <div class="col-items">
        <x-ui::title class="t-4">File upload single file with image preview</x-ui::title>
        <x-ui::file-upload
            name="avatar"
            :link="route('ui::upload')"
            :preview="true"
            filePickerLabel="Select one file"
            />
    </div>

    <div class="col-items">
        <x-ui::title class="t-4">File upload multiple files</x-ui::title>
        <x-ui::file-upload
            name="images"
            :multiple="true"
            :link="route('ui::upload')"
            filePickerLabel="Select multiple files"
            />
    </div>

    <div class="col-items">
        <x-ui::title class="t-4">File upload multiple files with image preview</x-ui::title>
        <x-ui::file-upload
            name="images"
            :multiple="true"
            :link="route('ui::upload')"
            :preview="true"
            filePickerLabel="Select multiple files"
            />
    </div>


    <div class="col-items">
        <x-ui::title class="t-4">Empty state</x-ui::title>
        <x-ui::file-upload
            name="images"
            :multiple="true"
            :link="route('ui::upload')"
            :preview="true"
            filePickerLabel="Select multiple files">

            <x-slot:empty-state>
                <x-ui::empty-state class="b-s-dashed bw-4">
                    <x-slot:icon>
                        <x-tabler-upload />
                    </x-slot:icon>
                    <x-slot:title>No files added</x-slot:title>
                    <x-slot:title-description>Drop files here or select files</x-slot:title-description>
                    <x-slot:button>
                        <x-ui::button>Select files</x-ui::button>
                    </x-slot:button>
                </x-ui::empty-state>
            </x-slot:empty-state>

        </x-ui::file-upload>
    </div>

    <div class="col-items">
        <x-ui::title class="t-3.5">File upload with already saved files</x-ui::title>

        @php
            $files = \Kasparsb\Ui\Models\File::whereIn('id', [139, 140, 141])->get();
        @endphp
        <x-ui::file-upload
            class="mw-112"
            name="xxx2"
            valueField="id"
            :canAdd="false"
            :canRemove="true"
            :canDownload="false"
            :multiple="true"
            :preview="true"
            :files="$files"
            />
    </div>

    <div class="col-items">
        <x-ui::title class="t-3.5">canAdd=false, no files</x-ui::title>

        @php
            $files = [];
        @endphp
        <x-ui::file-upload
            class="mw-112"
            name="xxx2"
            valueField="id"
            :canAdd="true"
            :multiple="true"
            :preview="true"
            :files="$files"
            />
    </div>

</x-ui::page>

@endsection