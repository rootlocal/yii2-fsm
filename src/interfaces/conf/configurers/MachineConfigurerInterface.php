<?php

namespace fsm\interfaces\conf\configurers;

use fsm\interfaces\StateMachineListenerInterface;
use fsm\interfaces\StateMachineMonitorInterface;
use fsm\interfaces\StateMachinePersisterInterface;

interface MachineConfigurerInterface
{
    /**
     * Установка ID машины
     * @param string $machineId Идентификатор машины
     * @return MachineConfigurerInterface
     */
    public function machineId(string $machineId): MachineConfigurerInterface;

    /**
     * Авто запуск машины
     * @param bool $autoStartup Авто запуск машины
     *
     * Возможные значения:
     * - true - машина запуститься автоматически
     * - false - запустить машину нужно будет методом {@see \fsm\interfaces\StateMachineInterface::start}
     * @return MachineConfigurerInterface
     */
    public function autoStartup(bool $autoStartup): MachineConfigurerInterface;

    /**
     * Устанавливает listener для отладки и логирования
     * @param StateMachineListenerInterface $listener Реализация интерфейса StateMachineListenerInterface
     * @return MachineConfigurerInterface
     */
    public function listener(StateMachineListenerInterface $listener): MachineConfigurerInterface;

    /**
     * Устанавливает monitor для отладки и логирования
     * @param StateMachineMonitorInterface $monitor Реализация интерфейса StateMachineMonitorInterface
     * @return MachineConfigurerInterface
     */
    public function monitor(StateMachineMonitorInterface $monitor): MachineConfigurerInterface;

    /**
     * Устанавливает persister для сохранений состояний конечного автомата
     * @param StateMachinePersisterInterface $persister
     * @return MachineConfigurerInterface
     */
    public function persister(StateMachinePersisterInterface $persister): MachineConfigurerInterface;
}
