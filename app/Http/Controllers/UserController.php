<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use App\Http\Requests\StoreUserRequest;
use App\DTOs\CreateUserDto;
use App\DTOs\UpdateUserDto;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index()
    {
        $users = $this->userService->findAll();

        return view('index', compact('users'));
    }

    public function show($id)
    {
        $user = $this->userService->find($id);

        return view('index', compact('user'));
    }

    public function store(StoreUserRequest $request)
    {
        $dto = new CreateUserDto(
            $request->name,
            $request->email,
            $request->password
        );

        $user = $this->userService->create($dto);

        return redirect()->route('index')
            ->with('success', 'User created successfully');
    }

    public function update(Request $request, $id)
    {
        $dto = new UpdateUserDto(
            $request->name,
            $request->email,
            $request->password
        );

        $this->userService->update($id, $dto);

        return redirect()->route('index')
            ->with('success', 'User updated successfully');
    }

    public function destroy($id)
    {
        $this->userService->delete($id);

        return redirect()->route('index')
            ->with('success', 'User deleted');
    }
}