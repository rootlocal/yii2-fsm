<?php

namespace fsm\interfaces;

interface StateMachineGuardInterface
{
    /**
     * Выполнение проверки guard
     * @param StateMachineContextInterface $context Контекст машины
     * @return bool Результат проверки
     */
    public function evaluate(StateMachineContextInterface $context): bool;
}
