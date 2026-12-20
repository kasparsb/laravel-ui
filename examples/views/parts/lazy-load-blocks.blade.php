@for ($index = $startIndex; $index < ($startIndex + $count); $index++)
    <div class="bg-c-blue-200 p-4">{{ $index }}</div>
@endfor

@if ($index < 100)
<x-ui::form
    :action="route('lazy-load-blocks')"
    method="post"
    :replace-html="true"
    :fetch-submit="true"
    submit="onscrollintoviewport"
    >
    <input type="text" name="startindex" value="{{ ++$index }}" />
</x-ui::form>
@else
<div>Max 100</div>
@endif