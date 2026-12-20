@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond mw-112">

    <x-ui::v-stack>
        <x-ui::title class="t-4">Form custom method (delete)</x-ui::title>
        <x-ui::form
            method="post"
            :action="route('samplepostdump')">

            <x-ui::v-stack>
                <x-ui::field-text label="Name" name="name" />
                <x-ui::field-text label="Surname" name="surname" />

                <x-ui::form
                    :as-form="false"
                    method="post"
                    :action="route('samplepostdump')">
                    <x-ui::v-stack class="bg-c-300 p-2">
                        <x-ui::title class="t-4">Substitute forma iekšā īstajā formā</x-ui::title>
                        <x-ui::field-text name="substitute-field1" value="asd" />
                        <x-ui::button-outline
                            class="h-right"
                            loading="onsubmit"
                            type="submit">Submit substitute</x-ui::button-outline>
                    </x-ui::v-stack>
                </x-ui::form>

                {{-- <x-ui::button
                    type="submit"
                    class="h-right"
                    name="submitbutton"
                    loading="onsubmit"
                    value="submitbutton-value"
                    >Submit real form</x-ui::button> --}}
            </x-ui::v-stack>
        </x-ui::form>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Form custom method (delete)</x-ui::title>
        <x-ui::form
            method="delete"
            :fetch-submit="true"
            :action="route('sampledelete')">
            <x-ui::v-stack>
                <x-ui::field-text label="Name" name="name" />
                <x-ui::field-text label="Surname" name="surname" />
                <x-ui::button-danger
                    type="submit"
                    class="h-right"
                    name="submitbutton"
                    value="submitbutton-value"
                    >Delete</x-ui::button-danger>
            </x-ui::v-stack>
        </x-ui::form>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Form not as form</x-ui::title>
        <x-ui::form
            :asForm="false"
            method="post"
            :action="route('samplepostdump')">
            <x-ui::v-stack>
                <x-ui::field-text label="Name" name="name" />
                <x-ui::field-text label="Surname" name="surname" />
                <x-ui::button
                    type="submit"
                    class="h-right"
                    name="submitbutton"
                    value="submitbutton-value"
                    >Submit</x-ui::button>
            </x-ui::v-stack>
        </x-ui::form>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Basic form</x-ui::title>
        <x-ui::form method="post" :action="route('samplepostdump')">
            <x-ui::v-stack>
                <x-ui::field-text label="Name" name="name" />
                <x-ui::field-text label="Surname" name="surname" />
                <x-ui::button
                    type="submit"
                    class="h-right"
                    name="submitbutton"
                    value="submitbutton-value"
                    >Submit</x-ui::button>
            </x-ui::v-stack>
        </x-ui::form>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Form with submit button loading</x-ui::title>
        <x-ui::form method="post" :action="route('samplepostdump')">
            <x-ui::v-stack>
                <x-ui::field-text label="Name" name="name" />
                <x-ui::field-text label="Surname" name="surname" />
                <x-ui::button
                    type="submit"
                    loading="onsubmit"
                    class="h-right"
                    name="submitbutton"
                    value="submitbutton-value"
                    >Submit</x-ui::button>
            </x-ui::v-stack>
        </x-ui::form>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Multiple submit button, but different values</x-ui::title>
        <x-ui::form method="post" :action="route('samplepostdump')">
            <x-ui::v-stack>
                <x-ui::field-text label="Name" name="name" />
                <x-ui::field-text label="Surname" name="surname" />
                <x-ui::h-stack class="h-right">
                    <x-ui::button-outline
                        type="submit"
                        loading="onsubmit"
                        name="secondary-submitbutton"
                        value="secondary-submitbutton-value"
                        >Secondary submit</x-ui::button-outline>
                    <x-ui::button
                        type="submit"
                        loading="onsubmit"
                        name="submitbutton"
                        value="submitbutton-value"
                        >Submit</x-ui::button>
                </x-ui::h-stack>
            </x-ui::v-stack>
        </x-ui::form>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Submit with fetch and replace html</x-ui::title>
        <x-ui::form
            method="post"
            :action="route('post-return-form')"
            :fetchSubmit="true"
            :replaceHtml="true"
            >
            <x-ui::v-stack>
                <x-ui::field-text label="Name" name="name" />
                <x-ui::field-text label="Surname" name="surname" />
                <x-ui::button
                    type="submit"
                    class="h-right"
                    name="submitbutton"
                    value="submitbutton-value"
                    >Submit</x-ui::button>
            </x-ui::v-stack>
        </x-ui::form>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Submit with fetch and replace html, button loading</x-ui::title>
        <x-ui::form
            method="post"
            :action="route('post-return-form')"
            :fetchSubmit="true"
            :replaceHtml="true"
            >
            <x-ui::v-stack>
                <x-ui::field-text label="Name" name="name" />
                <x-ui::field-text label="Surname" name="surname" />
                <x-ui::button
                    loading="onsubmit"
                    type="submit"
                    class="h-right"
                    name="submitbutton"
                    value="submitbutton-value"
                    >Submit</x-ui::button>
            </x-ui::v-stack>
        </x-ui::form>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Replace html with full page html</x-ui::title>
        <x-ui::form
            method="post"
            :action="route('post-return-full-html')"
            :fetchSubmit="true"
            :replaceHtml="true"
            >
            <x-ui::v-stack>
                <x-ui::field-text label="Name" name="name" />
                <x-ui::field-text label="Surname" name="surname" />
                <x-ui::button
                    loading="onsubmit"
                    type="submit"
                    class="h-right"
                    name="submitbutton"
                    value="submitbutton-value"
                    >Submit</x-ui::button>
            </x-ui::v-stack>
        </x-ui::form>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Multiple submit buttons with same name. Submit with fetch and replace html, button loading</x-ui::title>
        <x-ui::form
            method="post"
            :action="route('post-return-form')"
            :fetchSubmit="true"
            :replaceHtml="true"
            >
            <x-ui::v-stack>
                <x-ui::field-text label="Name" name="name" />
                <x-ui::field-text label="Surname" name="surname" />
                <x-ui::h-stack class="h-right">
                    <x-ui::button-outline
                        type="submit"
                        loading="onsubmit"
                        name="submitbutton"
                        value="secondary-value"
                        >Secondary submit</x-ui::button-outline>
                    <x-ui::button
                        loading="onsubmit"
                        type="submit"
                        name="submitbutton"
                        value="primary-value"
                        >Submit</x-ui::button>
                </x-ui::h-stack>
            </x-ui::v-stack>
        </x-ui::form>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Replace html, some part of child element</x-ui::title>
        <x-ui::form
            method="post"
            :action="route('post-return-form')"
            :fetchSubmit="true"
            replaceHtml="[data-child-to-replace]"
            >
            <x-ui::v-stack>
                <x-ui::empty-state data-child-to-replace>
                    <x-slot:title>This will be replaced</x-slot:title>
                    <x-slot:title-description>Some other text</x-slot:title-description>
                </x-ui::empty-state>
                <x-ui::field-text label="Name" name="name" />
                <x-ui::field-text label="Surname" name="surname" />
                <x-ui::h-stack class="h-right">
                    <x-ui::button-outline
                        type="submit"
                        loading="onsubmit"
                        name="submitbutton"
                        value="secondary-value"
                        >Secondary submit</x-ui::button-outline>
                    <x-ui::button
                        loading="onsubmit"
                        type="submit"
                        name="submitbutton"
                        value="primary-value"
                        >Submit</x-ui::button>
                </x-ui::h-stack>
            </x-ui::v-stack>
        </x-ui::form>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Submit on scroll into viewport</x-ui::title>
        <x-ui::form
            class="bg-c-blue-200"
            method="post"
            :action="route('post-return-form')"
            :fetch-submit="true"
            :replace-html="true"
            loading="onreplace"
            submit="onscrollintoviewport"
            >

            Form element. When this is scolled into viewport it will submit

        </x-ui::form>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Dropdown menu with post and replace html</x-ui::title>
        <x-ui::card data-container>
            <x-slot:header>
                No dropdown menu notiks post un response uztaisīs replaceHtml
            </x-slot:header>
            <x-ui::button
                menu="menu1"
                class="h-left"
                >
                Open menu
            </x-ui::button>
        </x-ui::card>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Dropdown menu with form with action and method from opentrigger</x-ui::title>
        <x-ui::card data-container>
            <x-slot:header>
                No dropdown menu notiks post un response uztaisīs replaceHtml
            </x-slot:header>
            <x-ui::button
                menu="menu2"
                class="h-left"
                data-method="post"
                data-action="{{ route('samplepostdump') }}"
                >
                Open menu
            </x-ui::button>
        </x-ui::card>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Button which updates independent container</x-ui::title>
        <x-ui::button
            as="post"
            :link="route('post-return-form')"
            replaceHtml="[data-container2]"
            >Post and replace html</x-ui::button>
        <div>
            <div data-container2>Post results will be placed here</div>
        </div>
    </x-ui::v-stack>

    <x-ui::button-danger>
        <x-tabler-trash />
        Replace .card (POST)
    </x-ui::button-danger>

    <div class="dropdown-menu">
        <x-ui::menu-item
            class="danger"
            data-menu-item-viens
            as="post"
            :link="route('post-return-form')"
            replaceHtml="parent:[data-container]"
            replaceHtmlTarget="dropdownMenuOpenTrigger"
            >
            <x-slot:prefix>
                <x-tabler-trash />
            </x-slot:prefix>
            <x-slot:sufix>
                <div class="badge">12</div>
            </x-slot:sufix>
            Replace .card (POST)

        </x-ui::menu-item>
    </div>

