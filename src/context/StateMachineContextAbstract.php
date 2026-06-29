<?php

namespace fsm\context;

use fsm\interfaces\StateMachineContextInterface;
use ReflectionClass;
use ReflectionProperty;
use Yii;
use yii\base\Component;

abstract class StateMachineContextAbstract extends Component implements StateMachineContextInterface
{
    private static array $_attributes = [];


    public function attributes(): array
    {
        $className = get_called_class();
        if (!array_key_exists($className, static::$_attributes)) {
            $class = new ReflectionClass($this);
            $names = [];

            foreach ($class->getProperties(ReflectionProperty::IS_PUBLIC) as $property) {
                if (!$property->isStatic()) {
                    $name = $property->getName();
                    $names[] = $name;
                }
            }

            static::$_attributes[$className] = $names;
        }

        return static::$_attributes[$className];
    }

    public function loadAttributes(?array $attributes = null): bool
    {
        if (empty($attributes)) {
            return false;
        }

        $modelAttributes = $this->attributes();
        $attributes = array_filter($attributes, function ($v, $k) use ($modelAttributes) {
            return in_array($k, $modelAttributes);
        }, ARRAY_FILTER_USE_BOTH);


        Yii::configure($this, $attributes);

        return true;
    }

    public function toArray(): array
    {
        $output = [];
        $attributes = $this->attributes();

        foreach ($attributes as $attribute) {
            if ($this->hasAttribute($attribute)) {
                $output[$attribute] = $this->{$attribute};
            }
        }

        return $output;
    }

    public function hasAttribute(string $name): bool
    {
        if ((method_exists($this, 'get' . $name) || property_exists($this, $name)) ||
            method_exists($this, 'set' . $name) || property_exists($this, $name)) {
            return true;
        } elseif (isset($this->_attributes[$name])) {
            return true;
        }

        return false;
    }

}
