<?php

namespace fsm\config\configurers;

use fsm\interfaces\conf\builders\MachineBuilderInterface;
use fsm\interfaces\conf\configurers\MachineConfigurerInterface;
use fsm\interfaces\StateMachineInterface;
use fsm\interfaces\StateMachineListenerInterface;
use fsm\interfaces\StateMachineMonitorInterface;
use fsm\interfaces\StateMachinePersisterInterface;
use fsm\StateMachine;

class MachineConfigurer implements MachineConfigurerInterface, MachineBuilderInterface
{
    private ?string $_machineId = null;
    private bool $_autoStartup = false;
    private ?StateMachineListenerInterface $_listener = null;
    private ?StateMachineMonitorInterface $_monitor = null;
    private ?StateMachinePersisterInterface $_persister = null;


    /** {@inheritdoc} */
    public function machineId(string $machineId): MachineConfigurerInterface
    {
        $this->_machineId = $machineId;
        return $this;
    }

    /** {@inheritdoc} */
    public function autoStartup(bool $autoStartup): MachineConfigurerInterface
    {
        $this->_autoStartup = $autoStartup;
        return $this;
    }

    /** {@inheritdoc} */
    public function listener(StateMachineListenerInterface $listener): MachineConfigurerInterface
    {
        $this->_listener = $listener;
        return $this;
    }

    /** {@inheritdoc} */
    public function monitor(StateMachineMonitorInterface $monitor): MachineConfigurerInterface
    {
        $this->_monitor = $monitor;
        return $this;
    }

    /** {@inheritdoc} */
    public function persister(StateMachinePersisterInterface $persister): MachineConfigurerInterface
    {
        $this->_persister = $persister;
        return $this;
    }

    /** {@inheritdoc} */
    public function build(): StateMachineInterface
    {
        $stateMachine = new StateMachine($this->_machineId);
        $stateMachine->autoStartup = $this->_autoStartup;
        $stateMachine->monitor = $this->_monitor;
        $stateMachine->listener = $this->_listener;
        $stateMachine->stateMachinePersister = $this->_persister;

        return $stateMachine;
    }
}
