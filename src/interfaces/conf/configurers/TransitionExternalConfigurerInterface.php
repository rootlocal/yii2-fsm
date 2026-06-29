<?php

namespace fsm\interfaces\conf\configurers;

use fsm\interfaces\StateMachineActionInterface;
use fsm\interfaces\StateMachineErrorActionInterface;
use fsm\interfaces\StateMachineGuardInterface;
use Closure;

/**
 * example:
 * ~~~php
 *  ->and()
 *      ->withExternal()
 *          ->source(States::INIT_S1_STATE)
 *          ->target(States::S2_STATE)
 *          ->guard(fn(StateMachineContextInterface $context) => 0===1)
 *          ->errorAction(function(StateMachineContextInterface $context, Throwable $throwable){
 *              Yii::error($throwable, __METHOD__);
 *              Console::stdout($throwable->getMessage() . PHP_EOL);
 *          })
 * ~~~
 */
interface TransitionExternalConfigurerInterface extends TransitionConfigurerInterface
{
    /**
     * @param string $source
     * @return TransitionExternalConfigurerInterface
     */
    public function source(string $source): TransitionExternalConfigurerInterface;

    /**
     * @param string $target
     * @return TransitionExternalConfigurerInterface
     */
    public function target(string $target): TransitionExternalConfigurerInterface;

    /**
     * @param string|null $event
     * @return TransitionExternalConfigurerInterface
     */
    public function event(?string $event): TransitionExternalConfigurerInterface;

    /**
     * @param StateMachineActionInterface|null $action
     * @return TransitionExternalConfigurerInterface
     */
    public function action(?StateMachineActionInterface $action): TransitionExternalConfigurerInterface;

    /**
     * @param StateMachineGuardInterface|Closure|null $guard
     * @return TransitionExternalConfigurerInterface
     */
    public function guard(StateMachineGuardInterface|Closure|null $guard): TransitionExternalConfigurerInterface;

    /**
     * @param StateMachineErrorActionInterface|Closure|null $errorAction
     * @return TransitionExternalConfigurerInterface
     */
    public function errorAction(StateMachineErrorActionInterface|Closure|null $errorAction): TransitionExternalConfigurerInterface;
}
