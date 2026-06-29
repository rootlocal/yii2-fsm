<?php

namespace fsm\interfaces;

use fsm\defaults\StateMachineListenerDefault;
use fsm\defaults\StateMachineMonitorDefault;
use fsm\exceptions\StateMachineGuardException;
use fsm\exceptions\StateMachineInvalidConfigException;
use fsm\exceptions\StateMachineRuntimeException;

/**
 * @property-read  string $id Ид машины {@see self::getId()}
 * @property StateMachineContextInterface $context Контекст машины {@see self::getContext()} {@see self::setContext()}
 *
 * @property string|null $lastState Предыдущее состояние машины {@see self::getLastState()}
 * @property-read ?string $state Текущее состояние машины {@see self::getState()}
 * @property StateMachineMonitorInterface|null $monitor Монитор, можно отслеживать, дебажить или логировать работу машины {@see self::setMonitor()} {@see self::getMonitor()}
 * Чтобы это сделать необходимо имплементировать интерфейс {@see StateMachineMonitorInterface} также есть стандартная реализация монитора для примера {@see StateMachineMonitorDefault}
 * @property StateMachineListenerInterface|null $listener Листенер, таже можно отслеживать, дебажить и логировать работу мащины {@see self::setListener()} {@see self::getListener()}
 * Чтобы это сделать необходимо имплементировать интерфейс {@see StateMachineListenerInterface} также есть стандартная реализация листенера для примера {@see StateMachineListenerDefault}
 * @property StateMachinePersisterInterface|null $stateMachinePersister Персистер для сохранения состояния конечного автомата {@see self::getStateMachinePersister()} {@see self::setStateMachinePersister()}
 */
interface StateMachineInterface
{
    /**
     * Ид Машины
     * @return string
     */
    public function getId(): string;

    /**
     * Запуск машины
     * @return bool
     * @throws StateMachineGuardException
     */
    public function start(): bool;

    /**
     * Остановка машины
     * @return bool
     */
    public function stop(): bool;

    /**
     * Получение текущего состояния машины
     * @return string|null
     */
    public function getState(): ?string;

    /**
     * Получение предыдущего состояния машины
     * @return string|null
     */
    public function getLastState(): ?string;

    /**
     * Оправить машине событие. Если Событие есть для текущей вершины графа и разрешено данное событие (допустим по guard)
     * тогда машина передёт в данную вершину графа и изменит свое состояние
     * @param string $event
     * @return bool
     * @throws StateMachineGuardException
     */
    public function sendEvent(string $event): bool;

    /**
     * Добавление перехода
     * @param StateMachineTransitionInterface|StateMachineTransitionDefaultInterface|StateMachineTransitionChoiceInterface $transition
     * @return void
     * @throws StateMachineRuntimeException
     */
    public function addTransition(StateMachineTransitionInterface|StateMachineTransitionDefaultInterface|StateMachineTransitionChoiceInterface $transition): void;

    /**
     * Установка переходов массивом. При этом существующие удаляются
     * @param array|StateMachineTransitionInterface[] $transitions
     * @return void
     * @throws StateMachineRuntimeException
     */
    public function setTransitions(array $transitions): void;

    /**
     * Установка состояний входа, массивом. При этом существующие удаляются
     * @param array|StateMachineStateEntryInterface[] $statesEntry
     */
    public function setStatesEntry(array $statesEntry): void;

    /**
     * Добавление Состояния входа {@see StateMachineStateEntryInterface}
     * @param StateMachineStateEntryInterface $stateEntry
     * @return void
     */
    public function addStateEntry(StateMachineStateEntryInterface $stateEntry): void;

    /**
     * Получение контекста машины
     * @return StateMachineContextInterface
     */
    public function getContext(): StateMachineContextInterface;

    /**
     * Установка контекста машины
     * @param StateMachineContextInterface $context
     * @return void
     */
    public function setContext(StateMachineContextInterface $context): void;

    /**
     * Монитор, можно отслеживать, дебажить или логировать работу машины {@see self::setMonitor()}
     * Чтобы это сделать необходимо имплементировать интерфейс {@see StateMachineMonitorInterface}
     * также есть стандартная реализация монитора для примера {@see StateMachineMonitorDefault}
     * @param StateMachineMonitorInterface|null $monitor
     * @return void
     */
    public function setMonitor(StateMachineMonitorInterface|null $monitor): void;

    /**
     * Возращает текущий monitor
     * @return StateMachineMonitorInterface|null
     */
    public function getMonitor(): ?StateMachineMonitorInterface;

    /**
     * Листенер, таже можно отслеживать, дебажить и логировать работу мащины {@see self::setListener()}
     * Чтобы это сделать необходимо имплементировать интерфейс {@see StateMachineListenerInterface}
     * также есть стандартная реализация листенера для примера {@see StateMachineListenerDefault}
     * @param StateMachineListenerInterface|null $listener
     * @return void
     */
    public function setListener(StateMachineListenerInterface|null $listener): void;

    /**
     * Возвращает listener
     * @return StateMachineListenerInterface|null
     */
    public function getListener(): ?StateMachineListenerInterface;

    /**
     * Возвращает текущий персистер
     * @return StateMachinePersisterInterface
     * @throws StateMachineInvalidConfigException
     */
    public function getStateMachinePersister(): StateMachinePersisterInterface;

    /**
     * Устанавливает персистер
     * @param StateMachinePersisterInterface|null $stateMachinePersister
     */
    public function setStateMachinePersister(StateMachinePersisterInterface|null $stateMachinePersister): void;

    /**
     * Функция сохранения состояния конечного автомата
     * @return bool
     */
    public function persist(): bool;

    /**
     * Метод восстановления сохраненного состояния
     * @return bool
     */
    public function restore(): bool;
}
