<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Хранит данные пользователя. Пароль доступен только внутри класса.
 */
class User
{
    /**
     * @param string $name     Имя для вывода на странице.
     * @param string $login    Логин пользователя.
     * @param string $password Учебный пароль, который не выводится на страницу.
     */
    public function __construct(
        public string $name,
        public string $login,
        private string $password
    ) {
    }

    /** Выводит имя и логин с экранированием для HTML. */
    public function showInfo(): void
    {
        echo 'Имя: ', htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8'),
             ', логин: ', htmlspecialchars($this->login, ENT_QUOTES, 'UTF-8');
    }

    /** Сообщает, какой объект уничтожен. */
    public function __destruct()
    {
        echo '<p>Пользователь ', htmlspecialchars($this->login, ENT_QUOTES, 'UTF-8'),
             ' удален</p>', PHP_EOL;
    }
}
