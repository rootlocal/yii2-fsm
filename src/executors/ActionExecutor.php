<?php

namespace fsm\executors;

use fsm\interfaces\StateMachineActionInterface;
use fsm\interfaces\StateMachineContextInterface;
use fsm\interfaces\StateMachineErrorActionInterface;
use fsm\StateMachineAbstract;
use fsm\StateMachineErrorEvent;
use Throwable;
use yii\base\Component;
use yii\base\StaticInstanceInterface;
use yii\base\StaticInstanceTrait;

/**
 * Class ActionExecutor
 */
class ActionExecutor extends Component implements StaticInstanceInterface
{
    use StaticInstanceTrait;

    private ?float $startTime = null;

    /**
     * @param StateMachineContextInterface $context
     * @param StateMachineActionInterface|null $action
     * @param StateMachineErrorActionInterface|null $errorAction
     * @return void
     */
    protected function beforeRun(StateMachineContextInterface $context, ?StateMachineActionInterface $action = null, ?StateMachineErrorActionInterface $errorAction = null): void
    {
        $this->startTime = microtime(true);
        $eventBefore = new StateMachineActionEvent($context, $action, $errorAction);
        $this->trigger(StateMachineAbstract::STATE_MACHINE_BEFORE_RUN_ACTION_EVENT, $eventBefore);

    }

    /**
     * @param StateMachineContextInterface $context
     * @param StateMachineActionInterface|null $action
     * @param StateMachineErrorActionInterface|null $errorAction
     * @return bool
     */
    public function execute(StateMachineContextInterface $context, ?StateMachineActionInterface $action = null, ?StateMachineErrorActionInterface $errorAction = null): bool
    {
        if ($action === null) {
            return false;
        }

        try {
            $this->beforeRun($context, $action, $errorAction);
            $action->execute($context);
            $this->afterRun($context, $action, $errorAction);
            return true;
        } catch (Throwable $e) {
            $errorEvent = new StateMachineErrorEvent($context, $e, $action);
            $this->trigger(StateMachineAbstract::STATE_MACHINE_ERROR_EVENT, $errorEvent);
            $errorAction?->execute($context, $e);
        }

        return false;
    }

    /**
     * @param StateMachineContextInterface $context
     * @param StateMachineActionInterface|null $action
     * @param StateMachineErrorActionInterface|null $errorAction
     * @return void
     */
    protected function afterRun(StateMachineContextInterface $context, ?StateMachineActionInterface $action = null, ?StateMachineErrorActionInterface $errorAction = null): void
    {
        $duration = sprintf('%.6f', microtime(true) - $this->startTime);
        $eventAfter = new StateMachineActionEvent($context, $action, $errorAction, $duration);
        $this->trigger(StateMachineAbstract::STATE_MACHINE_AFTER_RUN_ACTION_EVENT, $eventAfter);
    }
}
