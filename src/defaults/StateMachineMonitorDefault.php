<?php

namespace fsm\defaults;

use fsm\interfaces\StateMachineActionInterface;
use fsm\interfaces\StateMachineMonitorInterface;
use fsm\interfaces\StateMachineTransitionInterface;

class StateMachineMonitorDefault implements StateMachineMonitorInterface
{
    /** {@inheritdoc} */
    public function transition(StateMachineTransitionInterface $transition, float $duration)
    {
        $actionName = null;
        if ($transition->action instanceof StateMachineActionInterface) {
            $actionName = get_class($transition->action);
        }

        echo sprintf('<i>transition:</i> <b>%s</b> <i>duration:</i> <b>%s</b> сек. action: %s', $transition->name, $duration, $actionName) . PHP_EOL;
    }

    /** {@inheritdoc} */
    public function action(StateMachineActionInterface $action, float $duration)
    {
        $actionName = get_class($action);
        echo sprintf('<i>action:</i> <b>%s</b> <i>duration:</i> <b>%s</b> сек.', $actionName, $duration) . PHP_EOL;
    }
}
