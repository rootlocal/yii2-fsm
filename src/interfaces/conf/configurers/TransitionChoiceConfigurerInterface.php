<?php

namespace fsm\interfaces\conf\configurers;

use fsm\interfaces\StateMachineActionInterface;
use fsm\interfaces\StateMachineErrorActionInterface;
use fsm\interfaces\StateMachineGuardInterface;
use Closure;

/**
 * example:
 * ~~~php
 * ->and()
 *      ->withChoice()
 *          ->source(States::S1)
 *          ->first(States::S2, null, fn(StateMachineContextInterface $context) => 0===1)
 *          ->last(States::S3)
 *          ->errorAction(function(StateMachineContextInterface $context, Throwable $throwable){
 *              Yii::error($throwable, __METHOD__);
 *              Console::stdout($throwable->getMessage() . PHP_EOL);
 *          })
 * ~~~
 */
interface TransitionChoiceConfigurerInterface extends TransitionConfigurerInterface
{
    /**
     * @param string $source
     * @return TransitionChoiceConfigurerInterface
     */
    public function source(string $source): TransitionChoiceConfigurerInterface;

    /**
     * @param string $state
     * @param StateMachineActionInterface|null $action
     * @param StateMachineGuardInterface|Closure|null $guard
     * @param StateMachineErrorActionInterface|null $errorAction
     * @return TransitionChoiceConfigurerInterface
     */
    public function first(string $state, ?StateMachineActionInterface $action, StateMachineGuardInterface|Closure|null $guard, ?StateMachineErrorActionInterface $errorAction): TransitionChoiceConfigurerInterface;

    /**
     * @param string $state
     * @param StateMachineActionInterface|null $action
     * @param StateMachineGuardInterface|Closure|null $guard
     * @param StateMachineErrorActionInterface|null $errorAction
     * @return TransitionChoiceConfigurerInterface
     */
    public function last(string $state, ?StateMachineActionInterface $action, StateMachineGuardInterface|Closure|null $guard, ?StateMachineErrorActionInterface $errorAction): TransitionChoiceConfigurerInterface;

    /**
     * @param StateMachineErrorActionInterface|Closure|null $errorAction
     * @return TransitionChoiceConfigurerInterface
     */
    public function errorAction(StateMachineErrorActionInterface|Closure|null $errorAction): TransitionChoiceConfigurerInterface;
}
