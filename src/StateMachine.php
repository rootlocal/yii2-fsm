<?php

namespace fsm;

use fsm\exceptions\StateMachineGuardException;
use fsm\executors\GuardExecutor;
use fsm\interfaces\StateMachineStateEntryInterface;
use fsm\interfaces\StateMachineTransitionChoiceInterface;
use fsm\interfaces\StateMachineTransitionDefaultInterface;
use fsm\interfaces\StateMachineTransitionInterface;

class StateMachine extends StateMachineAbstract
{
    /** @var array Переход, для которого нужно событие event. Если event не задать, то это будет безусловный переход {@see $_transitionsUnconditional} */
    private array $_transitionsWithEvents = [];
    /** @var array|StateMachineTransitionChoiceInterface Состояние выбора (ромбик со стрелочками да/нет) (Псевдо состояние) */
    private array|StateMachineTransitionChoiceInterface $_transitionsWithChoices = [];
    /** @var array|StateMachineTransitionDefaultInterface[] Безусловные переходы, машина автоматически передёт из одного состояния в другое */
    private array $_transitionsUnconditional = [];
    /** @var array|StateMachineStateEntryInterface[] Состояние входа. При входе машины в это состояние должно выполниться действие из любого доступного ребра, ведущего к этой вершине графа */
    private array $_statesEntry = [];


    /** {@inheritdoc} */
    public function sendEvent(string $event): bool
    {
        $this->context->event = $event;
        $stateMachineEvent = new StateMachineEvent($this);

        if (array_key_exists($event, $this->_transitionsWithEvents)) {
            /** @var StateMachineTransitionDefaultInterface[] $transitions */
            $transitions = $this->_transitionsWithEvents[$event];


            foreach ($transitions as $transition) {
                $this->context->transition = $transition;
                if ($transition->source === $this->state && $transition->event === $event) {

                    // Проверка guard
                    if (!GuardExecutor::instance()->evaluate($this->context, $transition->guard, $transition->errorAction)) {
                        $this->trigger(self::STATE_MACHINE_EVENT_NOT_ACCEPTED_EVENT, $stateMachineEvent);
                        return false;
                    }

                    // выполняем переход
                    $this->runTransition($transition);

                    return true;
                }
            }

        }

        $this->trigger(self::STATE_MACHINE_EVENT_NOT_ACCEPTED_EVENT, $stateMachineEvent);
        return false;
    }

    /** {@inheritdoc} */
    public function start(): bool
    {
        if (parent::start()) {
            $this->transitionWithUnconditional();
            $this->transitionWithGuard();
            return true;
        }

        return false;
    }

    /** @throws StateMachineGuardException */
    protected function afterRunTransition(StateMachineTransitionInterface $transition): void
    {
        parent::afterRunTransition($transition);

        // Выполнение действия Состояния входа
        if (array_key_exists($this->context->state, $this->_statesEntry)) {
            /** @var StateMachineStateEntryInterface $stateEntry */
            $stateEntry = $this->_statesEntry[$this->context->state];
            $this->context = $stateEntry->runAction($this->context);
        }

        $this->transitionWithUnconditional();
        $this->transitionWithGuard();
    }

    /** @throws StateMachineGuardException */
    protected function transitionWithUnconditional()
    {
        foreach ($this->_transitionsUnconditional as $transition) {
            $this->context->transition = $transition;

            if ($this->state === $transition->source) {

                if (!GuardExecutor::instance()->evaluate($this->context, $transition->guard, $transition->errorAction)) {
                    continue;
                }

                $this->runTransition($transition);
            }

        }
    }

    /** @throws StateMachineGuardException */
    protected function transitionWithGuard()
    {
        foreach ($this->_transitionsWithChoices as $transition) {
            /** @var StateMachineTransitionChoiceInterface $transition */

            $this->context->transition = $transition;

            if ($this->state === $transition->source) {
                $this->runTransition($transition);
            }

        }
    }

    /** {@inheritdoc} */
    public function addTransition(StateMachineTransitionInterface $transition): void
    {
        if ($transition instanceof StateMachineTransitionChoiceInterface) {
            if (!array_key_exists($transition->name, $this->_transitionsWithChoices)) {
                $this->_transitionsWithChoices[$transition->name] = $transition;
            }
        } elseif ($transition instanceof StateMachineTransitionDefaultInterface) {
            if (!array_key_exists($transition->name, $this->_transitionsWithEvents) && $transition->event !== null) {
                $this->_transitionsWithEvents[$transition->event][$transition->name] = $transition;
            } elseif (!array_key_exists($transition->name, $this->_transitionsWithEvents)) {
                $this->_transitionsUnconditional[$transition->name] = $transition;
            }
        }
    }

    /** {@inheritdoc} */
    public function setTransitions(array $transitions): void
    {
        foreach ($transitions as $transition) {
            $this->addTransition($transition);
        }
    }

    /** {@inheritdoc} */
    public function setStatesEntry(array $statesEntry): void
    {
        foreach ($statesEntry as $stateEntry) {
            $this->addStateEntry($stateEntry);
        }
    }

    /** {@inheritdoc} */
    public function addStateEntry(StateMachineStateEntryInterface $stateEntry): void
    {
        if (!array_key_exists($stateEntry->name, $this->_statesEntry)) {
            $this->_statesEntry[$stateEntry->name] = $stateEntry;
        }
    }

    /** {@inheritdoc} */
    public function persist(): bool
    {
        $event = new StateMachineEvent($this);
        $this->trigger(static::STATE_MACHINE_BEFORE_PERSIST_EVENT, $event);

        if ($event->isValid) {
            $this->stateMachinePersister?->persist($this);
            $event = new StateMachineEvent($this);
            $this->trigger(static::STATE_MACHINE_AFTER_PERSIST_EVENT, $event);
            return true;
        }

        return false;
    }

    /** {@inheritdoc} */
    public function restore(): bool
    {
        if ($this->stateMachinePersister !== null) {
            $event = new StateMachineEvent($this);
            $this->trigger(static::STATE_MACHINE_BEFORE_RESTORE_EVENT, $event);

            if ($event->isValid) {
                $restored = $this->stateMachinePersister->restore($this);
                $this->setContext($restored->getContext());
                $event = new StateMachineEvent($this);
                $this->trigger(static::STATE_MACHINE_AFTER_RESTORE_EVENT, $event);
                return true;
            }
        }

        return false;
    }

}
