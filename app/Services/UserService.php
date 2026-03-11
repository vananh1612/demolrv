<?php

namespace App\Services;

use Illuminate\Support\Facades\Hash;
use App\Repositories\UserRepository;
use App\DTOs\CreateUserDto;
use App\DTOs\UpdateUserDto;

class UserService
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function create(CreateUserDto $dto)
    {
        return $this->userRepository->create([
            'name' => $dto->name,
            'email' => $dto->email,
            'password' => Hash::make($dto->password)
        ]);
    }

    public function update($id, UpdateUserDto $dto)
    {
        return $this->userRepository->update($id, [
            'name' => $dto->name,
            'email' => $dto->email,
            'password' => Hash::make($dto->password)
        ]);
    }

    public function delete($id)
    {
        return $this->userRepository->delete($id);
    }

    public function find($id)
    {
        return $this->userRepository->findById($id);
    }
    public function findAll(){
        return $this->userRepository->findAll();
    }
}