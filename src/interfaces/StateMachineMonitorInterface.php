<?php

namespace fsm\interfaces;

interface StateMachineMonitorInterface
{
    /**
     * Выполняется после перехода
     * @param StateMachineTransitionInterface $transition
     * @param float $duration Время выполнения
     * @return mixed
     */
    public function transition(StateMachineTransitionInterface $transition, float $duration);

    /**
     * Выполняется после выполнения action
     * @param StateMachineActionInterface $action action
     * @param float $duration Время выполнения
     * @return mixed
     */
    public function action(StateMachineActionInterface $action, float $duration);

}
