@extends('layout')

@section('scripts')
<script>
    // let Tabs = window.webit.ui.Tabs;
    // Tabs.onChange('tab1', (selectedTabName, tabsEl) => {
    //     console.log(tabsEl, selectedTabName);
    // })
</script>
@endsection

@section('content')

<x-ui::page class="scroll-beyond">

    <form method="post" action="{{ route('samplepostdump') }}">
        <x-ui::v-stack>
            <x-ui::title class="t-4">Tabs as input=type radio</x-ui::title>
            <x-ui::tabs name="active-tab" selected="text">
                <x-ui::tab name="text" as="radio">Teksts</x-ui::tab>
                <x-ui::tab name="image" as="radio">Attēls</x-ui::tab>
                <x-ui::tab name="video" as="radio">Video</x-ui::tab>
            </x-ui::tabs>
            <x-ui::button class="h-right" type="submit" loading="onsubmit">Submit</x-ui::button>
        </x-ui::v-stack>
    </form>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Minimal tabs, no selected no names</x-ui::title>
        <x-ui::tabs selected="text">
            <x-ui::tab name="text">Teksts</x-ui::tab>
            <x-ui::tab name="image">Attēls</x-ui::tab>
            <x-ui::tab name="video">Video</x-ui::tab>
        </x-ui::tabs>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Only tabs, without tab content and onChage event</x-ui::title>
        <x-ui::tabs selected="image" name="tab1">
            <x-ui::tab name="text">Teksts</x-ui::tab>
            <x-ui::tab name="image">Attēls</x-ui::tab>
            <x-ui::tab name="video">Video</x-ui::tab>
        </x-ui::tabs>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Tabs with icons</x-ui::title>
        <x-ui::tabs selected="image">
            <x-ui::tab name="text">
                <x-tabler-file-text />
                Teksts
            </x-ui::tab>
            <x-ui::tab name="image">
                <x-tabler-photo />
                Attēls
            </x-ui::tab>
            <x-ui::tab name="video">
                <x-tabler-video />
                Video
            </x-ui::tab>
        </x-ui::tabs>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Tabs with only icons</x-ui::title>
        <x-ui::tabs selected="image">
            <x-ui::tab name="text">
                <x-tabler-file-text />
            </x-ui::tab>
            <x-ui::tab name="image">
                <x-tabler-photo />
            </x-ui::tab>
            <x-ui::tab name="video">
                <x-tabler-video />
            </x-ui::tab>
        </x-ui::tabs>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Tabs with large icons</x-ui::title>
        <x-ui::tabs selected="image">
            <x-ui::tab name="text" class="icon-large">
                <x-tabler-file-text />
                Teksts
            </x-ui::tab>
            <x-ui::tab name="image" class="icon-large">
                <x-tabler-photo />
                Attēls
            </x-ui::tab>
            <x-ui::tab name="video" class="icon-large">
                <x-tabler-video />
                Video
            </x-ui::tab>
        </x-ui::tabs>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Tabs with only large icons</x-ui::title>
        <x-ui::tabs selected="image">
            <x-ui::tab name="text" class="icon-large icon">
                <x-tabler-file-text />
            </x-ui::tab>
            <x-ui::tab name="image" class="icon-large icon">
                <x-tabler-photo />
            </x-ui::tab>
            <x-ui::tab name="video" class="icon-large icon" :disabled="true">
                <x-tabler-video />
            </x-ui::tab>
        </x-ui::tabs>
    </x-ui::v-stack>

    <form class="col-items" method="post" action="{{ route('samplepostdump') }}">

        <div>
            <x-ui::title class="t-4">Tabs with tab content</x-ui::title>
            <x-ui::title-description>All inputs in all tab content will be posted</x-ui::title-description>
        </div>

        <x-ui::tabs selected="tab1:image">
            <x-ui::tab name="tab1:text">Teksts</x-ui::tab>
            <x-ui::tab name="tab1:image">Attēls</x-ui::tab>
            <x-ui::tab name="tab1:video">Video</x-ui::tab>

            <x-slot:content class="mt-4">
                <x-ui::tab-content tab-name="tab1:text">
                    <x-ui::card>
                        <x-slot:title class="t-4">Text tab 1</x-slot>
                        <div class="col-items">
                            <x-ui::field-text label="Title" name="title" value="title" />
                            <x-ui::field-textarea label="Description" name="description" value="description" />
                        </div>
                    </x-ui::card>
                </x-ui::tab-content>
                <x-ui::tabcontent tab-name="tab1:image">
                    <x-ui::card>
                        <x-slot:title class="t-4">Image tab 1</x-slot>
                        <div class="col-items">
                            <x-ui::field-text label="Image title" name="image_title" value="image title" />
                        </div>
                    </x-ui::card>
                </x-ui::tab-content>
                <x-ui::tabcontent tab-name="tab1:video">
                    <x-ui::card>
                        <x-slot:title class="t-4">Video tab 1</x-slot>
                        <div class="col-items">
                            <x-ui::field-text label="Video title" name="video_title" value="video title" />
                        </div>
                    </x-ui::card>
                </x-ui::tab-content>
            </x-slot:content>
        </x-ui::tabs>


        <x-ui::button>Submit</x-ui::button>
    </form>

    <form class="col-items" method="post" action="{{ route('samplepostdump') }}">
        <div>
            <x-ui::title class="t-4">Tabs with disabled inputs in inactive tab content</x-ui::title>
            <x-ui::title-description>All inputs in disabled tab content are disabled and they wont be posted</x-ui::title-description>
        </div>

        <x-ui::tabs selected="tab2:image">
            <x-ui::tab name="tab2:text">Teksts</x-ui::tab>
            <x-ui::tab name="tab2:image">Attēls</x-ui::tab>
            <x-ui::tab name="tab2:video">Video</x-ui::tab>

            <x-slot:content>
                <x-ui::tab-content tab-name="tab2:text" :disable-inputs="true">
                    <x-ui::card>
                        <x-slot:title class="t-4">Text tab 2</x-slot>
                        <div class="col-items">
                            <x-ui::field-text label="Name" name="name" value="name text" />
                            <x-ui::field-text label="Surname" name="surname" value="surname text" />
                            <x-ui::field-text label="Type" name="type" value="text" />
                            <x-ui::field-text label="Always disabled" name="always_disabled" value="disabled" :disabled="true" />
                        </div>
                    </x-ui::card>
                </x-ui::tab-content>
                <x-ui::tabcontent tab-name="tab2:image" :disable-inputs="true">
                    <x-ui::card>
                        <x-slot:title class="t-4">Image tab 2</x-slot>
                        <div class="col-items">
                            <x-ui::field-text label="Name" name="name" value="name image" />
                            <x-ui::field-text label="Surname" name="surname" value="surname image" />
                            <x-ui::field-text label="Type" name="type" value="image" />
                            <x-ui::field-text label="Always disabled image" name="always_disabled_image" value="disabled" :disabled="true" />
                        </div>
                    </x-ui::card>
                </x-ui::tab-content>
                <x-ui::tabcontent tab-name="tab2:video" :disable-inputs="true">
                    <x-ui::card>
                        <x-slot:title class="t-4">Video tab 2</x-slot>
                        <div class="col-items">
                            <x-ui::field-text label="Name" name="name" value="name video" />
                            <x-ui::field-text label="Surname" name="surname" value="surname video" />
                            <x-ui::field-text label="Type" name="type" value="video" />
                        </div>
                    </x-ui::card>
                </x-ui::tab-content>
            </x-slot:content>
        </x-ui::tabs>


        <x-ui::button>Submit</x-ui::button>
    </form>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Tabs as links</x-ui::title>
        <x-ui::tabs selected="{{ $selectedTab }}">
            <x-ui::tab as="link" link="{{ route('tabs', 'tab3:text') }}" name="tab3:text">Teksts</x-ui::tab>
            <x-ui::tab as="link" link="{{ route('tabs', 'tab3:image') }}" name="tab3:image">Attēls</x-ui::tab>
            <x-ui::tab as="link" link="{{ route('tabs', 'tab3:video') }}" name="tab3:video" :disabled="true">Video</x-ui::tab>

            <x-slot:content>
                <x-ui::tab-content tab-name="tab3:text">
                    <x-ui::card>
                        Text tab 3
                    </x-ui::card>
                </x-ui::tab-content>
                <x-ui::tabcontent tab-name="tab3:image">
                    <x-ui::card>
                        Image tab 3
                    </x-ui::card>
                </x-ui::tab-content>
                <x-ui::tabcontent tab-name="tab3:video">
                    <x-ui::card>
                        Video tab 3
                    </x-ui::card>
                </x-ui::tab-content>
            </x-slot:content>
        </x-ui::tabs>
    </x-ui::v-stack>


    <x-ui::v-stack>
        <x-ui::title class="t-4">Tabs plain content</x-ui::title>
        <x-ui::tabs selected="tab5:text">
            <x-ui::tab name="tab5:text">Teksts</x-ui::tab>
            <x-ui::tab name="tab5:image">Attēls</x-ui::tab>
            <x-ui::tab name="tab5:video">Video</x-ui::tab>

            <x-slot:content class="mt-10">
                <x-ui::tab-content tab-name="tab5:text">

                        Text tab 3

                </x-ui::tab-content>
                <x-ui::tabcontent tab-name="tab5:image">

                        Image tab 3

                </x-ui::tab-content>
                <x-ui::tabcontent tab-name="tab5:video">

                        Video tab 3

                </x-ui::tab-content>
            </x-slot:content>
        </x-ui::tabs>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Tabs with field select as tabs switch</x-ui::title>

        <x-ui::card class="compact">
            <x-ui::v-stack>
                <x-ui::field-select
                    as="tabs-switch:tabs5"
                    class="w-52"
                    value="tab5:text">
                    <x-ui::option value="tab5:text">Teksts</x-ui::option>
                    <x-ui::option value="tab5:image">Attēls</x-ui::option>
                    <x-ui::option value="tab5:video">Video</x-ui::option>
                </x-ui::field-select>

                <x-ui::tabs selected="tab5:text" name="tabs5">
                    {{-- <x-ui::tab name="tab5:text">Teksts</x-ui::tab>
                    <x-ui::tab name="tab5:image">Attēls</x-ui::tab>
                    <x-ui::tab name="tab5:video">Video</x-ui::tab> --}}

                    <x-slot:content>
                        <x-ui::tab-content tab-name="tab5:text" class="t-3.5">

                                Text tab

                        </x-ui::tab-content>
                        <x-ui::tabcontent tab-name="tab5:image" class="t-3.5">

                                Image tab

                        </x-ui::tab-content>
                        <x-ui::tabcontent tab-name="tab5:video" class="t-3.5">

                                Video tab

                        </x-ui::tab-content>
                    </x-slot:content>
                </x-ui::tabs>
            </x-ui::v-stack>
        </x-ui::card>
    </x-ui::v-stack>

</x-ui::page>

@endsection
