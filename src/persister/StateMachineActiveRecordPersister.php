<?php

namespace fsm\persister;

use fsm\interfaces\StateMachineInterface;
use fsm\interfaces\StateMachinePersisterInterface;
use yii\base\BaseObject;

/**
 * Class StateMachineActiveRecordPersister
 * Сохранение состояния машины используя ActiveRecord
 */
class StateMachineActiveRecordPersister extends BaseObject implements StateMachinePersisterInterface
{

    /** @inheritDoc */
    public function persist(StateMachineInterface $stateMachine): void
    {
        // TODO: Implement persist() method.
    }

    /** @inheritDoc */
    public function restore(StateMachineInterface $stateMachine): StateMachineInterface
    {
        // TODO: Implement restore() method.
        return $stateMachine;
    }
}
