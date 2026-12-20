@extends ('layout-showcase')

@section('content')

@fragment('ip-card-container')
<x-ui::container
    loading="onreplace"
    loading-style="custom-spinner"
    data-ip-card
    >
    <x-ui::card class="w-96">
        <x-ui::h-stack class="v-top h-space-between">

            <x-ui::v-stack class="gap-1">
                <x-ui::h-stack class="v-center">
                    <x-ui::spinner data-custom-spinner />
                    @if (isset($req))
                        @if ($req->hours)
                        <div class="badge badge-color-red">{{ $req->hours }}</div>
                        @endif
                        <div class="badge badge-color-green">{{ $req->method() }}</div>
                    @endif
                    <span class="fw-b t-3.5">213.226.141.108</span>
                </x-ui::h-stack>
                <span class="t-3.5 c-muted">UAB Bite Lietuva LV</span>
            </x-ui::v-stack>

            <x-ui::button-outline
                class="icon"
                menu="ip-card-menu"
                data-ip-ban-route="{{ route('showcase-post', ['fragment' => 'ip-card-container']) }}"
                >
                <x-tabler-dots />
            </x-ui::button-outline>
        </x-ui::h-stack>

    </x-ui::card>
</x-ui::container>
@endfragment

@fragment('ip-card-card')
<div>
    <x-ui::card
        class="w-96"
        loading="onreplace"
        loading-style="custom-spinner"
        data-ip-card
        >
        <x-ui::h-stack class="v-top h-space-between">

            <x-ui::v-stack class="gap-1">
                <x-ui::h-stack class="v-center">
                    <x-ui::spinner data-custom-spinner />
                    @if (isset($req))
                        @if ($req->hours)
                        <div class="badge badge-color-red">{{ $req->hours }}</div>
                        @endif
                        <div class="badge badge-color-green">{{ $req->method() }}</div>
                    @endif
                    <span class="fw-b t-3.5">213.226.141.108</span>
                </x-ui::h-stack>
                <span class="t-3.5 c-muted">UAB Bite Lietuva LV</span>
            </x-ui::v-stack>

            <x-ui::button-outline
                class="icon"
                menu="ip-card-menu"
                data-ip-ban-route="{{ route('showcase-post', ['fragment' => 'ip-card-card']) }}"
                >
                <x-tabler-dots />
            </x-ui::button-outline>
        </x-ui::h-stack>
    </x-ui::card>
</div>
@endfragment

@fragment('ip-card-card-default-loading-style')
<div>
    <x-ui::card
        class="w-96"
        loading="onreplace"
        data-ip-card
        >
        <x-ui::h-stack class="v-top h-space-between">

            <x-ui::v-stack class="gap-1">
                <x-ui::h-stack class="v-center">
                    @if (isset($req))
                        @if ($req->hours)
                        <div class="badge badge-color-red">{{ $req->hours }}</div>
                        @endif
                        <div class="badge badge-color-green">{{ $req->method() }}</div>
                    @endif
                    <span class="fw-b t-3.5">213.226.141.108</span>
                </x-ui::h-stack>
                <span class="t-3.5 c-muted">UAB Bite Lietuva LV</span>
            </x-ui::v-stack>

            <x-ui::button-outline
                class="icon"
                menu="ip-card-menu"
                data-ip-ban-route="{{ route('showcase-post', ['fragment' => 'ip-card-card-default-loading-style']) }}"
                >
                <x-tabler-dots />
            </x-ui::button-outline>
        </x-ui::h-stack>
    </x-ui::card>
</div>
@endfragment

@fragment('ip-card-container-default-loading-style')
<x-ui::container
    loading="true">
    <x-ui::card
        class="w-96"
        loading="onreplace"
        data-ip-card
        >
        <x-ui::h-stack class="v-top h-space-between">

            <x-ui::v-stack class="gap-1">
                <x-ui::h-stack class="v-center">
                    @if (isset($req))
                        @if ($req->hours)
                        <div class="badge badge-color-red">{{ $req->hours }}</div>
                        @endif
                        <div class="badge badge-color-green">{{ $req->method() }}</div>
                    @endif
                    <span class="fw-b t-3.5">213.226.141.108</span>
                </x-ui::h-stack>
                <span class="t-3.5 c-muted">UAB Bite Lietuva LV</span>
            </x-ui::v-stack>

            <x-ui::button-outline
                class="icon"
                menu="ip-card-menu"
                data-ip-ban-route="{{ route('showcase-post', ['fragment' => 'ip-card-container-default-loading-style']) }}"
                >
                <x-tabler-dots />
            </x-ui::button-outline>
        </x-ui::h-stack>
    </x-ui::card>
</x-ui::container>
@endfragment

<x-ui::dropdown-menu name="ip-card-menu">
    <div class="menu-content">
        <x-ui::v-stack>
            <x-ui::title class="t-3.5">IP address actions</x-ui::title>

            <x-ui::form
                method="post"
                action-source="data-ip-ban-route"
                replace-html="parent:[data-ip-card]"
                replace-html-target="dropdownMenuOpenTrigger"
                :reset-form-after-submit="true"
                menu-hide="aftersubmit"
                >
                <x-ui::h-stack>
                    <x-ui::field-select value="24" name="hours">
                        <x-ui::option value="24">1 diena</x-ui::option>
                        <x-ui::option value="168">Nedēļa</x-ui::option>
                        <x-ui::option value="-1">Forever</x-ui::option>
                    </x-ui::field-select>
                    <x-ui::button-danger
                        type="submit"
                        loading="onsubmit">
                        <x-tabler-ban />
                        Ban
                    </x-ui::button-danger>
                </x-ui::h-stack>
            </x-ui::form>

            <x-ui::delimiter dir="horizontal" />

            <x-ui::button-outline
                as="post"
                link-source="data-ip-ban-route"
                replace-html="parent:[data-ip-card]"
                replace-html-target="dropdownMenuOpenTrigger"
                menu-hide="onsubmit"
                >
                <x-tabler-trash />
                POST
            </x-ui::button-outline>

            <x-ui::button-outline
                as="get"
                link-source="data-ip-ban-route"
                replace-html="parent:[data-ip-card]"
                replace-html-target="dropdownMenuOpenTrigger"
                menu-hide="onsubmit"
                >
                <x-tabler-trash />
                GET
            </x-ui::button-outline>

            <x-ui::button-outline
                as="delete"
                link-source="data-ip-ban-route"
                replace-html="parent:[data-ip-card]"
                replace-html-target="dropdownMenuOpenTrigger"
                menu-hide="aftersubmit"
                loading="onclick"
                >
                <x-tabler-trash />
                DELETE
            </x-ui::button-outline>

        </x-ui::v-stack>
    </div>
</x-ui::dropdown-menu>


@endsection


@section('scripts')
<script>
let q = window.webit.domHelpers.q;
let clickp = window.webit.domHelpers.clickp;
let clone = window.webit.domHelpers.clone;
let append = window.webit.domHelpers.append;


clickp('[name=clone]', () => {

    append(q('#a'), clone(q('#clonable')))
})
</script>
@endsection