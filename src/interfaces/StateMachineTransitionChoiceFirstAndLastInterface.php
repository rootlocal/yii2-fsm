<?php

namespace fsm\interfaces;

/**
 * @property-read string $state Получение текущего состояния машины, на какой вершине графа она сейчас находится {@see self::getState()}
 *
 * @phpstan-require-extends \fsm\transitions\StateMachineTransitionAbstract
 */
interface StateMachineTransitionChoiceFirstAndLastInterface extends StateMachineTransitionInterface
{
    /**
     * Получение текущего состояния машины, на какой вершине графа она сейчас находится
     * @return string
     */
    public function getState(): string;
}
