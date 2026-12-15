<?php
declare(strict_types=1);

namespace App\Classes;

require_once __DIR__ . '/User.php';

/**
 * Пользователь с дополнительной ролью в системе.
 */
class SuperUser extends User
{
    /**
     * @param string $name     Имя для вывода на странице.
     * @param string $login    Логин пользователя.
     * @param string $password Учебный пароль, который не выводится на страницу.
     * @param string $role     Роль в системе.
     */
    public function __construct(
        string $name,
        string $login,
        string $password,
        public string $role
    ) {
        parent::__construct($name, $login, $password);
    }

    /** Дополняет вывод родительского метода ролью пользователя. */
    public function showInfo(): void
    {
        parent::showInfo();
        echo ', роль: ', htmlspecialchars($this->role, ENT_QUOTES, 'UTF-8');
    }
}
