<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateApplicationFromContact implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $productId Product ID for the application
    */
    private ?string $productId = null;
    
    /**
     * @var string|null $siteId Selected Site ID. The admin intake flow resolves its only site or requires an explicit selection before choosing a contact.
    */
    private ?string $siteId = null;
    
    /**
     * @var CreateApplicationFromContact_state|null $state State for the application
    */
    private ?CreateApplicationFromContact_state $state = null;
    
    /**
     * Instantiates a new CreateApplicationFromContact and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateApplicationFromContact
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateApplicationFromContact {
        return new CreateApplicationFromContact();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'productId' => fn(ParseNode $n) => $o->setProductId($n->getStringValue()),
            'siteId' => fn(ParseNode $n) => $o->setSiteId($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(CreateApplicationFromContact_state::class)),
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
     * Gets the siteId property value. Selected Site ID. The admin intake flow resolves its only site or requires an explicit selection before choosing a contact.
     * @return string|null
    */
    public function getSiteId(): ?string {
        return $this->siteId;
    }

    /**
     * Gets the state property value. State for the application
     * @return CreateApplicationFromContact_state|null
    */
    public function getState(): ?CreateApplicationFromContact_state {
        return $this->state;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('productId', $this->getProductId());
        $writer->writeStringValue('siteId', $this->getSiteId());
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
     * Sets the productId property value. Product ID for the application
     * @param string|null $value Value to set for the productId property.
    */
    public function setProductId(?string $value): void {
        $this->productId = $value;
    }

    /**
     * Sets the siteId property value. Selected Site ID. The admin intake flow resolves its only site or requires an explicit selection before choosing a contact.
     * @param string|null $value Value to set for the siteId property.
    */
    public function setSiteId(?string $value): void {
        $this->siteId = $value;
    }

    /**
     * Sets the state property value. State for the application
     * @param CreateApplicationFromContact_state|null $value Value to set for the state property.
    */
    public function setState(?CreateApplicationFromContact_state $value): void {
        $this->state = $value;
    }

}
