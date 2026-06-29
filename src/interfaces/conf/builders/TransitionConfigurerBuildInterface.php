<?php

namespace fsm\interfaces\conf\builders;

use fsm\config\exceptions\StateMachineConfigurationException;
use fsm\exceptions\StateMachineRuntimeException;
use fsm\interfaces\StateMachineTransitionInterface;

interface TransitionConfigurerBuildInterface
{
    /**
     * Запускает сборку переходов
     * @throws StateMachineConfigurationException|StateMachineRuntimeException
     */
    public function build(): StateMachineTransitionInterface;
}
