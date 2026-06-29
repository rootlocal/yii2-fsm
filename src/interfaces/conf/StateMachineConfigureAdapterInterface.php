<?php

namespace fsm\interfaces\conf;

use fsm\interfaces\conf\builders\ConfigurationBuilderInterface;
use fsm\interfaces\conf\builders\StatesBuilderInterface;
use fsm\interfaces\conf\builders\TransitionsBuilderInterface;

interface StateMachineConfigureAdapterInterface
{
    /**
     * Конфигурирование state машины
     * @param ConfigurationBuilderInterface $stateMachineConfigurationBuilder
     * @return void
     */
    public function configureConfiguration(ConfigurationBuilderInterface $stateMachineConfigurationBuilder): void;

    /**
     * Конфигурирование состояний
     * @param StatesBuilderInterface $stateMachineStateBuilder
     * @return void
     */
    public function configureStateConfiguration(StatesBuilderInterface $stateMachineStateBuilder): void;

    /**
     * Конфигурирование переходов
     * @param TransitionsBuilderInterface $stateMachineTransitionBuilder
     * @return void
     */
    public function configureTransitionConfiguration(TransitionsBuilderInterface $stateMachineTransitionBuilder): void;

}
