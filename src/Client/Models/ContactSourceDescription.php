<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ContactSourceDescription implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $displayName The displayName property
    */
    private ?string $displayName = null;
    
    /**
     * @var array<ContactSourceField>|null $fields The fields property
    */
    private ?array $fields = null;
    
    /**
     * @var bool|null $supportsUpdatedSince Whether the source can be kept in sync daily
    */
    private ?bool $supportsUpdatedSince = null;
    
    /**
     * Instantiates a new ContactSourceDescription and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactSourceDescription
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactSourceDescription {
        return new ContactSourceDescription();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the displayName property value. The displayName property
     * @return string|null
    */
    public function getDisplayName(): ?string {
        return $this->displayName;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'displayName' => fn(ParseNode $n) => $o->setDisplayName($n->getStringValue()),
            'fields' => fn(ParseNode $n) => $o->setFields($n->getCollectionOfObjectValues([ContactSourceField::class, 'createFromDiscriminatorValue'])),
            'supportsUpdatedSince' => fn(ParseNode $n) => $o->setSupportsUpdatedSince($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the fields property value. The fields property
     * @return array<ContactSourceField>|null
    */
    public function getFields(): ?array {
        return $this->fields;
    }

    /**
     * Gets the supportsUpdatedSince property value. Whether the source can be kept in sync daily
     * @return bool|null
    */
    public function getSupportsUpdatedSince(): ?bool {
        return $this->supportsUpdatedSince;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('displayName', $this->getDisplayName());
        $writer->writeCollectionOfObjectValues('fields', $this->getFields());
        $writer->writeBooleanValue('supportsUpdatedSince', $this->getSupportsUpdatedSince());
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
     * Sets the displayName property value. The displayName property
     * @param string|null $value Value to set for the displayName property.
    */
    public function setDisplayName(?string $value): void {
        $this->displayName = $value;
    }

    /**
     * Sets the fields property value. The fields property
     * @param array<ContactSourceField>|null $value Value to set for the fields property.
    */
    public function setFields(?array $value): void {
        $this->fields = $value;
    }

    /**
     * Sets the supportsUpdatedSince property value. Whether the source can be kept in sync daily
     * @param bool|null $value Value to set for the supportsUpdatedSince property.
    */
    public function setSupportsUpdatedSince(?bool $value): void {
        $this->supportsUpdatedSince = $value;
    }

}
