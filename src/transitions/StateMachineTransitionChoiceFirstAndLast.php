<?php

namespace fsm\transitions;

use fsm\interfaces\StateMachineActionInterface;
use fsm\interfaces\StateMachineErrorActionInterface;
use fsm\interfaces\StateMachineGuardInterface;
use fsm\interfaces\StateMachineTransitionChoiceFirstAndLastInterface;

class StateMachineTransitionChoiceFirstAndLast extends StateMachineTransitionAbstract implements StateMachineTransitionChoiceFirstAndLastInterface
{
    private string $_state;


    public function __construct(string $state, ?StateMachineActionInterface $action = null, ?StateMachineGuardInterface $guard = null, ?StateMachineErrorActionInterface $errorAction = null)
    {
        parent::__construct($action, $guard, $errorAction);
        $this->_state = $state;
    }

    /** {@inheritdoc} */
    public function getState(): string
    {
        return $this->_state;
    }
}
