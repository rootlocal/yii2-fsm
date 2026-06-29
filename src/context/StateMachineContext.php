<?php

namespace fsm\context;

use fsm\exceptions\StateMachineGuardException;
use fsm\interfaces\StateMachineContextStorageInterface;
use fsm\interfaces\StateMachineInterface;
use fsm\interfaces\StateMachineTransitionInterface;
use ReflectionClass;

class StateMachineContext extends StateMachineContextAbstract
{
    public const CONTEXT_STATE_CHANGED_EVENT = 'CONTEXT_STATE_CHANGED_EVENT';

    private string $_machineId;
    private bool $_isRunning = false;
    private ?string $_state = null;
    private ?string $_lastState = null;
    private ?string $_event = null;
    private ?StateMachineTransitionInterface $_transition = null;
    private ?StateMachineContextStorageInterface $_contextStorage = null;
    private StateMachineInterface $_stateMachine;


    public function __construct(string $machineId, StateMachineInterface $stateMachine, array $config = [])
    {
        $this->_machineId = $machineId;
        $this->_stateMachine = $stateMachine;
        parent::__construct($config);
    }

    /**
     * {@inheritdoc}
     */
    public function getMachineId(): ?string
    {
        return $this->_machineId;
    }

    /**
     * {@inheritdoc}
     */
    public function getIsRunning(): bool
    {
        return $this->_isRunning;
    }

    /**
     * {@inheritdoc}
     */
    public function setIsRunning(bool $isRunning): void
    {
        $this->_isRunning = $isRunning;
    }

    /**
     * {@inheritdoc}
     */
    public function getState(): ?string
    {
        return $this->_state;
    }

    /**
     * {@inheritdoc}
     */
    public function setState(?string $state): void
    {
        if ($this->state !== $state) {
            $this->_lastState = $this->_state;
            $this->_state = $state;
            $event = new StateMachineContextEvent($this);
            $this->trigger(static::CONTEXT_STATE_CHANGED_EVENT, $event);
        }
    }

    /**
     * {@inheritdoc}
     */
    public function getLastState(): ?string
    {
        return $this->_lastState;
    }

    /**
     * {@inheritdoc}
     */
    public function getEvent(): ?string
    {
        return $this->_event;
    }

    /**
     * {@inheritdoc}
     */
    public function setEvent(?string $event): void
    {
        $this->_event = $event;
    }

    /**
     * @throws StateMachineGuardException
     */
    public function sendEvent(string $event): bool
    {
        return $this->_stateMachine->sendEvent($event);
    }

    /**
     * {@inheritdoc}
     */
    public function getTransition(): ?StateMachineTransitionInterface
    {
        return $this->_transition;
    }

    /**
     * {@inheritdoc}
     */
    public function setTransition(?StateMachineTransitionInterface $transition): void
    {
        $this->_transition = $transition;
    }

    /**
     * {@inheritdoc}
     */
    public function getContextStorage(): StateMachineContextStorageInterface
    {
        if ($this->_contextStorage === null) {
            $this->_contextStorage = new StateMachineContextStorage();
        }
        return $this->_contextStorage;
    }

    public function __serialize(): array
    {
        $class = new ReflectionClass($this);
        $attributes = [];

        foreach ($class->getProperties() as $property) {
            if (!$property->isStatic()) {
                $name = $property->getName();
                $attributes[] = $name;
            }
        }

        $data = [];

        foreach ($attributes as $attribute) {
            $data[$attribute] = $this->{$attribute};
        }

        return $data;
    }

    public function __unserialize(array $data): void
    {
        foreach ($data as $attribute => $value) {
            $this->{$attribute} = $value;
        }
    }

}
