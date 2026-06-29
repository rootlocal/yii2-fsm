<?php

namespace fsm;

use fsm\context\StateMachineContext;
use fsm\context\StateMachineContextEvent;
use fsm\exceptions\StateMachineGuardException;
use fsm\exceptions\StateMachineInvalidConfigException;
use fsm\executors\ActionExecutor;
use fsm\executors\GuardExecutor;
use fsm\executors\StateMachineActionEvent;
use fsm\interfaces\StateMachineContextInterface;
use fsm\interfaces\StateMachineInterface;
use fsm\interfaces\StateMachineListenerInterface;
use fsm\interfaces\StateMachineMonitorInterface;
use fsm\interfaces\StateMachinePersisterInterface;
use fsm\interfaces\StateMachineTransitionInterface;
use fsm\persister\StateMachineDummyPersister;
use fsm\transitions\StateMachineTransitionAbstract;
use fsm\transitions\StateMachineTransitionEvent;
use Throwable;
use Yii;
use yii\base\Component;
use yii\base\Event;

abstract class StateMachineAbstract extends Component implements StateMachineInterface
{
    /** @var string Событие при инициализации */
    public const STATE_MACHINE_INIT_EVENT = 'STATE_MACHINE_INIT_EVENT';
    /** @var string Событие, выполняющее перед переходом */
    public const STATE_MACHINE_BEFORE_TRANSITION_EVENT = 'STATE_MACHINE_BEFORE_TRANSITION_EVENT';
    /** @var string Событие, выполняющее после совершения перехода в другую вершину графа */
    public const STATE_MACHINE_AFTER_TRANSITION_EVENT = 'STATE_MACHINE_AFTER_TRANSITION_EVENT';
    /** @var string Событие не разрешено */
    public const STATE_MACHINE_EVENT_NOT_ACCEPTED_EVENT = 'STATE_MACHINE_EVENT_NOT_ACCEPTED_EVENT';
    /** @var string Событие при запуске машины */
    public const STATE_MACHINE_STARTED_EVENT = 'STATE_MACHINE_STARTED_EVENT';
    /** @var string Событие при остановке машины */
    public const STATE_MACHINE_STOPPED_EVENT = 'STATE_MACHINE_STOPPED_EVENT';
    /** @var string Событие, выполняющее во время перехода из одной вершины графа в другую */
    public const STATE_MACHINE_TRANSITION_EVENT = 'STATE_MACHINE_TRANSITION_EVENT';
    /** @var string Событие, выполняющее перед выполнением действия */
    public const STATE_MACHINE_BEFORE_RUN_ACTION_EVENT = 'STATE_MACHINE_BEFORE_RUN_ACTION_EVENT';
    /** @var string Событие, выполняющее после выполнения действия */
    public const STATE_MACHINE_AFTER_RUN_ACTION_EVENT = 'STATE_MACHINE_AFTER_RUN_ACTION_EVENT';
    /** @var string Событие, при возникновении ошибки */
    public const STATE_MACHINE_ERROR_EVENT = 'STATE_MACHINE_ERROR_EVENT';
    /** @var string Событие перед сохранением состоянием */
    public const STATE_MACHINE_BEFORE_PERSIST_EVENT = 'STATE_MACHINE_BEFORE_PERSIST_EVENT';
    /** @var string Событие после сохранения состояния */
    public const STATE_MACHINE_AFTER_PERSIST_EVENT = 'STATE_MACHINE_AFTER_PERSIST_EVENT';
    /** @var string Событие вызываемое до восстановления состояния */
    public const STATE_MACHINE_BEFORE_RESTORE_EVENT = 'STATE_MACHINE_BEFORE_RESTORE_EVENT';
    /** @var string Событие вызываемое после восстановления состояния */
    public const STATE_MACHINE_AFTER_RESTORE_EVENT = 'STATE_MACHINE_AFTER_RESTORE_EVENT';

