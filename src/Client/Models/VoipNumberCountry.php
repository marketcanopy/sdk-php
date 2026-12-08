<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipNumberCountry implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $iso The iso property
    */
    private ?string $iso = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $prefix Calling code, no leading +
    */
    private ?string $prefix = null;
    
    /**
     * Instantiates a new VoipNumberCountry and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipNumberCountry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipNumberCountry {
        return new VoipNumberCountry();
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
            'iso' => fn(ParseNode $n) => $o->setIso($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'prefix' => fn(ParseNode $n) => $o->setPrefix($n->getStringValue()),
        ];
    }

    /**
     * Gets the iso property value. The iso property
     * @return string|null
    */
    public function getIso(): ?string {
        return $this->iso;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the prefix property value. Calling code, no leading +
     * @return string|null
    */
    public function getPrefix(): ?string {
        return $this->prefix;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('iso', $this->getIso());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('prefix', $this->getPrefix());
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
     * Sets the iso property value. The iso property
     * @param string|null $value Value to set for the iso property.
    */
    public function setIso(?string $value): void {
        $this->iso = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the prefix property value. Calling code, no leading +
     * @param string|null $value Value to set for the prefix property.
    */
    public function setPrefix(?string $value): void {
        $this->prefix = $value;
    }

}
