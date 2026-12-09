<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TicketSlaMetricResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $breachedAt Set once this clock missed its target (the due time)
    */
    private ?DateTime $breachedAt = null;
    
    /**
     * @var DateTime|null $completedAt The completedAt property
    */
    private ?DateTime $completedAt = null;
    
    /**
     * @var DateTime|null $dueAt Due time of the running clock; absent while paused or done
    */
    private ?DateTime $dueAt = null;
    
    /**
     * @var float|null $spentMs Measured time already used, in ms
    */
    private ?float $spentMs = null;
    
    /**
     * @var float|null $targetMins Target in minutes of the policy clock
    */
    private ?float $targetMins = null;
    
    /**
     * Instantiates a new TicketSlaMetricResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TicketSlaMetricResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TicketSlaMetricResponse {
        return new TicketSlaMetricResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the breachedAt property value. Set once this clock missed its target (the due time)
     * @return DateTime|null
    */
    public function getBreachedAt(): ?DateTime {
        return $this->breachedAt;
    }

    /**
     * Gets the completedAt property value. The completedAt property
     * @return DateTime|null
    */
    public function getCompletedAt(): ?DateTime {
        return $this->completedAt;
    }

    /**
     * Gets the dueAt property value. Due time of the running clock; absent while paused or done
     * @return DateTime|null
    */
    public function getDueAt(): ?DateTime {
        return $this->dueAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'breachedAt' => fn(ParseNode $n) => $o->setBreachedAt($n->getDateTimeValue()),
            'completedAt' => fn(ParseNode $n) => $o->setCompletedAt($n->getDateTimeValue()),
            'dueAt' => fn(ParseNode $n) => $o->setDueAt($n->getDateTimeValue()),
            'spentMs' => fn(ParseNode $n) => $o->setSpentMs($n->getFloatValue()),
            'targetMins' => fn(ParseNode $n) => $o->setTargetMins($n->getFloatValue()),
        ];
    }

    /**
     * Gets the spentMs property value. Measured time already used, in ms
     * @return float|null
    */
    public function getSpentMs(): ?float {
        return $this->spentMs;
    }

    /**
     * Gets the targetMins property value. Target in minutes of the policy clock
     * @return float|null
    */
    public function getTargetMins(): ?float {
        return $this->targetMins;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('breachedAt', $this->getBreachedAt());
        $writer->writeDateTimeValue('completedAt', $this->getCompletedAt());
        $writer->writeDateTimeValue('dueAt', $this->getDueAt());
        $writer->writeFloatValue('spentMs', $this->getSpentMs());
        $writer->writeFloatValue('targetMins', $this->getTargetMins());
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
     * Sets the breachedAt property value. Set once this clock missed its target (the due time)
     * @param DateTime|null $value Value to set for the breachedAt property.
    */
    public function setBreachedAt(?DateTime $value): void {
        $this->breachedAt = $value;
    }

    /**
     * Sets the completedAt property value. The completedAt property
     * @param DateTime|null $value Value to set for the completedAt property.
    */
    public function setCompletedAt(?DateTime $value): void {
        $this->completedAt = $value;
    }

    /**
     * Sets the dueAt property value. Due time of the running clock; absent while paused or done
     * @param DateTime|null $value Value to set for the dueAt property.
    */
    public function setDueAt(?DateTime $value): void {
        $this->dueAt = $value;
    }

    /**
     * Sets the spentMs property value. Measured time already used, in ms
     * @param float|null $value Value to set for the spentMs property.
    */
    public function setSpentMs(?float $value): void {
        $this->spentMs = $value;
    }

    /**
     * Sets the targetMins property value. Target in minutes of the policy clock
     * @param float|null $value Value to set for the targetMins property.
    */
    public function setTargetMins(?float $value): void {
        $this->targetMins = $value;
    }

}
