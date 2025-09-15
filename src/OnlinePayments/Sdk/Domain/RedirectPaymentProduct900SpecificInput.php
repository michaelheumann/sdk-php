<?php
/*
 * This file was automatically generated.
 */
namespace OnlinePayments\Sdk\Domain;

use UnexpectedValueException;

/**
 * @package OnlinePayments\Sdk\Domain
 */
class RedirectPaymentProduct900SpecificInput extends DataObject
{
    /**
     * @var string
     */
    public $captureTrigger = null;

    /**
     * @return string
     */
    public function getCaptureTrigger()
    {
        return $this->captureTrigger;
    }

    /**
     * @param string
     */
    public function setCaptureTrigger($value)
    {
        $this->captureTrigger = $value;
    }

    /**
     * @return object
     */
    public function toObject(): object
    {
        $object = parent::toObject();
        if (!is_null($this->captureTrigger)) {
            $object->captureTrigger = $this->captureTrigger;
        }
        return $object;
    }

    /**
     * @param object $object
     * @return $this
     * @throws UnexpectedValueException
     */
    public function fromObject(object $object): DataObject
    {
        parent::fromObject($object);
        if (property_exists($object, 'captureTrigger')) {
            $this->captureTrigger = $object->captureTrigger;
        }
        return $this;
    }
}