    public bool $autoStartup = false;
    private ?StateMachineMonitorInterface $_monitor = null;
    private ?StateMachineListenerInterface $_listener = null;
    /** @var string|null Начальное состояние fsm */
    public ?string $initial = null;
    /** @var string|null Конечное состояние fsm */
    public ?string $end = null;
    private StateMachineContextInterface $_context;
    private ?StateMachinePersisterInterface $_stateMachinePersister = null;


    public function __construct(?string $machineId = null, array $config = [])
    {
        parent::__construct($config);

        if (empty($machineId)) {
            $machineId = uniqid();
        }

        $this->_context = new StateMachineContext($machineId, $this);
        $event = new StateMachineEvent($this);
        $this->trigger(static::STATE_MACHINE_INIT_EVENT, $event);
    }

    public function getId(): string
    {
        return $this->context->machineId;
    }

    /** {@inheritdoc} */
    public function start(): bool
    {
        if ($this->context->isRunning) {
            return false;
        }

        if ($this->monitor !== null) {
            Event::on(ActionExecutor::class, static::STATE_MACHINE_AFTER_RUN_ACTION_EVENT, function (StateMachineActionEvent $event) {
                $this->monitor->action($event->action, $event->duration);
            });
        }

        if ($this->listener !== null) {
            Event::on(ActionExecutor::class, static::STATE_MACHINE_ERROR_EVENT, function (StateMachineErrorEvent $event) {
                $this->listener->stateMachineError($this, $event->error);
            });

            Event::on(GuardExecutor::class, static::STATE_MACHINE_ERROR_EVENT, function (StateMachineErrorEvent $event) {
                $this->listener->stateMachineError($this, $event->error);
            });

            Event::on(StateMachineAbstract::class, static::STATE_MACHINE_EVENT_NOT_ACCEPTED_EVENT, function (StateMachineEvent $event) {
                $this->listener->eventNotAccepted($event->stateMachine->context);
            });

            Event::on(StateMachineTransitionAbstract::class, StateMachineTransitionAbstract::STATE_MACHINE_NOT_ACCEPTED_TRANSITION_EVENT, function (StateMachineTransitionEvent $event) {
                $this->listener->eventNotAccepted($event->context);
            });

            Event::on(StateMachineAbstract::class, static::STATE_MACHINE_STARTED_EVENT, function (StateMachineEvent $event) {
                $this->listener->stateMachineStarted($event->stateMachine);
            });

            Event::on(StateMachineAbstract::class, static::STATE_MACHINE_STOPPED_EVENT, function (StateMachineEvent $event) {
                $this->listener->stateMachineStopped($event->stateMachine);
            });

            Event::on(StateMachineContext::class, $this->context::CONTEXT_STATE_CHANGED_EVENT, function (StateMachineContextEvent $event) {
                $this->listener->stateChanged($event->context, $event->context->lastState, $event->context->state);
            });

            Event::on(StateMachineAbstract::class, static::STATE_MACHINE_TRANSITION_EVENT, function (StateMachineTransitionEvent $event) {
                $this->listener->transition($event->context, $event->transition);
            });
        }

        $this->context->isRunning = true;
        $this->context->state = $this->initial;
        $event = new StateMachineEvent($this);
        $this->trigger(static::STATE_MACHINE_STARTED_EVENT, $event);
        return true;
    }

    /** {@inheritdoc} */
    public function stop(): bool
    {
        if (!$this->context->isRunning) {
            return false;
        }

        $this->context->isRunning = false;
        Event::off(ActionExecutor::class, static::STATE_MACHINE_AFTER_RUN_ACTION_EVENT);
        Event::off(ActionExecutor::class, static::STATE_MACHINE_ERROR_EVENT);
        Event::off(GuardExecutor::class, static::STATE_MACHINE_ERROR_EVENT);
        Event::off(StateMachineAbstract::class, static::STATE_MACHINE_EVENT_NOT_ACCEPTED_EVENT);
        Event::off(StateMachineTransitionAbstract::class, StateMachineTransitionAbstract::STATE_MACHINE_NOT_ACCEPTED_TRANSITION_EVENT);
        Event::off(StateMachineAbstract::class, static::STATE_MACHINE_STARTED_EVENT);
        Event::off(StateMachineContext::class, $this->context::CONTEXT_STATE_CHANGED_EVENT);
        Event::off(StateMachineAbstract::class, static::STATE_MACHINE_TRANSITION_EVENT);

        $event = new StateMachineEvent($this);
        $this->trigger(static::STATE_MACHINE_STOPPED_EVENT, $event);
        Event::off(StateMachineAbstract::class, static::STATE_MACHINE_STOPPED_EVENT);

        $this->context->contextStorage->flush();
        return true;
    }

