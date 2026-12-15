<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Пользователь с дополнительной ролью в системе.
 */
class SuperUser extends User
{
    public function __construct(
        string $name,
        string $login,
        string $password,
        public string $role
    ) {
        parent::__construct($name, $login, $password);
    }

    public function showInfo(): void
    {
        parent::showInfo();
        echo ', роль: ', htmlspecialchars($this->role, ENT_QUOTES, 'UTF-8');
    }
}
