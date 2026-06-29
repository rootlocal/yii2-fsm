<?php

namespace fsm\interfaces;

use Throwable;

interface StateMachineErrorActionInterface
{
    /**
     * Выполнение действия
     * @param StateMachineContextInterface $context Контекст машины
     * @param Throwable $throwable Exception, брошенный во время исполнения и который нужно обработать
     * @return void
     */
    public function execute(StateMachineContextInterface $context, Throwable $throwable): void;
}
