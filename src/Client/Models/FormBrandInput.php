<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FormBrandInput implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var FormBrandColorsInput|null $colors The colors property
    */
    private ?FormBrandColorsInput $colors = null;
    
    /**
     * @var FormBrandLogoInput|null $logo The logo property
    */
    private ?FormBrandLogoInput $logo = null;
    
    /**
     * Instantiates a new FormBrandInput and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FormBrandInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FormBrandInput {
        return new FormBrandInput();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the colors property value. The colors property
     * @return FormBrandColorsInput|null
    */
    public function getColors(): ?FormBrandColorsInput {
        return $this->colors;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'colors' => fn(ParseNode $n) => $o->setColors($n->getObjectValue([FormBrandColorsInput::class, 'createFromDiscriminatorValue'])),
            'logo' => fn(ParseNode $n) => $o->setLogo($n->getObjectValue([FormBrandLogoInput::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the logo property value. The logo property
     * @return FormBrandLogoInput|null
    */
    public function getLogo(): ?FormBrandLogoInput {
        return $this->logo;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('colors', $this->getColors());
        $writer->writeObjectValue('logo', $this->getLogo());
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
     * Sets the colors property value. The colors property
     * @param FormBrandColorsInput|null $value Value to set for the colors property.
    */
    public function setColors(?FormBrandColorsInput $value): void {
        $this->colors = $value;
    }

    /**
     * Sets the logo property value. The logo property
     * @param FormBrandLogoInput|null $value Value to set for the logo property.
    */
    public function setLogo(?FormBrandLogoInput $value): void {
        $this->logo = $value;
    }

}