</x-ui::page>





<x-ui::dropdown-menu name="menu1">
    <x-ui::menu-item
        class="danger"
        data-menu-item-viens
        as="post"
        :link="route('post-return-form')"
        replaceHtml="parent:[data-container]"
        replaceHtmlTarget="dropdownMenuOpenTrigger"
        >
        <x-slot:prefix>
            <x-tabler-trash />
        </x-slot:prefix>
        Replace .card (POST)
        <x-slot:sufix>
            <div class="badge badge-color-red-700">12</div>
        </x-slot:sufix>
    </x-ui::menu-item>
    <x-ui::menu-item
        as="post"
        :link="route('post-return-form')"
        :replaceHtml="true"
        replaceHtmlTarget="dropdownMenuOpenTrigger"
        >
        Replace menu open button  (POST)
    </x-ui::menu-item>
    <x-ui::delimiter dir="horizontal" />
    <x-ui::menu-item
        data-menu-item-viens
        as="get"
        :link="route('get-return-form')"
        replaceHtml="parent:[data-container]"
        replaceHtmlTarget="dropdownMenuOpenTrigger"
        >
        Replace .card (GET)
    </x-ui::menu-item>
    <x-ui::menu-item
        as="get"
        :link="route('get-return-form')"
        :replaceHtml="true"
        replaceHtmlTarget="dropdownMenuOpenTrigger"
        >
        Replace menu open button  (GET)
    </x-ui::menu-item>
</x-ui::dropdown-menu>

<x-ui::dropdown-menu name="menu2">

    <x-ui::form
        class="menu-content"
        methodSource="data-method"
        actionSource="data-action"
        :fetchSubmit="true"
        :replaceHtml="true"
        replaceHtmlTarget="dropdownMenuOpenTrigger"
        >
        <x-ui::v-stack>
            <x-ui::field-text label="Name" name="name" />
            <x-ui::button type="submit" loading="onsubmit">Submit</x-ui::button>
        </x-ui::v-stack>
    </x-ui::form>

</x-ui::dropdown-menu>

@endsection

@section('scripts')
<script>
    var click = window.webit.domHelpers.click;
    var DropdownMenu = window.webit.ui.DropdownMenu;

    click('[data-menu-item-viens]', (ev, menuItemEl) => {
        console.log(menuItemEl);
        console.log(DropdownMenu.getOpenTriggerByChild(menuItemEl));
    })
</script>
@endsection