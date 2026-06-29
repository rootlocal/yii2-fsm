<?php

namespace fsm\interfaces\conf\builders;

use fsm\interfaces\conf\configurers\MachineConfigurerInterface;

interface ConfigurationBuilderInterface
{
    /**
     * @return MachineConfigurerInterface
     */
    public function withConfiguration(): MachineConfigurerInterface;
}
