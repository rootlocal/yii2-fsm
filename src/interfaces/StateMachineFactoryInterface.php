<?php

namespace fsm\interfaces;

use fsm\config\exceptions\StateMachineConfigurationException;
use fsm\exceptions\StateMachineRuntimeException;
use fsm\interfaces\conf\StateMachineConfigureAdapterInterface;

interface StateMachineFactoryInterface
{

    /**
     * Создание новой машины
     * @throws StateMachineConfigurationException
     * @throws StateMachineRuntimeException
     */
    public function createStateMachine(StateMachineConfigureAdapterInterface $stateMachineConfigureAdapter, ?string $machineId = null): StateMachineInterface;

}
