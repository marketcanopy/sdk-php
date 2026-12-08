<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateApplicationFromLead implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ApplicationAddressDto|null $address Structured address from Google Places
    */
    private ?ApplicationAddressDto $address = null;
    
    /**
     * @var string|null $assignedUserId The assignedUserId property
    */
    private ?string $assignedUserId = null;
    
    /**
     * @var string|null $productId Product ID for the application
    */
    private ?string $productId = null;
    
    /**
     * @var CreateApplicationFromLead_state|null $state State for the application
    */
    private ?CreateApplicationFromLead_state $state = null;
    
    /**
     * Instantiates a new CreateApplicationFromLead and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateApplicationFromLead
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateApplicationFromLead {
        return new CreateApplicationFromLead();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the address property value. Structured address from Google Places
     * @return ApplicationAddressDto|null
    */
    public function getAddress(): ?ApplicationAddressDto {
        return $this->address;
    }

    /**
     * Gets the assignedUserId property value. The assignedUserId property
     * @return string|null
    */
    public function getAssignedUserId(): ?string {
        return $this->assignedUserId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'address' => fn(ParseNode $n) => $o->setAddress($n->getObjectValue([ApplicationAddressDto::class, 'createFromDiscriminatorValue'])),
            'assignedUserId' => fn(ParseNode $n) => $o->setAssignedUserId($n->getStringValue()),
            'productId' => fn(ParseNode $n) => $o->setProductId($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(CreateApplicationFromLead_state::class)),
        ];
    }

    /**
     * Gets the productId property value. Product ID for the application
     * @return string|null
    */
    public function getProductId(): ?string {
        return $this->productId;
    }

    /**
     * Gets the state property value. State for the application
     * @return CreateApplicationFromLead_state|null
    */
    public function getState(): ?CreateApplicationFromLead_state {
        return $this->state;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('address', $this->getAddress());
        $writer->writeStringValue('assignedUserId', $this->getAssignedUserId());
        $writer->writeStringValue('productId', $this->getProductId());
        $writer->writeEnumValue('state', $this->getState());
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
     * Sets the address property value. Structured address from Google Places
     * @param ApplicationAddressDto|null $value Value to set for the address property.
    */
    public function setAddress(?ApplicationAddressDto $value): void {
        $this->address = $value;
    }

    /**
     * Sets the assignedUserId property value. The assignedUserId property
     * @param string|null $value Value to set for the assignedUserId property.
    */
    public function setAssignedUserId(?string $value): void {
        $this->assignedUserId = $value;
    }

    /**
     * Sets the productId property value. Product ID for the application
     * @param string|null $value Value to set for the productId property.
    */
    public function setProductId(?string $value): void {
        $this->productId = $value;
    }

    /**
     * Sets the state property value. State for the application
     * @param CreateApplicationFromLead_state|null $value Value to set for the state property.
    */
    public function setState(?CreateApplicationFromLead_state $value): void {
        $this->state = $value;
    }

}
