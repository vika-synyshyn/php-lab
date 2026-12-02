<x-form.input
    name="name"
    label="Назва категорії"
    type="text"
    :value="$category->name ?? ''"
    maxlength="255"
    required
/>
