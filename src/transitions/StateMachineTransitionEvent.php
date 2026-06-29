<?php

namespace fsm\transitions;

use yii\base\Event;
use fsm\interfaces\StateMachineContextInterface;
use fsm\interfaces\StateMachineTransitionInterface;

/**
 * Class StateMachineTransitionEvent
 *
 * @property-read StateMachineContextInterface $context {@see self::getContext()}
 * @property-read StateMachineTransitionInterface $transition {@see self::getTransition()}
 * @property-read bool $isValid {@see self::getIsValid()}
 * @property-read float|null $duration {@see self::getDuration()}
 */
class StateMachineTransitionEvent extends Event
{
    private StateMachineTransitionInterface $_transition;
    private StateMachineContextInterface $_context;
    private bool $_isValid = true;
    private ?float $_duration;


    public function __construct(StateMachineContextInterface $context, StateMachineTransitionInterface $transition, ?float $duration = null, array $config = [])
    {
        parent::__construct($config);
        $this->_transition = $transition;
        $this->_context = $context;
        $this->_duration = $duration;
    }

    public function getTransition(): StateMachineTransitionInterface
    {
        return $this->_transition;
    }

    public function getContext(): StateMachineContextInterface
    {
        return $this->_context;
    }

    public function getIsValid(): bool
    {
        return $this->_isValid;
    }

    public function getDuration(): ?float
    {
        return $this->_duration;
    }
}
