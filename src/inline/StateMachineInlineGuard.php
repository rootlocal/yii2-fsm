<?php

namespace fsm\inline;

use fsm\interfaces\StateMachineContextInterface;
use fsm\interfaces\StateMachineInlineGuardInterface;
use Closure;

class StateMachineInlineGuard implements StateMachineInlineGuardInterface
{
    private Closure $_guard;


    public function __construct(Closure $guard)
    {
        $this->_guard = $guard;
    }


    /** @inheritDoc */
    public function evaluate(StateMachineContextInterface $context): bool
    {
        return call_user_func($this->_guard, $context);
    }
}
