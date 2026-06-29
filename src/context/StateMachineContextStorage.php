<?php

namespace fsm\context;

use fsm\interfaces\StateMachineContextStorageInterface;
use yii\base\Component;

class StateMachineContextStorage extends Component implements StateMachineContextStorageInterface
{
    private array $_data = [];


    /**
     * {@inheritdoc}
     */
    public function get(string $key)
    {
        if ($this->has($key)) {
            return $this->_data[$key];
        }

        return null;
    }

    /**
     * {@inheritdoc}
     */
    public function has(string $key): bool
    {
        return array_key_exists($key, $this->_data);
    }

    /**
     * {@inheritdoc}
     */
    public function set(string $key, $data): void
    {
        $this->_data[$key] = $data;
    }

    /**
     * {@inheritdoc}
     */
    public function flush(): void
    {
        $this->_data = [];
    }

    public function __serialize(): array
    {
        return [
            'data' => $this->_data,
        ];
    }

    public function __unserialize(array $data): void
    {
        $this->_data = $data['data'];
    }
}
