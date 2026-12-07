<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteBrandColorsResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var string|null $accent The accent property
    */
    private ?string $accent = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $background The background property
    */
    private ?string $background = null;
    
    /**
     * @var string|null $primary The primary property
    */
    private ?string $primary = null;
    
    /**
     * @var string|null $secondary The secondary property
    */
    private ?string $secondary = null;
    
    /**
     * @var string|null $text The text property
    */
    private ?string $text = null;
    
    /**
     * Instantiates a new SiteBrandColorsResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteBrandColorsResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteBrandColorsResponse {
        return new SiteBrandColorsResponse();
    }

    /**
     * Gets the accent property value. The accent property
     * @return string|null
    */
    public function getAccent(): ?string {
        return $this->accent;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the background property value. The background property
     * @return string|null
    */
    public function getBackground(): ?string {
        return $this->background;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accent' => fn(ParseNode $n) => $o->setAccent($n->getStringValue()),
            'background' => fn(ParseNode $n) => $o->setBackground($n->getStringValue()),
            'primary' => fn(ParseNode $n) => $o->setPrimary($n->getStringValue()),
            'secondary' => fn(ParseNode $n) => $o->setSecondary($n->getStringValue()),
            'text' => fn(ParseNode $n) => $o->setText($n->getStringValue()),
        ];
    }

    /**
     * Gets the primary property value. The primary property
     * @return string|null
    */
    public function getPrimary(): ?string {
        return $this->primary;
    }

    /**
     * Gets the secondary property value. The secondary property
     * @return string|null
    */
    public function getSecondary(): ?string {
        return $this->secondary;
    }

    /**
     * Gets the text property value. The text property
     * @return string|null
    */
    public function getText(): ?string {
        return $this->text;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('accent', $this->getAccent());
        $writer->writeStringValue('background', $this->getBackground());
        $writer->writeStringValue('primary', $this->getPrimary());
        $writer->writeStringValue('secondary', $this->getSecondary());
        $writer->writeStringValue('text', $this->getText());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accent property value. The accent property
     * @param string|null $value Value to set for the accent property.
    */
    public function setAccent(?string $value): void {
        $this->accent = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the background property value. The background property
     * @param string|null $value Value to set for the background property.
    */
    public function setBackground(?string $value): void {
        $this->background = $value;
    }

    /**
     * Sets the primary property value. The primary property
     * @param string|null $value Value to set for the primary property.
    */
    public function setPrimary(?string $value): void {
        $this->primary = $value;
    }

    /**
     * Sets the secondary property value. The secondary property
     * @param string|null $value Value to set for the secondary property.
    */
    public function setSecondary(?string $value): void {
        $this->secondary = $value;
    }

    /**
     * Sets the text property value. The text property
     * @param string|null $value Value to set for the text property.
    */
    public function setText(?string $value): void {
        $this->text = $value;
    }

}
