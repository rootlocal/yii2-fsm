<?php

namespace fsm\interfaces;

/**
 * @property-read string $source Вершина графа, из которой выполняется переход {@see self::getSource()}
 * @property-read string $target Вершина назначения куда будет выполняться переход {@see self::getTarget()}
 * @property-read ?string $event Отправляемое событие (триггер) для запуска перехода {@see self::getEvent()}
 *
 * @phpstan-require-extends \fsm\transitions\StateMachineTransitionAbstract
 */
interface StateMachineTransitionDefaultInterface extends StateMachineTransitionInterface
{
    /**
     * Вершина графа, из которой выполняется переход
     * @return string
     */
    public function getSource(): string;

    /**
     * Вершина назначения куда будет выполняться переход
     * @return string
     */
    public function getTarget(): string;

    /**
     * Отправляемое событие (триггер) для запуска перехода
     * Если событие не указано, то будет выполняться безусловный переход
     * @return string|null
     */
    public function getEvent(): ?string;
}
