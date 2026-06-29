<?php

namespace fsm;

use yii\base\Event;
use fsm\interfaces\StateMachineInterface;

/**
 * Class StateMachineEvent
 *
 * @property-read StateMachineInterface $stateMachine {@see self::getStateMachine()}
 * @property-read bool $isValid {@see self::getIsValid()}
 */
class StateMachineEvent extends Event
{
    private StateMachineInterface $_stateMachine;
    private bool $_isValid = true;

    public function __construct(StateMachineInterface $stateMachine, array $config = [])
    {
        $this->_stateMachine = $stateMachine;
        parent::__construct($config);
    }


    public function getStateMachine(): StateMachineInterface
    {
        return $this->_stateMachine;
    }

    public function getIsValid(): bool
    {
        return $this->_isValid;
    }


}
