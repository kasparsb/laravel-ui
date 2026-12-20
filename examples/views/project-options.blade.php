@foreach ($projects as $project)
<x-ui::option :value="$project->id">{{ $project->name }}</x-ui::option>
@endforeach
<x-ui::pagination
    data-options-pagination
    :paginator="$projects"
    />