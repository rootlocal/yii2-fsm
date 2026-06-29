<?php

namespace fsm\interfaces\conf\configurers;

use fsm\interfaces\conf\builders\TransitionsBuilderInterface;

interface TransitionConfigurerInterface
{
    /**
     * @return TransitionsBuilderInterface
     */
    public function and(): TransitionsBuilderInterface;
}
