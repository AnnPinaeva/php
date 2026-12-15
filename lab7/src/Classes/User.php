<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Пользователь с открытыми именем и логином и закрытым паролем.
 */
class User
{
    public function __construct(
        public string $name,
        public string $login,
        private string $password
    ) {
    }

    public function showInfo(): void
    {
        echo 'Имя: ', htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8'),
             ', логин: ', htmlspecialchars($this->login, ENT_QUOTES, 'UTF-8');
    }

    public function __destruct()
    {
        echo '<p>Пользователь ', htmlspecialchars($this->login, ENT_QUOTES, 'UTF-8'),
             ' удален</p>', PHP_EOL;
    }
}
