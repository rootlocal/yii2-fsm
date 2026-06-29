<?php

namespace fsm\interfaces\conf\configurers;

use fsm\interfaces\StateMachineActionInterface;
use fsm\interfaces\StateMachineErrorActionInterface;

interface StatesConfigurerInterface
{
    /**
     * Начальное состояние машины
     * @param string $state
     * @return StatesConfigurerInterface
     */
    public function initial(string $state): StatesConfigurerInterface;

    /**
     * Конечное состояние машины
     * @param string $state
     * @return StatesConfigurerInterface
     */
    public function end(string $state): StatesConfigurerInterface;

    /**
     * Добавление состояния входа
     * При входе машины в это состояние должно выполниться действие из любого доступного ребра, ведущего к этой вершине графа
     * @param string $state
     * @param StateMachineActionInterface $action
     * @param StateMachineErrorActionInterface|null $errorAction
     * @return StatesConfigurerInterface
     */
    public function stateEntry(string $state, StateMachineActionInterface $action, ?StateMachineErrorActionInterface $errorAction = null): StatesConfigurerInterface;

}
