<?php

namespace fsm\interfaces\conf;

use fsm\config\exceptions\StateMachineConfigurationException;
use fsm\exceptions\StateMachineRuntimeException;
use fsm\interfaces\StateMachineInterface;

interface StateMachineConfigureBuildInterface
{
    /**
     * Запуск сборки машины
     * @param string|null $machineId
     * @return StateMachineInterface
     * @throws StateMachineRuntimeException
     * @throws StateMachineConfigurationException
     */
    public function build(?string $machineId = null): StateMachineInterface;
}
