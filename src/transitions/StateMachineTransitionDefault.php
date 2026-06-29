<?php

namespace fsm\transitions;

use fsm\interfaces\StateMachineActionInterface;
use fsm\interfaces\StateMachineErrorActionInterface;
use fsm\interfaces\StateMachineGuardInterface;
use fsm\interfaces\StateMachineTransitionDefaultInterface;

class StateMachineTransitionDefault extends StateMachineTransitionAbstract implements StateMachineTransitionDefaultInterface
{
    private ?string $_name = null;

    private string $_source;
    private string $_target;
    private ?string $_event;


    public function __construct(string $source, string $target, ?string $event = null, ?StateMachineActionInterface $action = null, ?StateMachineGuardInterface $guard = null, ?StateMachineErrorActionInterface $errorAction = null)
    {
        $this->_source = $source;
        $this->_target = $target;
        $this->_event = $event;


        parent::__construct($action, $guard, $errorAction);
    }

    /** {@inheritdoc} */
    public function getName(): ?string
    {
        if ($this->_name === null) {
            if ($this->event === null) {
                $this->_name = $this->_source . '->' . $this->_target;
            } else {
                $this->_name = $this->_source . '-' . $this->event . '->' . $this->_target;
            }
        }

        return $this->_name;
    }

    /** {@inheritdoc} */
    public function getSource(): string
    {
        return $this->_source;
    }

    /** {@inheritdoc} */
    public function getTarget(): string
    {
        return $this->_target;
    }

    /** {@inheritdoc} */
    public function getEvent(): ?string
    {
        return $this->_event;
    }
}
