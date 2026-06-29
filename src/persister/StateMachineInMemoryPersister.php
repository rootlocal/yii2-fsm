<?php

namespace fsm\persister;

use fsm\interfaces\StateMachineInterface;
use fsm\interfaces\StateMachinePersisterInterface;
use yii\base\BaseObject;

/**
 * Class StateMachineInMemoryPersister
 * Сохранение состояния машины в памяти
 */
class StateMachineInMemoryPersister extends BaseObject implements StateMachinePersisterInterface
{
    /** @var array|StateMachineInterface[]|<string, StateMachineInterface> */
    private static array $_stateMachines = [];


    /** {@inheritDoc} */
    public function persist(StateMachineInterface $stateMachine): void
    {
        static::$_stateMachines[$stateMachine->id] = serialize($stateMachine->context);
    }

    /** {@inheritDoc} */
    public function restore(StateMachineInterface $stateMachine): StateMachineInterface
    {
        if (array_key_exists($stateMachine->id, static::$_stateMachines)) {
            $stateMachine->context = unserialize(static::$_stateMachines[$stateMachine->id]);
        }

        return $stateMachine;
    }
}
