<?php

namespace fsm\executors;

use fsm\interfaces\StateMachineActionInterface;
use fsm\interfaces\StateMachineContextInterface;
use fsm\interfaces\StateMachineErrorActionInterface;
use yii\base\Event;

/**
 * Class StateMachineActionEvent
 *
 * @property-read StateMachineContextInterface $context {@see self::getContext()}
 * @property-read StateMachineActionInterface $action {@see self::getAction()}
 * @property-read StateMachineErrorActionInterface|null $errorAction {@see self::getErrorAction()}
 * @property-read float|null $duration {@see self::getDuration()}
 */
class StateMachineActionEvent extends Event
{
    private StateMachineContextInterface $_context;
    private StateMachineActionInterface $_action;
    private ?StateMachineErrorActionInterface $_errorAction;
    private ?float $_duration;

    public function __construct(StateMachineContextInterface $context, StateMachineActionInterface $action, ?StateMachineErrorActionInterface $errorAction, ?float $duration = null, array $config = [])
    {
        parent::__construct($config);
        $this->_context = $context;
        $this->_action = $action;
        $this->_errorAction = $errorAction;
        $this->_duration = $duration;
    }

    public function getAction(): StateMachineActionInterface
    {
        return $this->_action;
    }

    public function getDuration(): ?float
    {
        return $this->_duration;
    }

    public function getContext(): StateMachineContextInterface
    {
        return $this->_context;
    }

    public function getErrorAction(): ?StateMachineErrorActionInterface
    {
        return $this->_errorAction;
    }
}
