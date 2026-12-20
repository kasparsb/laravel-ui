@foreach ($options as $option)
    <x-ui::option :value="$option->id">
        @php
            $info = json_decode($option->info);
        @endphp
        <div>{{ $option->ip }}  <span class="t-3 fw-b">{{ data_get($info, 'asn_name') }}</span></div>
    </x-ui::option>
@endforeach
<x-ui::pagination
    class="h-right"
    :paginator="$options"
    data-options-pagination
    :hideNav="false"
    currentPageVariant="ghost"
    navVariant="outline"
    onEachSide="0"
    onEdges="0"
    />