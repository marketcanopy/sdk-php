<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CarrierAppointmentCarrierDefaults implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ObjectId|null $defaultAttorneyInFactUserId Default attorney-in-fact User ID
    */
    private ?ObjectId $defaultAttorneyInFactUserId = null;
    
    /**
     * @var ObjectId|null $defaultCountersigningAgentUserId Default countersigning agent User ID
    */
    private ?ObjectId $defaultCountersigningAgentUserId = null;
    
    /**
     * @var ObjectId|null $defaultProducerUserId Default producer User ID
    */
    private ?ObjectId $defaultProducerUserId = null;
    
    /**
     * Instantiates a new CarrierAppointmentCarrierDefaults and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CarrierAppointmentCarrierDefaults
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CarrierAppointmentCarrierDefaults {
        return new CarrierAppointmentCarrierDefaults();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the defaultAttorneyInFactUserId property value. Default attorney-in-fact User ID
     * @return ObjectId|null
    */
    public function getDefaultAttorneyInFactUserId(): ?ObjectId {
        return $this->defaultAttorneyInFactUserId;
    }

    /**
     * Gets the defaultCountersigningAgentUserId property value. Default countersigning agent User ID
     * @return ObjectId|null
    */
    public function getDefaultCountersigningAgentUserId(): ?ObjectId {
        return $this->defaultCountersigningAgentUserId;
    }

    /**
     * Gets the defaultProducerUserId property value. Default producer User ID
     * @return ObjectId|null
    */
    public function getDefaultProducerUserId(): ?ObjectId {
        return $this->defaultProducerUserId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'defaultAttorneyInFactUserId' => fn(ParseNode $n) => $o->setDefaultAttorneyInFactUserId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'defaultCountersigningAgentUserId' => fn(ParseNode $n) => $o->setDefaultCountersigningAgentUserId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'defaultProducerUserId' => fn(ParseNode $n) => $o->setDefaultProducerUserId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('defaultAttorneyInFactUserId', $this->getDefaultAttorneyInFactUserId());
        $writer->writeObjectValue('defaultCountersigningAgentUserId', $this->getDefaultCountersigningAgentUserId());
        $writer->writeObjectValue('defaultProducerUserId', $this->getDefaultProducerUserId());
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
     * Sets the defaultAttorneyInFactUserId property value. Default attorney-in-fact User ID
     * @param ObjectId|null $value Value to set for the defaultAttorneyInFactUserId property.
    */
    public function setDefaultAttorneyInFactUserId(?ObjectId $value): void {
        $this->defaultAttorneyInFactUserId = $value;
    }

    /**
     * Sets the defaultCountersigningAgentUserId property value. Default countersigning agent User ID
     * @param ObjectId|null $value Value to set for the defaultCountersigningAgentUserId property.
    */
    public function setDefaultCountersigningAgentUserId(?ObjectId $value): void {
        $this->defaultCountersigningAgentUserId = $value;
    }

    /**
     * Sets the defaultProducerUserId property value. Default producer User ID
     * @param ObjectId|null $value Value to set for the defaultProducerUserId property.
    */
    public function setDefaultProducerUserId(?ObjectId $value): void {
        $this->defaultProducerUserId = $value;
    }

}
