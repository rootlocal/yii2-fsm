<?php

namespace fsm\interfaces;

use fsm\exceptions\StateMachineGuardException;

/**
 * @property-read string|null $machineId Ид машины {@see self::getMachineId()}
 * @property bool $isRunning Флаг, запущенна ли машина в данный момент {@see self::getIsRunning()} {@see self::setIsRunning()}
 * @property string|null $state Текущее состояние машины {@see self::getState()} {@see self::setState()}
 * @property-read  string|null $lastState Предыдущее состояние машины {@see self::getLastState()}
 * @property string|null $event Событие, если есть {@see self::getEvent()} {@see self::setEvent()}
 * @property StateMachineTransitionInterface|null $transition Текущий переход из одной вершины графа в другую, если есть {@see self::getTransition()} {@see self::setTransition()}
 * @property-read StateMachineContextStorageInterface $contextStorage Хранилище. Можно положить и доставать данные {@see self::getContextStorage()}
 *
 * @phpstan-require-extends \fsm\context\StateMachineContextAbstract
 */
interface StateMachineContextInterface
{
    /**
     * Получение ид машины
     * @return string|null
     */
    public function getMachineId(): ?string;

    /**
     * Флаг, запущенна ли машина в данный момент. Получение
     * @return bool
     */
    public function getIsRunning(): bool;

    /**
     * Флаг, запущенна ли машина в данный момент. Установка
     * @param bool $isRunning
     * @return void
     */
    public function setIsRunning(bool $isRunning): void;

    /**
     * Получение текущего состояния машины
     * @return string|null
     */
    public function getState(): ?string;

    /**
     * Установка текущего состояния машины
     * @param string|null $state
     * @return void
     */
    public function setState(?string $state): void;

    /**
     * Получение предыдущего состояния машины
     * @return string|null
     */
    public function getLastState(): ?string;

    /**
     * Получение текущего события, отправленного машине {@see StateMachineInterface::sendEvent()}
     * @return string|null
     */
    public function getEvent(): ?string;

    /**
     * Установка текущего события машины
     * @param string|null $event
     * @return void
     */
    public function setEvent(?string $event): void;

    /**
     *  Оправить машине событие. Если Событие есть для текущей вершины графа и разрешено данное событие (допустим по guard)
     * тогда машина передёт в данную вершину графа и изменит свое состояние
     * {@see \fsm\interfaces\StateMachineInterface::sendEvent()}
     * @throws StateMachineGuardException
     */
    public function sendEvent(string $event): bool;

    /**
     * Получение перехода
     * @return StateMachineTransitionInterface|null
     */
    public function getTransition(): ?StateMachineTransitionInterface;

    /**
     * Установка перехода
     * @param StateMachineTransitionInterface|null $transition
     * @return void
     */
    public function setTransition(?StateMachineTransitionInterface $transition): void;

    /**
     * Получение объекта хранилища
     * @return StateMachineContextStorageInterface
     */
    public function getContextStorage(): StateMachineContextStorageInterface;
}
