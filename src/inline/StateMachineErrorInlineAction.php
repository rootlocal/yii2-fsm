<?php

namespace fsm\inline;

use fsm\interfaces\StateMachineContextInterface;
use fsm\interfaces\StateMachineErrorInlineActionInterface;
use Closure;
use Throwable;

class StateMachineErrorInlineAction implements StateMachineErrorInlineActionInterface
{
    private Closure $_callback;


    public function __construct(Closure $callback)
    {
        $this->_callback = $callback;
    }


    /** @inheritDoc */
    public function execute(StateMachineContextInterface $context, Throwable $throwable): void
    {
        call_user_func($this->_callback, $context, $throwable);
    }
}