    public function getState(): ?string
    {
        return $this->context->state;
    }

    /** {@inheritdoc} */
    public function getLastState(): ?string
    {
        return $this->context->lastState;
    }

    private float $beforeRunTransitionStartTime = 0;

    protected function beforeRunTransition(StateMachineTransitionInterface $transition): bool
    {
        $this->beforeRunTransitionStartTime = microtime(true);
        $event = new StateMachineEvent($this);
        $this->trigger(static::STATE_MACHINE_BEFORE_TRANSITION_EVENT, $event);

        return $event->isValid;
    }

    /**
     * @param StateMachineTransitionInterface $transition
     * @return void
     * @throws StateMachineGuardException
     */
    protected function runTransition(StateMachineTransitionInterface $transition): void
    {
        if (!$this->context->isRunning) {
            $notAcceptedEvent = new StateMachineEvent($this);
            $this->trigger(static::STATE_MACHINE_EVENT_NOT_ACCEPTED_EVENT, $notAcceptedEvent);
            return;
        }

        if ($this->beforeRunTransition($transition)) {
            $runEvent = new StateMachineTransitionEvent($this->context, $transition);
            $this->trigger(static::STATE_MACHINE_TRANSITION_EVENT, $runEvent);
            $this->context = $transition->run($this->context);
            $this->afterRunTransition($transition);
        }
    }

    /**
     * @param StateMachineTransitionInterface $transition
     * @return void
     */
    protected function afterRunTransition(StateMachineTransitionInterface $transition): void
    {
        $event = new StateMachineEvent($this);
        $this->trigger(static::STATE_MACHINE_AFTER_TRANSITION_EVENT, $event);
        $duration = round(microtime(true) - $this->beforeRunTransitionStartTime, 4);
        $this->_monitor?->transition($transition, $duration);
        $this->context->transition = null;

        if (!empty($this->end) && $this->end === $this->state) {
            $this->stop();
        }
    }

    /** {@inheritdoc} */
    public function getContext(): StateMachineContextInterface
    {
        return $this->_context;
    }

    /** {@inheritdoc} */
    public function setContext(StateMachineContextInterface $context): void
    {
        $this->_context = $context;
    }

    /** {@inheritdoc} */
    public function setMonitor(StateMachineMonitorInterface|null $monitor): void
    {
        $this->_monitor = $monitor;
    }

    /** {@inheritdoc} */
    public function getMonitor(): ?StateMachineMonitorInterface
    {
        return $this->_monitor;
    }

    /** {@inheritdoc} */
    public function setListener(StateMachineListenerInterface|null $listener): void
    {
        $this->_listener = $listener;
    }

    /** {@inheritdoc} */
    public function getListener(): ?StateMachineListenerInterface
    {
        return $this->_listener;
    }

    /** {@inheritdoc} */
    public function getStateMachinePersister(): StateMachinePersisterInterface
    {
        try {
            if ($this->_stateMachinePersister === null) {
                $this->_stateMachinePersister = Yii::createObject(['class' => StateMachineDummyPersister::class]);
            }
            return $this->_stateMachinePersister;
        } catch (Throwable $e) {
            throw new StateMachineInvalidConfigException($e->getMessage(), $e->getCode(), $e);
        }
    }

    /** {@inheritdoc} */
    public function setStateMachinePersister(StateMachinePersisterInterface|null $stateMachinePersister): void
    {
        if ($stateMachinePersister !== null) {
            $this->_stateMachinePersister = $stateMachinePersister;
        }
    }
}
