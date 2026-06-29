<?php

namespace fsm\config\builders;

use fsm\interfaces\conf\builders\ConfigurationBuilderInterface;
use fsm\interfaces\conf\configurers\MachineConfigurerInterface;

class ConfigurationBuilder implements ConfigurationBuilderInterface
{
    private MachineConfigurerInterface $machineConfigurer;


    public function __construct(MachineConfigurerInterface $machineConfigurer)
    {
        $this->machineConfigurer = $machineConfigurer;
    }

    /**
     * {@inheritdoc}
     */
    public function withConfiguration(): MachineConfigurerInterface
    {
        return $this->machineConfigurer;
    }
}
