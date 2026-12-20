@extends('layout-showcase')

@section('content')



    <x-ui::v-stack class="gap-8">

        <x-ui::form method="get" :action="route('lasearch.index')">
            <x-ui::h-stack>
                <x-ui::field-text placeholder="Meklēt..." name="q" :value="$q">
                    <x-slot:sufix>
                        <x-ui::button-ghost
                            class="icon small"
                            loading="onsubmit">
                            <x-tabler-search />
                        </x-ui::button-ghost>
                    </x-slot:sufix>
                </x-ui::field-text>
            </x-ui::h-stack>
        </x-ui::form>

        <x-ui::h-stack class="h-space-between">
            <div class="t-3.5">
                {{ number_format($posts->total()) }}
            </div>
            <x-ui::pagination :paginator="$posts" />
        </x-ui::h-stack>

        <x-ui::h-stack class="nowrap gap-8">

            <x-ui::table :rows="$posts" class="w-1/2">
                <x-ui::table-col name="type">Type</x-ui::table-col>
                <x-ui::table-col name="title">Title</x-ui::table-col>
                <x-ui::table-col name="link" v="lasearch.link">Link</x-ui::table-col>
            </x-ui::table>

            <div id="post-content" class="v-top w-1/2"></div>

        </x-ui::h-stack>

        <x-ui::pagination :paginator="$posts" />
    </x-ui::v-stack>



@endsection

@section('scripts')
<script>
let clickp = window.webit.domHelpers.clickp;
let get = window.webit.domHelpers.get;
let q = window.webit.domHelpers.q;
clickp('[name=openarticle]', (ev, linkEl) => {
    get(linkEl.dataset.postContentLink)
        .then(postContentHtml => {
            q('#post-content').innerHTML = postContentHtml
        })
})
</script>
@endsection