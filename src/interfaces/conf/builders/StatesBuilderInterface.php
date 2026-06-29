<?php

namespace fsm\interfaces\conf\builders;

use fsm\interfaces\conf\configurers\StatesConfigurerInterface;

interface StatesBuilderInterface
{

    /**
     * Конфигурирование состояний
     * @return StatesConfigurerInterface
     */
    public function withStates(): StatesConfigurerInterface;
}
