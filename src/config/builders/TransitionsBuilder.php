<?php

namespace fsm\config\builders;

use fsm\config\configurers\TransitionChoiceConfigurer;
use fsm\config\configurers\TransitionExternalConfigurer;
use fsm\config\exceptions\StateMachineConfigurationException;
use fsm\exceptions\StateMachineRuntimeException;
use fsm\interfaces\conf\builders\TransitionConfigurerBuildInterface;
use fsm\interfaces\conf\builders\TransitionsBuilderInterface;
use fsm\interfaces\conf\configurers\TransitionChoiceConfigurerInterface;
use fsm\interfaces\conf\configurers\TransitionConfigurerInterface;
use fsm\interfaces\conf\configurers\TransitionExternalConfigurerInterface;
use fsm\interfaces\StateMachineTransitionInterface;

class TransitionsBuilder implements TransitionsBuilderInterface
{
    /** @var array|TransitionConfigurerInterface[]|TransitionConfigurerBuildInterface[] */
    private array $configurers = [];


    /** {@inheritdoc} */
    public function withExternal(): TransitionExternalConfigurerInterface
    {
        $configurer = new TransitionExternalConfigurer($this);
        $this->configurers[] = $configurer;
        return $configurer;
    }

    /** {@inheritdoc} */
    public function withChoice(): TransitionChoiceConfigurerInterface
    {
        $configurer = new TransitionChoiceConfigurer($this);
        $this->configurers[] = $configurer;
        return $configurer;
    }

    /**
     * @return array|StateMachineTransitionInterface[]
     * @throws StateMachineConfigurationException
     * @throws StateMachineRuntimeException
     */
    public function build(): array
    {
        $transitions = [];

        foreach ($this->configurers as $configurer) {

            if ($configurer instanceof TransitionConfigurerBuildInterface) {
                $transitions[] = $configurer->build();
            }

        }

        return $transitions;
    }

}
