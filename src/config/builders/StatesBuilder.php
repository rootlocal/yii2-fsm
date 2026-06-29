<?php

namespace fsm\config\builders;

use fsm\interfaces\conf\builders\StatesBuilderInterface;
use fsm\interfaces\conf\configurers\StatesConfigurerInterface;

class StatesBuilder implements StatesBuilderInterface
{
    private StatesConfigurerInterface $statesConfigurer;


    public function __construct(StatesConfigurerInterface $statesConfigurer)
    {
        $this->statesConfigurer = $statesConfigurer;
    }

    /** {@inheritdoc} */
    public function withStates(): StatesConfigurerInterface
    {
        return $this->statesConfigurer;
    }
}
