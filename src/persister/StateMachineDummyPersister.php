<?php

namespace fsm\persister;

use fsm\interfaces\StateMachineInterface;
use fsm\interfaces\StateMachinePersisterInterface;

/**
 * Class StateMachineDummyPersister
 *
 * Пустышка. Сохранение состояния машины в памяти
 */
class StateMachineDummyPersister implements StateMachinePersisterInterface
{

    /** @inheritDoc */
    public function persist(StateMachineInterface $stateMachine): void
    {
    }

    /** @inheritDoc */
    public function restore(StateMachineInterface $stateMachine): StateMachineInterface
    {
        return $stateMachine;
    }
}
