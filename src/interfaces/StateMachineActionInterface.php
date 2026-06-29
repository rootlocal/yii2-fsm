<?php

namespace fsm\interfaces;


interface StateMachineActionInterface
{
    /**
     * Выполнить действие
     * @param StateMachineContextInterface $context Контекст машины
     * @return void
     */
    public function execute(StateMachineContextInterface $context): void;
}
