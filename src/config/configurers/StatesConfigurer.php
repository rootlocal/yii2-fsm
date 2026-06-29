<?php

namespace fsm\config\configurers;

use fsm\interfaces\conf\configurers\StatesConfigurerInterface;
use fsm\interfaces\StateMachineActionInterface;
use fsm\interfaces\StateMachineErrorActionInterface;
use fsm\interfaces\StateMachineInterface;
use fsm\StateMachineStateEntry;

class StatesConfigurer implements StatesConfigurerInterface
{
    private StateMachineInterface $stateMachine;


    public function __construct(StateMachineInterface $stateMachine)
    {
        $this->stateMachine = $stateMachine;
    }

    /** {@inheritdoc} */
    public function initial(string $state): StatesConfigurerInterface
    {
        $this->stateMachine->initial = $state;
        return $this;
    }

    /** {@inheritdoc} */
    public function end(string $state): StatesConfigurerInterface
    {
        $this->stateMachine->end = $state;
        return $this;
    }

    /** {@inheritdoc} */
    public function stateEntry(string $state, StateMachineActionInterface $action, ?StateMachineErrorActionInterface $errorAction = null): StatesConfigurerInterface
    {
        $this->stateMachine->addStateEntry(new StateMachineStateEntry($state, $action, $errorAction));
        return $this;
    }
}
