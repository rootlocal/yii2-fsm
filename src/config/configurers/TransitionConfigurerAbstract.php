<?php

namespace fsm\config\configurers;

use fsm\interfaces\conf\builders\TransitionsBuilderInterface;
use fsm\interfaces\conf\configurers\TransitionConfigurerInterface;

abstract class TransitionConfigurerAbstract implements TransitionConfigurerInterface
{
    private TransitionsBuilderInterface $transitionsBuilder;


    public function __construct(TransitionsBuilderInterface $transitionsBuilder)
    {
        $this->transitionsBuilder = $transitionsBuilder;
    }

    /** {@inheritdoc} */
    public function and(): TransitionsBuilderInterface
    {
        return $this->transitionsBuilder;
    }

}
