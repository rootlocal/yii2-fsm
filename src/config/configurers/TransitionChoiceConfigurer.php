<?php

namespace fsm\config\configurers;

use fsm\config\exceptions\StateMachineConfigurationException;
use fsm\inline\StateMachineErrorInlineAction;
use fsm\inline\StateMachineInlineGuard;
use fsm\interfaces\conf\builders\TransitionConfigurerBuildInterface;
use fsm\interfaces\conf\configurers\TransitionChoiceConfigurerInterface;
use fsm\interfaces\StateMachineActionInterface;
use fsm\interfaces\StateMachineErrorActionInterface;
use fsm\interfaces\StateMachineGuardInterface;
use fsm\interfaces\StateMachineTransitionChoiceFirstAndLastInterface;
use fsm\interfaces\StateMachineTransitionInterface;
use fsm\transitions\StateMachineTransitionChoice;
use fsm\transitions\StateMachineTransitionChoiceFirstAndLast;
use Closure;

class TransitionChoiceConfigurer extends TransitionConfigurerAbstract implements TransitionChoiceConfigurerInterface, TransitionConfigurerBuildInterface
{
    private ?string $source = null;
    private ?StateMachineTransitionChoiceFirstAndLastInterface $first = null;
    private ?StateMachineTransitionChoiceFirstAndLastInterface $last = null;
    private ?StateMachineErrorActionInterface $errorAction = null;


    /** {@inheritdoc} */
    public function source(string $source): TransitionChoiceConfigurerInterface
    {
        $this->source = $source;
        return $this;
    }

    /** {@inheritdoc} */
    public function first(string $state, ?StateMachineActionInterface $action = null, StateMachineGuardInterface|Closure|null $guard = null, ?StateMachineErrorActionInterface $errorAction = null): TransitionChoiceConfigurerInterface
    {
        if ($guard instanceof Closure) {
            $guard = new StateMachineInlineGuard($guard);
        }

        $this->first = new StateMachineTransitionChoiceFirstAndLast($state, $action, $guard, $errorAction);
        return $this;
    }

    /** {@inheritdoc} */
    public function last(string $state, ?StateMachineActionInterface $action = null, StateMachineGuardInterface|Closure|null $guard = null, ?StateMachineErrorActionInterface $errorAction = null): TransitionChoiceConfigurerInterface
    {
        if ($guard instanceof Closure) {
            $guard = new StateMachineInlineGuard($guard);
        }

        $this->last = new StateMachineTransitionChoiceFirstAndLast($state, $action, $guard, $errorAction);
        return $this;
    }

    /** {@inheritdoc} */
    public function errorAction(StateMachineErrorActionInterface|Closure|null $errorAction): TransitionChoiceConfigurerInterface
    {
        if ($errorAction instanceof Closure) {
            $errorAction = new StateMachineErrorInlineAction($errorAction);
        }

        $this->errorAction = $errorAction;
        return $this;
    }

    /** {@inheritdoc} */
    public function build(): StateMachineTransitionInterface
    {
        if (empty($this->source)) {
            throw new StateMachineConfigurationException('Не указан обязательный параметр source');
        }

        if (empty($this->first)) {
            throw new StateMachineConfigurationException('Не указан обязательный параметр first');
        }

        if (empty($this->last)) {
            throw new StateMachineConfigurationException('Не указан обязательный параметр last');
        }

        return new StateMachineTransitionChoice($this->source, $this->first, $this->last, $this->errorAction);
    }
}
