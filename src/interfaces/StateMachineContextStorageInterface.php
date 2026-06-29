<?php

namespace fsm\interfaces;

interface StateMachineContextStorageInterface
{
    /**
     * Получение данных по ключу
     * @param string $key
     * @return mixed|null
     */
    public function get(string $key);

    /**
     * Проверка существует ли ключ в хранилище
     * @param string $key
     * @return bool
     */
    public function has(string $key): bool;

    /**
     * Запись данных в хранилище
     * @param string $key
     * @param mixed $data
     * @return void
     */
    public function set(string $key, $data): void;

    /**
     * Очистка хранилища
     * @return void
     */
    public function flush(): void;
}
