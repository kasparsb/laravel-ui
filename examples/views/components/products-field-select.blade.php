<x-ui::field-select
    label="Product 1"
    name="products[]"
    :source-url="route('optionslist-variable')"
    source-load-frequency="always"
    source-form-data="parent:form"
    source-self-name="0"
    />