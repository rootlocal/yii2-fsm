<?php

namespace fsm\defaults;

use fsm\interfaces\StateMachineActionInterface;
use fsm\interfaces\StateMachineMonitorInterface;
use fsm\interfaces\StateMachineTransitionInterface;

class StateMachineMonitorDummy implements StateMachineMonitorInterface
{

    public function transition(StateMachineTransitionInterface $transition, float $duration)
    {
    }

    public function action(StateMachineActionInterface $action, float $duration)
    {
    }
}
