<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskReminderDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TaskReminderDto_channel|null $channel Reminder channel. Only in_app is delivered; email and sms are rejected until a delivery path for them is decided (ADR-0306 §5).
    */
    private ?TaskReminderDto_channel $channel = null;
    
    /**
     * @var float|null $offsetMinutes Minutes before dueAt to send reminder
    */
    private ?float $offsetMinutes = null;
    
    /**
     * Instantiates a new TaskReminderDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setChannel(new TaskReminderDto_channel('in_app'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskReminderDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskReminderDto {
        return new TaskReminderDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the channel property value. Reminder channel. Only in_app is delivered; email and sms are rejected until a delivery path for them is decided (ADR-0306 §5).
     * @return TaskReminderDto_channel|null
    */
    public function getChannel(): ?TaskReminderDto_channel {
        return $this->channel;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getEnumValue(TaskReminderDto_channel::class)),
            'offsetMinutes' => fn(ParseNode $n) => $o->setOffsetMinutes($n->getFloatValue()),
        ];
    }

    /**
     * Gets the offsetMinutes property value. Minutes before dueAt to send reminder
     * @return float|null
    */
    public function getOffsetMinutes(): ?float {
        return $this->offsetMinutes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('channel', $this->getChannel());
        $writer->writeFloatValue('offsetMinutes', $this->getOffsetMinutes());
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
     * Sets the channel property value. Reminder channel. Only in_app is delivered; email and sms are rejected until a delivery path for them is decided (ADR-0306 §5).
     * @param TaskReminderDto_channel|null $value Value to set for the channel property.
    */
    public function setChannel(?TaskReminderDto_channel $value): void {
        $this->channel = $value;
    }

    /**
     * Sets the offsetMinutes property value. Minutes before dueAt to send reminder
     * @param float|null $value Value to set for the offsetMinutes property.
    */
    public function setOffsetMinutes(?float $value): void {
        $this->offsetMinutes = $value;
    }

}
