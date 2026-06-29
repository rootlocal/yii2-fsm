<?php

namespace fsm\interfaces;

/**
 * Interface StateMachineTransitionChoiceInterface
 * Состояние выбора (ромбик со стрелочками да/нет) (Псевдо состояние)
 *
 * @property-read string $source Вершина графа, из которой выполняется переход
 * @property-read  StateMachineTransitionChoiceFirstAndLastInterface $first Первый переход, к вершине указанной в first {@see self::getFirst()}
 * @property-read  StateMachineTransitionChoiceFirstAndLastInterface $last Второй переход, к вершине указанной в last {@see self::getLast()}
 * @property-read string|null $lastActionName Краткое название для действия на ребре графа указанного в last {@see self::getLastActionName()}
 * @property-read string|null $firstActionName Краткое название для действия на ребре графа указанного в first {@see self::getFirstActionName()}
 *
 * @phpstan-require-extends \fsm\transitions\StateMachineTransitionChoice
 */
interface StateMachineTransitionChoiceInterface extends StateMachineTransitionInterface
{
    /**
     * Вершина графа, из которой выполняется переход
     * @return string
     */
    public function getSource(): string;

    /**
     * Первый переход, к вершине указанной в first. Произойдет тогда:
     * * проверка в first {@see StateMachineTransitionChoiceFirstAndLastInterface::$guard} Вернет true
     * * или когда проверка в last {@see StateMachineTransitionChoiceFirstAndLastInterface::$guard} Вернет false
     * Но guard должен либо в first, либо в last
     * @return StateMachineTransitionChoiceFirstAndLastInterface
     */
    public function getFirst(): StateMachineTransitionChoiceFirstAndLastInterface;

    /**
     * Второй переход, к вершине указанной в last. Произойдет тогда:
     * * проверка в first {@see StateMachineTransitionChoiceFirstAndLastInterface::$guard} Вернет false
     * * или когда проверка в last {@see StateMachineTransitionChoiceFirstAndLastInterface::$guard} Вернет true
     * Но guard должен либо в first, либо в last
     * @return StateMachineTransitionChoiceFirstAndLastInterface
     */
    public function getLast(): StateMachineTransitionChoiceFirstAndLastInterface;

    /**
     * Краткое название для действия на ребре графа указанного в last (Генерируется автоматически)
     * @return string|null
     */
    public function getLastActionName(): ?string;

    /**
     * Краткое название для действия на ребре графа указанного в first (Генерируется автоматически)
     * @return string|null
     */
    public function getFirstActionName(): ?string;
}
