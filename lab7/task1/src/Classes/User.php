<?php
declare(strict_types=1);

/** Описывает пользователя. Доступ к паролю ограничен классом User. */
class User
{
    public string $name;
    public string $login;
    private string $password;

    /** Задаёт пароль без прямого обращения к приватному свойству. */
    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    /** Выводит имя и логин с экранированием для HTML. */
    public function showInfo(): void
    {
        echo 'Имя: ', htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8'),
             ', логин: ', htmlspecialchars($this->login, ENT_QUOTES, 'UTF-8');
    }
}
