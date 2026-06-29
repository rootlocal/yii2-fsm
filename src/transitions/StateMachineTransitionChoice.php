<?php

namespace fsm\transitions;

use fsm\exceptions\StateMachineRuntimeException;
use fsm\interfaces\StateMachineActionInterface;
use fsm\interfaces\StateMachineErrorActionInterface;
use fsm\interfaces\StateMachineTransitionChoiceFirstAndLastInterface;
use fsm\interfaces\StateMachineTransitionChoiceInterface;

/**
 * Class StateMachineTransitionChoice
 *
 * Состояние выбора (ромбик со стрелочками да/нет) (Псевдо состояние)
 */
class StateMachineTransitionChoice extends StateMachineTransitionAbstract implements StateMachineTransitionChoiceInterface
{
    private ?string $_name = null;
    private string $_source;
    private StateMachineTransitionChoiceFirstAndLastInterface $_first;
    private StateMachineTransitionChoiceFirstAndLastInterface $_last;

    /**
     * @throws StateMachineRuntimeException
     */
    public function __construct(string $source, StateMachineTransitionChoiceFirstAndLastInterface $first, StateMachineTransitionChoiceFirstAndLastInterface $last, ?StateMachineErrorActionInterface $errorAction = null)
    {
        parent::__construct(null, null, $errorAction);
        $this->_source = $source;
        $this->_first = $first;
        $this->_last = $last;

        if ($this->first->guard === null && $this->last->guard === null) {
            throw new StateMachineRuntimeException('не задан guard. Нужно задать проверку guard у first или last');
        }
        if ($this->first->guard !== null && $this->last->guard !== null) {
            throw new StateMachineRuntimeException('guard может быть только у одного только у first или last');
        }
    }

    /** {@inheritdoc} */
    public function getName(): ?string
    {
        if ($this->_name === null) {
            $this->_name = sprintf(' <-%s-%s<-(%s)->%s-%s-> ', $this->first->state, $this->firstActionName, $this->source, $this->lastActionName, $this->last->state);
        }

        return $this->_name;
    }

    private ?string $_firstActionName = null;

    /** {@inheritdoc} */
    public function getFirstActionName(): ?string
    {
        if ($this->_firstActionName === null) {
            $this->_firstActionName = $this->generateActionName($this->first->action);
        }

        return $this->_firstActionName;
    }

    private ?string $_lastActionName = null;

    /** {@inheritdoc} */
    public function getLastActionName(): ?string
    {
        if ($this->_lastActionName === null) {
            $this->_lastActionName = $this->generateActionName($this->last->action);
        }

        return $this->_lastActionName;
    }

    /**
     * @param StateMachineActionInterface|null $action
     * @return string|null
     */
    protected function generateActionName(?StateMachineActionInterface $action): ?string
    {
        if ($action === null) {
            return null;
        }

        $classExploded = explode('\\', get_class($action));

        return end($classExploded);
    }

    /** {@inheritdoc} */
    public function getSource(): string
    {
        return $this->_source;
    }

    /** {@inheritdoc} */
    public function getFirst(): StateMachineTransitionChoiceFirstAndLastInterface
    {
        return $this->_first;
    }

    /** {@inheritdoc} */
    public function getLast(): StateMachineTransitionChoiceFirstAndLastInterface
    {
        return $this->_last;
    }

}
