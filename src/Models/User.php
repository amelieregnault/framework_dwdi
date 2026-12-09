<?php

declare(strict_types=1);

namespace App\Models;

use Framework\Model;

class User extends Model
{
    private string $email = "";
    private string $password = "";
    private string $roles = "";

    private array $rolesList = [];

    public function validate(): bool
    {
        if (empty($this->email)) {
            $this->addError("email", "Email is required");
        }

        if (empty($this->password)) {
            $this->addError("password", "Password is required");
        }

        if (empty($this->role)) {
            $this->addError("role", "Role is required");
        }

        return count($this->errors) === 0;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): self
    {
        $this->password = $password;

        return $this;
    }

    public function getRoles(): array
    {
        $this->rolesList = explode(",", $this->roles);
        return $this->rolesList;
    }

    public function addRoles(string $role): self
    {
        $this->rolesList[] = $role;
        $this->roles =implode(",", $this->rolesList);

        return $this;
    }
}