<?php

namespace fsm\transitions;

use fsm\executors\ActionExecutor;
use fsm\executors\GuardExecutor;
use fsm\interfaces\StateMachineActionInterface;
use fsm\interfaces\StateMachineContextInterface;
use fsm\interfaces\StateMachineErrorActionInterface;
use fsm\interfaces\StateMachineGuardInterface;
use fsm\interfaces\StateMachineTransitionChoiceInterface;
use fsm\interfaces\StateMachineTransitionDefaultInterface;
use fsm\interfaces\StateMachineTransitionInterface;
use yii\base\Component;

abstract class StateMachineTransitionAbstract extends Component implements StateMachineTransitionInterface
{
    /** @var string Событие до перехода */
    public const STATE_MACHINE_BEFORE_TRANSITION_EVENT = 'STATE_MACHINE_BEFORE_TRANSITION_EVENT';
    /** @var string Событие после перехода */
    public const STATE_MACHINE_AFTER_TRANSITION_EVENT = 'STATE_MACHINE_AFTER_TRANSITION_EVENT';
    /** @var string Событие когда нет доступного пути от одной вершины к другой */
    public const STATE_MACHINE_NOT_ACCEPTED_TRANSITION_EVENT = 'STATE_MACHINE_NOT_ACCEPTED_TRANSITION_EVENT';

    private ?string $_name = null;
    private ?StateMachineActionInterface $_action;
    private ?StateMachineErrorActionInterface $_errorAction;
    private ?StateMachineGuardInterface $_guard;


    public function __construct(?StateMachineActionInterface $action = null, ?StateMachineGuardInterface $guard = null, ?StateMachineErrorActionInterface $errorAction = null)
    {
        parent::__construct([]);

        $this->_action = $action;
        $this->_guard = $guard;
        $this->_errorAction = $errorAction;
    }

    /** {@inheritdoc} */
    public function getName(): ?string
    {
        if ($this->_name === null) {
            $this->_name = uniqid();
        }

        return $this->_name;
    }

    /** {@inheritdoc} */
    public function getAction(): ?StateMachineActionInterface
    {
        return $this->_action;
    }

    /** {@inheritdoc} */
    public function getErrorAction(): ?StateMachineErrorActionInterface
    {
        return $this->_errorAction;
    }

    /** {@inheritdoc} */
    public function getGuard(): ?StateMachineGuardInterface
    {
        return $this->_guard;
    }

    /** @var float|int Время начала выполнение перехода (microtime) */
    private float|int $startRunTime = 0;

    /**
     * Выполнение действия перед переходом
     * @param StateMachineContextInterface $context
     * @return bool
     */
    protected function beforeRun(StateMachineContextInterface $context): bool
    {
        $this->startRunTime = microtime(true);
        $event = new StateMachineTransitionEvent($context, $this);
        $this->trigger(static::STATE_MACHINE_BEFORE_TRANSITION_EVENT, $event);
        return $event->isValid;
    }

    /** {@inheritdoc} */
    public function run(StateMachineContextInterface $context): StateMachineContextInterface
    {
        if (!$this->beforeRun($context)) {
            return $context;
        }

        if ($this instanceof StateMachineTransitionChoiceInterface) {
            if ($this->first->guard !== null) { // Сначала проверим first, если у first не задан guard - то уже будем проверять last
                $guard = GuardExecutor::instance()->evaluate($context, $this->first->guard, $this->first->errorAction !== null ? $this->first->errorAction : $this->errorAction);
            } else {
                // Инвертируем, тк правое выражение (last) true. Чтобы не париться дальше
                $guard = !(GuardExecutor::instance()->evaluate($context, $this->last->guard, $this->last->errorAction !== null ? $this->last->errorAction : $this->errorAction));
            }

            if ($guard) {
                ActionExecutor::instance()->execute($context, $this->first->action, $this->first->errorAction !== null ? $this->first->errorAction : $this->errorAction);
                $context->state = $this->first->state;
            } else {
                ActionExecutor::instance()->execute($context, $this->last->action, $this->last->errorAction !== null ? $this->last->errorAction : $this->errorAction);
                $context->state = $this->last->state;
            }
        } elseif ($this instanceof StateMachineTransitionDefaultInterface) {
            if (!GuardExecutor::instance()->evaluate($context, $this->guard, $this->errorAction)) {

                $stateMachineEvent = new StateMachineTransitionEvent($context, $this);
                $this->trigger(static::STATE_MACHINE_NOT_ACCEPTED_TRANSITION_EVENT, $stateMachineEvent);

                return $context;
            }

            ActionExecutor::instance()->execute($context, $this->action, $this->errorAction);
            $context->state = $this->target;
        }


        $this->afterRun($context);
        return $context;
    }

    /**
     * Выполнение действия после перехода
     * @param StateMachineContextInterface $context
     * @return void
     */
    protected function afterRun(StateMachineContextInterface $context): void
    {
        $duration = round(microtime(true) - $this->startRunTime, 4);
        $event = new StateMachineTransitionEvent($context, $this, $duration);
        $this->trigger(static::STATE_MACHINE_AFTER_TRANSITION_EVENT, $event);
    }

}
