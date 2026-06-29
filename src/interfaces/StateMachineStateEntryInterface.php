<?php

namespace fsm\interfaces;

/**
 * Состояние входа. При входе машины в это состояние должно выполниться действие из любого доступного ребра, ведущего к этой вершине графа
 *
 * @property-read string $name Человеко понятное имя для мониторинга и отладки {@see self::getName()}
 * @property-read StateMachineActionInterface $action Действие. Выполняется во время перехода (на ребре графа) машины из одного состояния в другое {@see self::getAction()}
 * @property-read StateMachineErrorActionInterface $errorAction Действие. Обработчик ошибок, если в момент перехода выкинется exception {@see self::getErrorAction()}
 *
 * @phpstan-require-extends \yii\base\Component
 */
interface StateMachineStateEntryInterface
{

    /**
     * Человеко понятное имя для мониторинга и отладки
     * @return string
     */
    public function getName(): string;

    /**
     * Действие. Выполняется во время перехода (на ребре графа) машины из одного состояния в другое
     * @return StateMachineActionInterface
     */
    public function getAction(): StateMachineActionInterface;

    /**
     * Действие. Обработчик ошибок, если в момент перехода выкинется exception
     * @return StateMachineErrorActionInterface|null
     */
    public function getErrorAction(): ?StateMachineErrorActionInterface;

    /**
     * Выполнение действия. Данное действие будет выполняться всегда (любого доступного ребра, ведущего к этой вершине графа) кода машина переходит в текущее состояние.
     * Выполнение проверки guard при этом не происходит т.к. переход уже был выполнен
     * @param StateMachineContextInterface $context
     * @return StateMachineContextInterface
     */
    public function runAction(StateMachineContextInterface $context): StateMachineContextInterface;
}
