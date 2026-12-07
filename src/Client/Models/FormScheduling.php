<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FormScheduling implements AdditionalDataHolder, Parsable 
{
    /**
     * @var string|null $activeFrom The activeFrom property
    */
    private ?string $activeFrom = null;
    
    /**
     * @var string|null $activeTo The activeTo property
    */
    private ?string $activeTo = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * Instantiates a new FormScheduling and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FormScheduling
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FormScheduling {
        return new FormScheduling();
    }

    /**
     * Gets the activeFrom property value. The activeFrom property
     * @return string|null
    */
    public function getActiveFrom(): ?string {
        return $this->activeFrom;
    }

    /**
     * Gets the activeTo property value. The activeTo property
     * @return string|null
    */
    public function getActiveTo(): ?string {
        return $this->activeTo;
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
            'activeFrom' => fn(ParseNode $n) => $o->setActiveFrom($n->getStringValue()),
            'activeTo' => fn(ParseNode $n) => $o->setActiveTo($n->getStringValue()),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('activeFrom', $this->getActiveFrom());
        $writer->writeStringValue('activeTo', $this->getActiveTo());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the activeFrom property value. The activeFrom property
     * @param string|null $value Value to set for the activeFrom property.
    */
    public function setActiveFrom(?string $value): void {
        $this->activeFrom = $value;
    }

    /**
     * Sets the activeTo property value. The activeTo property
     * @param string|null $value Value to set for the activeTo property.
    */
    public function setActiveTo(?string $value): void {
        $this->activeTo = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

}
