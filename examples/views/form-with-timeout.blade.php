<x-ui::form
    data-test-form
    submitAfterMs="2000"
    :asForm="false"
    method="post"
    :fetchSubmit="true"
    :replaceHtml="true"
    :action="route('post-return-form-with-timeout')">
    <x-ui::v-stack>
        <x-ui::field-text label="Counter" name="counter" :value="intval($req->counter) + 1" />
        <x-ui::field-text label="Name" name="name" :value="$req->name" />
        <x-ui::field-text label="Surname" name="surname" :value="$req->surname" />
        <x-ui::button loading="onsubmit" class="h-right">Submit</x-ui::button>
    </x-ui::v-stack>
</x-ui::form>