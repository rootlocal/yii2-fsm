<?php

namespace fsm\config;

use fsm\config\builders\ConfigurationBuilder;
use fsm\config\builders\StatesBuilder;
use fsm\config\builders\TransitionsBuilder;
use fsm\config\configurers\MachineConfigurer;
use fsm\config\configurers\StatesConfigurer;
use fsm\config\exceptions\StateMachineConfigurationException;
use fsm\exceptions\StateMachineRuntimeException;
use fsm\interfaces\conf\builders\ConfigurationBuilderInterface;
use fsm\interfaces\conf\builders\StatesBuilderInterface;
use fsm\interfaces\conf\builders\TransitionsBuilderInterface;
use fsm\interfaces\conf\StateMachineConfigureAdapterInterface;
use fsm\interfaces\conf\StateMachineConfigureBuildInterface;
use fsm\interfaces\StateMachineInterface;

abstract class StateMachineConfigureAdapter implements StateMachineConfigureBuildInterface, StateMachineConfigureAdapterInterface
{

    /** {@inheritdoc} */
    abstract public function configureConfiguration(ConfigurationBuilderInterface $stateMachineConfigurationBuilder): void;

    /** {@inheritdoc} */
    abstract public function configureStateConfiguration(StatesBuilderInterface $stateMachineStateBuilder): void;

    /** {@inheritdoc} */
    abstract public function configureTransitionConfiguration(TransitionsBuilderInterface $stateMachineTransitionBuilder): void;


    /** @throws StateMachineRuntimeException|StateMachineConfigurationException */
    public function build(?string $machineId = null): StateMachineInterface
    {
        // собираем машину
        $machineConfigurer = new MachineConfigurer();
        $this->configureConfiguration(new ConfigurationBuilder($machineConfigurer));

        if ($machineId !== null) {
            $machineConfigurer->machineId($machineId);
        }

        $stateMachine = $machineConfigurer->build();

        // собираем состояния
        $statesConfigurer = new StatesConfigurer($stateMachine);
        $this->configureStateConfiguration(new StatesBuilder($statesConfigurer));

        // сборка переходов
        $transitionsBuilder = new TransitionsBuilder();
        $this->configureTransitionConfiguration($transitionsBuilder);
        $transitions = $transitionsBuilder->build();
        $stateMachine->setTransitions($transitions);

        // Автозапуск машины
        if ($stateMachine->autoStartup) {
            $stateMachine->start();
        }

        return $stateMachine;
    }

}
