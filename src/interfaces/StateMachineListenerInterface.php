<?php

namespace fsm\interfaces;

use Throwable;

interface StateMachineListenerInterface
{
    /**
     * Вызывается во время перехода из одной вершины графа в другую
     * @param StateMachineContextInterface $context Контекст машины
     * @param StateMachineTransitionInterface $transition Переход
     * @return void
     */
    public function transition(StateMachineContextInterface $context, StateMachineTransitionInterface $transition): void;

    /**
     * Вызывается когда действие не разрешено (нет доступного пути от одной вершины к другой)
     * @param StateMachineContextInterface $context
     * @return void
     */
    public function eventNotAccepted(StateMachineContextInterface $context): void;

    /**
     * Вызывается при запуске машины
     * @param StateMachineInterface $stateMachine
     * @return void
     */
    public function stateMachineStarted(StateMachineInterface $stateMachine): void;

    /**
     * Вызывается при остановке машины
     * @param StateMachineInterface $stateMachine
     * @return void
     */
    public function stateMachineStopped(StateMachineInterface $stateMachine): void;

    /**
     * Вызывается при ошибке
     * @param StateMachineInterface $stateMachine
     * @param Throwable $e
     * @return void
     */
    public function stateMachineError(StateMachineInterface $stateMachine, Throwable $e): void;

    /**
     * Вызывается при изменении состояния
     * @param StateMachineContextInterface $context
     * @param string|null $from
     * @param string|null $to
     * @return void
     */
    public function stateChanged(StateMachineContextInterface $context, ?string $from, ?string $to): void;
}
