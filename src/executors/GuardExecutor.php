<?php

namespace fsm\executors;

use fsm\exceptions\StateMachineGuardException;
use fsm\interfaces\StateMachineContextInterface;
use fsm\interfaces\StateMachineErrorActionInterface;
use fsm\interfaces\StateMachineGuardInterface;
use fsm\StateMachineAbstract;
use fsm\StateMachineErrorEvent;
use Throwable;
use yii\base\Component;
use yii\base\StaticInstanceInterface;
use yii\base\StaticInstanceTrait;

/**
 * Class GuardExecutor
 */
class GuardExecutor extends Component implements StaticInstanceInterface
{
    use StaticInstanceTrait;


    /** @throws StateMachineGuardException */
    public function evaluate(StateMachineContextInterface $context, ?StateMachineGuardInterface $guard = null, ?StateMachineErrorActionInterface $errorAction = null): bool
    {
        if ($guard === null) { // если guard не задан то true
            return true;
        }

        try {
            return $guard->evaluate($context);
        } catch (Throwable $e) {
            $errorEvent = new StateMachineErrorEvent($context, $e, null, $guard);
            $this->trigger(StateMachineAbstract::STATE_MACHINE_ERROR_EVENT, $errorEvent);
            $errorAction?->execute($context, $e);

            // Не получится здесь дальше разрешить выполнение, тк не удастся разрешить ошибку.
            // В итоге результат выполнения программы будет непредсказуем.
            // Поэтому лучшим вариантом будет кинуть exception чтобы приложение упало,
            // а залогировать ошибку можно в $errorAction объявленной выше
            throw new StateMachineGuardException($e->getMessage(), $e->getCode(), $e);
        }
    }
}
