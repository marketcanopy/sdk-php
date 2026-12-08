<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class SchedulingAvailabilityBlock implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<float>|null $days Weekdays this block applies to, `0=Sunday..6=Saturday`
    */
    private ?array $days = null;
    
    /**
     * @var string|null $endTime Block end as `HH:mm` in the schedule's timezone
    */
    private ?string $endTime = null;
    
    /**
     * @var string|null $startTime Block start as `HH:mm` in the schedule's timezone
    */
    private ?string $startTime = null;
    
    /**
     * Instantiates a new SchedulingAvailabilityBlock and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SchedulingAvailabilityBlock
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SchedulingAvailabilityBlock {
        return new SchedulingAvailabilityBlock();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the days property value. Weekdays this block applies to, `0=Sunday..6=Saturday`
     * @return array<float>|null
    */
    public function getDays(): ?array {
        return $this->days;
    }

    /**
     * Gets the endTime property value. Block end as `HH:mm` in the schedule's timezone
     * @return string|null
    */
    public function getEndTime(): ?string {
        return $this->endTime;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'days' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setDays($val);
            },
            'endTime' => fn(ParseNode $n) => $o->setEndTime($n->getStringValue()),
            'startTime' => fn(ParseNode $n) => $o->setStartTime($n->getStringValue()),
        ];
    }

    /**
     * Gets the startTime property value. Block start as `HH:mm` in the schedule's timezone
     * @return string|null
    */
    public function getStartTime(): ?string {
        return $this->startTime;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('days', $this->getDays());
        $writer->writeStringValue('endTime', $this->getEndTime());
        $writer->writeStringValue('startTime', $this->getStartTime());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the days property value. Weekdays this block applies to, `0=Sunday..6=Saturday`
     * @param array<float>|null $value Value to set for the days property.
    */
    public function setDays(?array $value): void {
        $this->days = $value;
    }

    /**
     * Sets the endTime property value. Block end as `HH:mm` in the schedule's timezone
     * @param string|null $value Value to set for the endTime property.
    */
    public function setEndTime(?string $value): void {
        $this->endTime = $value;
    }

    /**
     * Sets the startTime property value. Block start as `HH:mm` in the schedule's timezone
     * @param string|null $value Value to set for the startTime property.
    */
    public function setStartTime(?string $value): void {
        $this->startTime = $value;
    }

}
