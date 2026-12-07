<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskReminder implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $channel Channel: in_app, email, sms
    */
    private ?string $channel = null;
    
    /**
     * @var float|null $offsetMinutes Minutes before dueAt to send reminder
    */
    private ?float $offsetMinutes = null;
    
    /**
     * @var bool|null $sent Whether reminder has been sent
    */
    private ?bool $sent = null;
    
    /**
     * @var DateTime|null $sentAt When reminder was sent
    */
    private ?DateTime $sentAt = null;
    
    /**
     * Instantiates a new TaskReminder and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setChannel('in_app');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskReminder
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskReminder {
        return new TaskReminder();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the channel property value. Channel: in_app, email, sms
     * @return string|null
    */
    public function getChannel(): ?string {
        return $this->channel;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getStringValue()),
            'offsetMinutes' => fn(ParseNode $n) => $o->setOffsetMinutes($n->getFloatValue()),
            'sent' => fn(ParseNode $n) => $o->setSent($n->getBooleanValue()),
            'sentAt' => fn(ParseNode $n) => $o->setSentAt($n->getDateTimeValue()),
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
     * Gets the sent property value. Whether reminder has been sent
     * @return bool|null
    */
    public function getSent(): ?bool {
        return $this->sent;
    }

    /**
     * Gets the sentAt property value. When reminder was sent
     * @return DateTime|null
    */
    public function getSentAt(): ?DateTime {
        return $this->sentAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('channel', $this->getChannel());
        $writer->writeFloatValue('offsetMinutes', $this->getOffsetMinutes());
        $writer->writeBooleanValue('sent', $this->getSent());
        $writer->writeDateTimeValue('sentAt', $this->getSentAt());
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
     * Sets the channel property value. Channel: in_app, email, sms
     * @param string|null $value Value to set for the channel property.
    */
    public function setChannel(?string $value): void {
        $this->channel = $value;
    }

    /**
     * Sets the offsetMinutes property value. Minutes before dueAt to send reminder
     * @param float|null $value Value to set for the offsetMinutes property.
    */
    public function setOffsetMinutes(?float $value): void {
        $this->offsetMinutes = $value;
    }

    /**
     * Sets the sent property value. Whether reminder has been sent
     * @param bool|null $value Value to set for the sent property.
    */
    public function setSent(?bool $value): void {
        $this->sent = $value;
    }

    /**
     * Sets the sentAt property value. When reminder was sent
     * @param DateTime|null $value Value to set for the sentAt property.
    */
    public function setSentAt(?DateTime $value): void {
        $this->sentAt = $value;
    }

}
