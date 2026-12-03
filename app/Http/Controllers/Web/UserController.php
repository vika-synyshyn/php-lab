<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private readonly UserService $service) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        return view('users.index', ['users' => $this->service->paginate()]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', User::class);

        return view('users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $this->service->create($data);

        return redirect()->route('users.index')
            ->with('success', 'Користувача успішно створено!');
    }

    public function edit(Request $request, User $user): View
    {
        $this->authorize('update', $user);

        return view('users.edit', ['user' => $user]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        $this->service->update($user, $data, $request->user());

        return redirect()->route('users.index')
            ->with('success', 'Користувача успішно оновлено!');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        try {
            $this->service->delete($user, auth()->user());
        } catch (\DomainException $exception) {
            return redirect()->route('users.index')->with('error', $exception->getMessage());
        }

        return redirect()->route('users.index')
            ->with('success', 'Користувача успішно видалено!');
    }
}
