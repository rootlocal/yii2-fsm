<?php

namespace fsm\defaults;

use fsm\interfaces\StateMachineContextInterface;
use fsm\interfaces\StateMachineInterface;
use fsm\interfaces\StateMachineListenerInterface;
use fsm\interfaces\StateMachineTransitionInterface;
use Throwable;

class StateMachineListenerDefault implements StateMachineListenerInterface
{
    /** {@inheritdoc} */
    public function transition(StateMachineContextInterface $context, StateMachineTransitionInterface $transition): void
    {
        echo sprintf('State Machine "%s" transition: "%s"', $context->machineId, $transition->name) . PHP_EOL;
    }

    /** {@inheritdoc} */
    public function eventNotAccepted(StateMachineContextInterface $context): void
    {
        echo sprintf('State Machine "%s" event not accepted: "%s"', $context->machineId, $context->event) . PHP_EOL;
    }

    /** {@inheritdoc} */
    public function stateMachineStarted(StateMachineInterface $stateMachine): void
    {
        echo sprintf('State Machine "%s" started', $stateMachine->id) . PHP_EOL;
    }

    /** {@inheritdoc} */
    public function stateMachineStopped(StateMachineInterface $stateMachine): void
    {
        echo sprintf('State Machine "%s" stopped', $stateMachine->id) . PHP_EOL;
    }

    /** {@inheritdoc} */
    public function stateMachineError(StateMachineInterface $stateMachine, Throwable $e): void
    {
        echo sprintf('State Machine "%s" error: %s', $stateMachine->id, $e->getMessage()) . PHP_EOL;
    }

    /** {@inheritdoc} */
    public function stateChanged(StateMachineContextInterface $context, ?string $from, ?string $to): void
    {
        $from = $from === null ? 'null' : $from;
        $to = $to === null ? 'null' : $to;
        echo sprintf('State Machine "%s" state changed from: "%s" to: "%s', $context->machineId, $from, $to) . PHP_EOL;
    }
}
