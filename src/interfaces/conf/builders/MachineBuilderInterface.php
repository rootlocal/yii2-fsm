<?php

namespace fsm\interfaces\conf\builders;

use fsm\interfaces\StateMachineInterface;

interface MachineBuilderInterface
{
    /**
     * Запускает сборку машины и возвращает созданный объект StateMachineInterface
     * @return StateMachineInterface
     */
    public function build(): StateMachineInterface;
}
