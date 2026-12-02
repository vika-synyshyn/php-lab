<x-form.input
    name="full_name"
    label="Повне ім’я"
    :value="$user->full_name ?? ''"
    maxlength="255"
    required
/>

<x-form.input
    name="email"
    label="Електронна адреса"
    type="email"
    :value="$user->email ?? ''"
    maxlength="255"
    required
/>

<x-form.input
    name="password"
    label="Пароль"
    type="password"
    minlength="8"
    maxlength="72"
    autocomplete="new-password"
    :required="!isset($user)"
/>

@isset($user)
    <p class="text-muted">
        Залиште пароль порожнім, якщо не потрібно його змінювати.
    </p>
@endisset

<x-form.select
    name="role"
    label="Роль користувача"
    :options="[
        'customer' => 'Клієнт',
        'manager' => 'Менеджер',
        'admin' => 'Адміністратор'
    ]"
    :value="$user->role ?? 'customer'"
    required
/>
