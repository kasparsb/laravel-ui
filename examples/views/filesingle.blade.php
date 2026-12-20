@extends('layout')

@section('content')
<x-ui::page class="scroll-beyond">


    <x-ui::v-stack>
        <x-ui::title class="t-5">With file placeholders</x-ui::title>
        <div class="col-items mw-112">
            <x-ui::title class="t-3.5">Ready, file placeholders</x-ui::title>
            <x-ui::file-upload-single-file
                state="ready"
                fileName="asdasdasd.txt"
                fileDescription="18.34322Mb"
                progress="60"
                />
        </div>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-3.5">Uploading, file placeholders</x-ui::title>
        <x-ui::file-upload-single-file
            class="mw-112"
            state="uploading"
            fileName="asdasdasd.txt"
            fileDescription="127Tb"
            progress="60"
            />
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-3.5">Failed, file placeholders</x-ui::title>
        <x-ui::file-upload-single-file
            class="mw-112"
            state="failed"
            fileName="asdasdasd.txt"
            fileDescription="251.34322Mb"
            progress="60"
            error="Content too large"
            />
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-3.5">Completed, file placeholders</x-ui::title>
        <x-ui::file-upload-single-file
            class="mw-112"
            state="completed"
            fileName="asdasdasd.txt"
            fileDescription="18.34322Mb"
            progress="100"
            />
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-3.5">Completed, can download, file placeholders</x-ui::title>
        <x-ui::file-upload-single-file
            class="mw-112"
            state="completed"
            fileName="asdasdasd.txt"
            fileDescription="18.34322Mb"
            progress="100"
            :canDownload="true"
            />
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-3.5">Completed, can download, can remove, file placeholders</x-ui::title>
        <x-ui::file-upload-single-file
            class="mw-112"
            state="completed"
            fileName="asdasdasddfghdfghwertxcvbnsdfsdfweasdasdrwer.txt"
            fileDescription="18.34322Mb"
            progress="100"
            :canDownload="true"
            :canRemove="true"
            />
    </x-ui::v-stack>

    @php
        $file = \Kasparsb\Ui\Models\File::find(90);
    @endphp

    <x-ui::v-stack>
        <x-ui::title class="t-5">With file model</x-ui::title>
        <div class="col-items">
            <x-ui::title class="t-3.5">Can download</x-ui::title>
            <x-ui::file-upload-single-file
                class="mw-112"
                name="xxx"
                :canDownload="true"
                :file="$file"
                />
    </x-ui::v-stack>

    @php
        $pdfFile = \Kasparsb\Ui\Models\File::find(141);
    @endphp
    <x-ui::v-stack>
        <x-ui::title class="t-3.5">Pdf preview</x-ui::title>
        <x-ui::file-upload-single-file
            class="mw-112"
            name="xxx"
            :canDownload="true"
            :preview="true"
            :file="$pdfFile"
            />
    </x-ui::v-stack>

    @php
        $videoFile = \Kasparsb\Ui\Models\File::find(139);
    @endphp
    <x-ui::v-stack>
        <x-ui::title class="t-3.5">Video preview</x-ui::title>
        <x-ui::file-upload-single-file
            class="mw-112"
            name="xxx"
            :canDownload="true"
            :preview="true"
            :file="$videoFile"
            />
    </x-ui::v-stack>

    @php
        $imageFile = \Kasparsb\Ui\Models\File::find(140);
    @endphp
    <x-ui::v-stack>
        <x-ui::title class="t-3.5">Image preview</x-ui::title>
        <x-ui::file-upload-single-file
            class="mw-112"
            name="xxx"
            :canDownload="true"
            :preview="true"
            :file="$imageFile"
            />
    </x-ui::v-stack>

</x-ui::page>
@endsection