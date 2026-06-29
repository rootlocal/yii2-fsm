<?php

namespace fsm;

use yii\base\Component;
use fsm\executors\ActionExecutor;
use fsm\interfaces\StateMachineActionInterface;
use fsm\interfaces\StateMachineContextInterface;
use fsm\interfaces\StateMachineErrorActionInterface;
use fsm\interfaces\StateMachineStateEntryInterface;

class StateMachineStateEntry extends Component implements StateMachineStateEntryInterface
{
    private string $_name;
    private StateMachineActionInterface $_action;
    private ?StateMachineErrorActionInterface $_errorAction;


    public function __construct(string $name, StateMachineActionInterface $action, ?StateMachineErrorActionInterface $errorAction = null)
    {
        parent::__construct([]);
        $this->_name = $name;
        $this->_action = $action;
        $this->_errorAction = $errorAction;
    }

    /** {@inheritdoc} */
    public function getName(): string
    {
        return $this->_name;
    }

    /** {@inheritdoc} */
    public function getAction(): StateMachineActionInterface
    {
        return $this->_action;
    }

    /** {@inheritdoc} */
    public function getErrorAction(): ?StateMachineErrorActionInterface
    {
        return $this->_errorAction;
    }

    /** {@inheritdoc} */
    public function runAction(StateMachineContextInterface $context): StateMachineContextInterface
    {
        // здесь проверка guard не нужна, тк переход машины в другое состояние уже был
        // и машина уже находится в новом состоянии
        ActionExecutor::instance()->execute($context, $this->action, $this->errorAction);
        return $context;
    }
}
