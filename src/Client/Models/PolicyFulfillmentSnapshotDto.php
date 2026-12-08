<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PolicyFulfillmentSnapshotDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amount The amount property
    */
    private ?float $amount = null;
    
    /**
     * @var string|null $carrier The carrier property
    */
    private ?string $carrier = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $optionId FulfillmentProfile option id selected at bind
    */
    private ?string $optionId = null;
    
    /**
     * @var string|null $serviceName The serviceName property
    */
    private ?string $serviceName = null;
    
    /**
     * @var DateTime|null $snapshotAt The snapshotAt property
    */
    private ?DateTime $snapshotAt = null;
    
    /**
     * Instantiates a new PolicyFulfillmentSnapshotDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PolicyFulfillmentSnapshotDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PolicyFulfillmentSnapshotDto {
        return new PolicyFulfillmentSnapshotDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount property value. The amount property
     * @return float|null
    */
    public function getAmount(): ?float {
        return $this->amount;
    }

    /**
     * Gets the carrier property value. The carrier property
     * @return string|null
    */
    public function getCarrier(): ?string {
        return $this->carrier;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'carrier' => fn(ParseNode $n) => $o->setCarrier($n->getStringValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'optionId' => fn(ParseNode $n) => $o->setOptionId($n->getStringValue()),
            'serviceName' => fn(ParseNode $n) => $o->setServiceName($n->getStringValue()),
            'snapshotAt' => fn(ParseNode $n) => $o->setSnapshotAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the optionId property value. FulfillmentProfile option id selected at bind
     * @return string|null
    */
    public function getOptionId(): ?string {
        return $this->optionId;
    }

    /**
     * Gets the serviceName property value. The serviceName property
     * @return string|null
    */
    public function getServiceName(): ?string {
        return $this->serviceName;
    }

    /**
     * Gets the snapshotAt property value. The snapshotAt property
     * @return DateTime|null
    */
    public function getSnapshotAt(): ?DateTime {
        return $this->snapshotAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeStringValue('carrier', $this->getCarrier());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('optionId', $this->getOptionId());
        $writer->writeStringValue('serviceName', $this->getServiceName());
        $writer->writeDateTimeValue('snapshotAt', $this->getSnapshotAt());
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
     * Sets the amount property value. The amount property
     * @param float|null $value Value to set for the amount property.
    */
    public function setAmount(?float $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the carrier property value. The carrier property
     * @param string|null $value Value to set for the carrier property.
    */
    public function setCarrier(?string $value): void {
        $this->carrier = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the optionId property value. FulfillmentProfile option id selected at bind
     * @param string|null $value Value to set for the optionId property.
    */
    public function setOptionId(?string $value): void {
        $this->optionId = $value;
    }

    /**
     * Sets the serviceName property value. The serviceName property
     * @param string|null $value Value to set for the serviceName property.
    */
    public function setServiceName(?string $value): void {
        $this->serviceName = $value;
    }

    /**
     * Sets the snapshotAt property value. The snapshotAt property
     * @param DateTime|null $value Value to set for the snapshotAt property.
    */
    public function setSnapshotAt(?DateTime $value): void {
        $this->snapshotAt = $value;
    }

}
