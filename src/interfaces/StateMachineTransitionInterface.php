<?php

namespace fsm\interfaces;

use fsm\exceptions\StateMachineGuardException;

/**
 * @property-read string $name {@see self::getName()} Человеко понятное имя для мониторинга и отладки {@see self::getName()}
 * @property-read StateMachineGuardInterface|null $guard Проверка. Если результат проверки будет false, то перехода машины в другое состояние не произойдет {@see self::getGuard()}
 * @property-read StateMachineActionInterface|null $action Действие. Выполняется во время перехода (на ребре графа) машины из одного состояния в другое {@see self::getAction()}
 * @property-read StateMachineErrorActionInterface|null $errorAction Действие. Обработчик ошибок, если в момент перехода выкинется exception {@see self::getErrorAction()}
 *
 * @phpstan-require-extends \fsm\transitions\StateMachineTransitionAbstract
 */
interface StateMachineTransitionInterface
{
    /**
     * Человеко понятное имя для мониторинга и отладки
     * * безусловные переходы будут отображаться как S1->S2
     * * переходы по действию бутут отображаться как S1-E12->S2
     * * состояния выбора S2-S1->S3 или S2<-A12<-S1->A13->S3
     * @return string|null
     */
    public function getName(): ?string;

    /**
     * Действие. Выполняется во время перехода (на ребре графа) машины из одного состояния в другое
     * @return StateMachineActionInterface|null
     */
    public function getAction(): ?StateMachineActionInterface;

    /**
     * Действие. Обработчик ошибок, если в момент перехода выкинется exception
     * @return StateMachineErrorActionInterface|null
     */
    public function getErrorAction(): ?StateMachineErrorActionInterface;

    /**
     * Проверка. Если результат проверки будет false, то перехода машины в другое состояние не произойдет
     * @return StateMachineGuardInterface|null
     */
    public function getGuard(): ?StateMachineGuardInterface;

    /**
     * Выполнение перехода.
     * Здесь выполняется переход из одной вершины графа в другую. Также выполнение действия (на ребре) если есть
     * @param StateMachineContextInterface $context
     * @return StateMachineContextInterface
     * @throws StateMachineGuardException
     */
    public function run(StateMachineContextInterface $context): StateMachineContextInterface;
}
