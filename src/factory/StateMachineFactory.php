<?php

namespace fsm\factory;

use fsm\interfaces\conf\StateMachineConfigureAdapterInterface;
use fsm\interfaces\StateMachineFactoryInterface;
use fsm\interfaces\StateMachineInterface;

class StateMachineFactory implements StateMachineFactoryInterface
{

    /** {@inheritdoc} */
    public function createStateMachine(StateMachineConfigureAdapterInterface $stateMachineConfigureAdapter, ?string $machineId = null): StateMachineInterface
    {
        return $stateMachineConfigureAdapter->build($machineId === null ? uniqid() : $machineId);
    }
}
