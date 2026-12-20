@extends ('layout-showcase')

@section('content')

<x-ui::v-stack class="gap-12">

<div class="w-128">
    <x-ui::button-outline
        data-dropdown-menu-trigger="dom.nextSibling"
        data-dropdown-menu-show="onclick"
        data-dropdown-menu-hide="_auto"

        data-dropdown-menu-position-at=""
        data-dropdown-menu-position-at-dir="left bottom"
        data-dropdown-menu-position-dir="right bottom"
        data-dropdown-menu-position-y-offset="4"
        >
        Select product
        <input type="text" />
    </x-ui::button-outline>

    <x-ui::dropdown-menu data-field-select-options-menu :tabIndex="false">
        <div
            class="options"
            data-source-url="{{ route('project-options.index') }}"
            data-has-loading>

            <div data-field-select-options-container>
                <div role="list" tabindex="-1">
                    asdasdasd
                </div>
            </div>

        </div>
    </x-ui::dropdown-menu>
</div>


<div class="w-128">
    <x-ui::field-text
        data-dropdown-menu-trigger="fortextfield"
        data-dropdown-menu-show="onclick"
        data-dropdown-menu-hide="_auto"

        data-dropdown-menu-position-at=""
        data-dropdown-menu-position-at-dir="left bottom"
        data-dropdown-menu-position-dir="right bottom"
        data-dropdown-menu-position-y-offset="4"

        />

    <x-ui::dropdown-menu data-field-select-options-menu :tabIndex="false" name="fortextfield">
        <div
            class="options"
            data-source-url="{{ route('project-options.index') }}"
            data-has-loading>

            <div data-field-select-options-container>
                <div role="list" tabindex="-1">
                    asdasdasd
                </div>
            </div>

        </div>
    </x-ui::dropdown-menu>
</div>

</x-ui::v-stack>

@endsection


@section('scripts')
<script>
let q = window.webit.domHelpers.q;
let clickp = window.webit.domHelpers.clickp;
let clone = window.webit.domHelpers.clone;
let append = window.webit.domHelpers.append;

</script>
@endsection