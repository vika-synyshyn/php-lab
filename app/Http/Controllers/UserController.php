<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $users = User::paginate(10);

        return view('users.index', compact('users'));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', User::class);

        return view('users.create');
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $validated = $request->validated();

        User::create($validated);

        return redirect()->route('users.index')
            ->with('success', 'Користувача успішно створено!');
    }

    public function edit(Request $request, User $user): View
    {
        $this->authorize('update', $user);

        return view('users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $validated = $request->validated();

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        if ($request->user()->id === $user->id && $validated['role'] !== 'admin') {
            return redirect()->route('users.index')
                ->with('error', 'Не можна змінити власну роль адміністратора.');
        }

        $user->update($validated);

        return redirect()->route('users.index')
            ->with('success', 'Користувача успішно оновлено!');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        if ($request->user()->id === $user->id) {
            return redirect()->route('users.index')
                ->with('error', 'Не можна видалити власний обліковий запис.');
        }

        if (
            $user->tours()->exists() ||
            $user->bookings()->exists() ||
            $user->moderationRecords()->exists()
        ) {
            return redirect()->route('users.index')
                ->with('error', 'Користувач має пов’язані записи.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Користувача успішно видалено!');
    }
}
