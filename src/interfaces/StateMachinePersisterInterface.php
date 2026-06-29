<?php

namespace fsm\interfaces;

interface StateMachinePersisterInterface
{
    /**
     * Метод сохраняет текущее состояние конечного автомата
     * @param StateMachineInterface $stateMachine Машина состояние которой нужно сохранить
     * @return void
     */
    public function persist(StateMachineInterface $stateMachine): void;

    /**
     * Метод восстанавливает состояние конечного автомата
     * @param StateMachineInterface $stateMachine
     * @return StateMachineInterface
     */
    public function restore(StateMachineInterface $stateMachine): StateMachineInterface;
}
