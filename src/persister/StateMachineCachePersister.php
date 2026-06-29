<?php

namespace fsm\persister;

use fsm\exceptions\StateMachineInvalidConfigException;
use fsm\interfaces\StateMachineContextInterface;
use fsm\interfaces\StateMachineInterface;
use fsm\interfaces\StateMachinePersisterInterface;
use Yii;
use yii\base\BaseObject;
use yii\base\InvalidConfigException;
use yii\caching\CacheInterface;
use yii\caching\TagDependency;

/**
 * Class StateMachineCachePersister
 * Сохранение состояния машины с использованием компонента кэша
 *
 * @property CacheInterface $cache {@see self::getCache()} {@see self::setCache()}
 */
class StateMachineCachePersister extends BaseObject implements StateMachinePersisterInterface
{
    public int $cacheDuration = 60 * 30;

    private ?CacheInterface $_cache = null;


    /** @inheritDoc */
    public function persist(StateMachineInterface $stateMachine): void
    {
        Yii::$app->cache->set([__CLASS__, $stateMachine->id], $stateMachine->context, $this->cacheDuration, new TagDependency(['tags' => [static::class]]));
    }

    /** @inheritDoc */
    public function restore(StateMachineInterface $stateMachine): StateMachineInterface
    {
        if (Yii::$app->cache->exists([__CLASS__, $stateMachine->id])) {
            $context = Yii::$app->cache->get([__CLASS__, $stateMachine->id]);
            if ($context instanceof StateMachineContextInterface) {
                $stateMachine->context = $context;
            }
        }

        return $stateMachine;
    }

    /** @throws StateMachineInvalidConfigException */
    public function getCache(): CacheInterface
    {
        if ($this->_cache === null) {
            if (Yii::$app->has('cache')) {
                $this->_cache = Yii::$app->cache;
            } else {
                throw new StateMachineInvalidConfigException('Элемент кэша не найден');
            }
        }

        return $this->_cache;
    }

    /** @throws StateMachineInvalidConfigException|InvalidConfigException */
    public function setCache(CacheInterface|string $cache): void
    {
        if ($cache instanceof CacheInterface) {
            $this->_cache = $cache;
        } elseif (is_string($cache) && Yii::$app->has($cache)) {
            $this->_cache = Yii::$app->get($cache);
        } else {
            throw new StateMachineInvalidConfigException('Элемент кэша не найден');
        }
    }


}
