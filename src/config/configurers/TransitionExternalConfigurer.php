<?php

namespace fsm\config\configurers;

use fsm\config\exceptions\StateMachineConfigurationException;
use fsm\inline\StateMachineErrorInlineAction;
use fsm\inline\StateMachineInlineGuard;
use fsm\interfaces\conf\builders\TransitionConfigurerBuildInterface;
use fsm\interfaces\conf\configurers\TransitionExternalConfigurerInterface;
use fsm\interfaces\StateMachineActionInterface;
use fsm\interfaces\StateMachineErrorActionInterface;
use fsm\interfaces\StateMachineGuardInterface;
use fsm\interfaces\StateMachineTransitionInterface;
use fsm\transitions\StateMachineTransitionDefault;
use Closure;

class TransitionExternalConfigurer extends TransitionConfigurerAbstract implements TransitionExternalConfigurerInterface, TransitionConfigurerBuildInterface
{
    private ?string $source = null;
    private ?string $target = null;

    private ?string $event = null;
    private ?StateMachineActionInterface $action = null;
    private ?StateMachineGuardInterface $guard = null;
    private ?StateMachineErrorActionInterface $errorAction = null;


    /** {@inheritdoc} */
    public function source(string $source): TransitionExternalConfigurerInterface
    {
        $this->source = $source;
        return $this;
    }

    /** {@inheritdoc} */
    public function target(string $target): TransitionExternalConfigurerInterface
    {
        $this->target = $target;
        return $this;
    }

    /** {@inheritdoc} */
    public function event(?string $event): TransitionExternalConfigurerInterface
    {
        $this->event = $event;
        return $this;
    }

    /** {@inheritdoc} */
    public function action(?StateMachineActionInterface $action): TransitionExternalConfigurerInterface
    {
        $this->action = $action;
        return $this;
    }

    /** {@inheritdoc} */
    public function guard(StateMachineGuardInterface|Closure|null $guard): TransitionExternalConfigurerInterface
    {
        if ($guard instanceof Closure) {
            $guard = new StateMachineInlineGuard($guard);
        }

        $this->guard = $guard;
        return $this;
    }

    /** {@inheritdoc} */
    public function errorAction(StateMachineErrorActionInterface|Closure|null $errorAction): TransitionExternalConfigurerInterface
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

        if (empty($this->target)) {
            throw new StateMachineConfigurationException('Не указан обязательный параметр target');
        }

        return new StateMachineTransitionDefault($this->source, $this->target, $this->event, $this->action, $this->guard, $this->errorAction);
    }
}
