<?php

namespace fsm\interfaces\conf\builders;

use fsm\interfaces\conf\configurers\TransitionChoiceConfigurerInterface;
use fsm\interfaces\conf\configurers\TransitionExternalConfigurerInterface;

interface TransitionsBuilderInterface
{
    /**
     * Конфигурирование состояний (условные и безусловные переходы)
     * @return TransitionExternalConfigurerInterface
     */
    public function withExternal(): TransitionExternalConfigurerInterface;

    /**
     * Конфигурирование состояний выбора (псевдо состояния)
     * @return TransitionChoiceConfigurerInterface
     */
    public function withChoice(): TransitionChoiceConfigurerInterface;
}
