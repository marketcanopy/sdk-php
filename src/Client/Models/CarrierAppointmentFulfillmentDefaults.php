<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CarrierAppointmentFulfillmentDefaults implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $bindCredentialId Credential ID to use for API binding (required when bindMode=api)
    */
    private ?string $bindCredentialId = null;
    
    /**
     * @var CarrierAppointmentFulfillmentMode|null $bindMode The bindMode property
    */
    private ?CarrierAppointmentFulfillmentMode $bindMode = null;
    
    /**
     * @var float|null $priority The priority property
    */
    private ?float $priority = null;
    
    /**
     * @var string|null $quoteCredentialId Credential ID to use for API quoting (required when quoteMode=api)
    */
    private ?string $quoteCredentialId = null;
    
    /**
     * @var CarrierAppointmentFulfillmentMode|null $quoteMode The quoteMode property
    */
    private ?CarrierAppointmentFulfillmentMode $quoteMode = null;
    
    /**
     * Instantiates a new CarrierAppointmentFulfillmentDefaults and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setPriority(100);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CarrierAppointmentFulfillmentDefaults
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CarrierAppointmentFulfillmentDefaults {
        return new CarrierAppointmentFulfillmentDefaults();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the bindCredentialId property value. Credential ID to use for API binding (required when bindMode=api)
     * @return string|null
    */
    public function getBindCredentialId(): ?string {
        return $this->bindCredentialId;
    }

    /**
     * Gets the bindMode property value. The bindMode property
     * @return CarrierAppointmentFulfillmentMode|null
    */
    public function getBindMode(): ?CarrierAppointmentFulfillmentMode {
        return $this->bindMode;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'bindCredentialId' => fn(ParseNode $n) => $o->setBindCredentialId($n->getStringValue()),
            'bindMode' => fn(ParseNode $n) => $o->setBindMode($n->getEnumValue(CarrierAppointmentFulfillmentMode::class)),
            'priority' => fn(ParseNode $n) => $o->setPriority($n->getFloatValue()),
            'quoteCredentialId' => fn(ParseNode $n) => $o->setQuoteCredentialId($n->getStringValue()),
            'quoteMode' => fn(ParseNode $n) => $o->setQuoteMode($n->getEnumValue(CarrierAppointmentFulfillmentMode::class)),
        ];
    }

    /**
     * Gets the priority property value. The priority property
     * @return float|null
    */
    public function getPriority(): ?float {
        return $this->priority;
    }

    /**
     * Gets the quoteCredentialId property value. Credential ID to use for API quoting (required when quoteMode=api)
     * @return string|null
    */
    public function getQuoteCredentialId(): ?string {
        return $this->quoteCredentialId;
    }

    /**
     * Gets the quoteMode property value. The quoteMode property
     * @return CarrierAppointmentFulfillmentMode|null
    */
    public function getQuoteMode(): ?CarrierAppointmentFulfillmentMode {
        return $this->quoteMode;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('bindCredentialId', $this->getBindCredentialId());
        $writer->writeEnumValue('bindMode', $this->getBindMode());
        $writer->writeFloatValue('priority', $this->getPriority());
        $writer->writeStringValue('quoteCredentialId', $this->getQuoteCredentialId());
        $writer->writeEnumValue('quoteMode', $this->getQuoteMode());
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
     * Sets the bindCredentialId property value. Credential ID to use for API binding (required when bindMode=api)
     * @param string|null $value Value to set for the bindCredentialId property.
    */
    public function setBindCredentialId(?string $value): void {
        $this->bindCredentialId = $value;
    }

    /**
     * Sets the bindMode property value. The bindMode property
     * @param CarrierAppointmentFulfillmentMode|null $value Value to set for the bindMode property.
    */
    public function setBindMode(?CarrierAppointmentFulfillmentMode $value): void {
        $this->bindMode = $value;
    }

    /**
     * Sets the priority property value. The priority property
     * @param float|null $value Value to set for the priority property.
    */
    public function setPriority(?float $value): void {
        $this->priority = $value;
    }

    /**
     * Sets the quoteCredentialId property value. Credential ID to use for API quoting (required when quoteMode=api)
     * @param string|null $value Value to set for the quoteCredentialId property.
    */
    public function setQuoteCredentialId(?string $value): void {
        $this->quoteCredentialId = $value;
    }

    /**
     * Sets the quoteMode property value. The quoteMode property
     * @param CarrierAppointmentFulfillmentMode|null $value Value to set for the quoteMode property.
    */
    public function setQuoteMode(?CarrierAppointmentFulfillmentMode $value): void {
        $this->quoteMode = $value;
    }

}
