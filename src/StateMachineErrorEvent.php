<?php

namespace fsm;

use fsm\interfaces\StateMachineActionInterface;
use fsm\interfaces\StateMachineContextInterface;
use fsm\interfaces\StateMachineGuardInterface;
use Throwable;
use yii\base\Event;

/**
 * Class StateMachineErrorEvent
 *
 * @property-read StateMachineContextInterface $context
 * @property-read StateMachineActionInterface|null $action
 * @property-read StateMachineGuardInterface|null $guard
 * @property-read Throwable $error
 */
class StateMachineErrorEvent extends Event
{
    private StateMachineContextInterface $_context;
    private ?StateMachineActionInterface $_action;
    private ?StateMachineGuardInterface $_guard;
    private Throwable $_error;


    public function __construct(StateMachineContextInterface $context, Throwable $error, ?StateMachineActionInterface $action = null, ?StateMachineGuardInterface $guard = null, array $config = [])
    {
        parent::__construct($config);
        $this->_context = $context;
        $this->_action = $action;
        $this->_guard = $guard;
        $this->_error = $error;
    }

    public function getContext(): StateMachineContextInterface
    {
        return $this->_context;
    }

    public function getAction(): ?StateMachineActionInterface
    {
        return $this->_action;
    }

    public function getGuard(): ?StateMachineGuardInterface
    {
        return $this->_guard;
    }

    public function getError(): Throwable
    {
        return $this->_error;
    }
}
