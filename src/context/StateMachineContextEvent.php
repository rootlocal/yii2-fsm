<?php

namespace fsm\context;

use yii\base\Event;
use fsm\interfaces\StateMachineContextInterface;

/**
 * Class StateMachineContextEvent
 *
 * @property-read StateMachineContextInterface $context
 */
class StateMachineContextEvent extends Event
{
    private StateMachineContextInterface $_context;


    public function __construct(StateMachineContextInterface $context, array $config = [])
    {
        $this->_context = $context;
        parent::__construct($config);
    }

    public function getContext(): StateMachineContextInterface
    {
        return $this->_context;
    }
}
