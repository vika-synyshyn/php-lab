<x-form.input
    name="country"
    label="Країна"
    :value="$destination->country ?? ''"
    maxlength="255"
    required
/>

<x-form.input
    name="region"
    label="Регіон"
    :value="$destination->region ?? ''"
    maxlength="255"
    required
/>

<x-form.input
    name="city"
    label="Місто"
    :value="$destination->city ?? ''"
    maxlength="255"
    required
/>
