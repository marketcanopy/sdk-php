<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FormBrandLogoInput implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $favicon Favicon file ID (ref: File). Null clears it.
    */
    private ?string $favicon = null;
    
    /**
     * @var float|null $footerWidth Max width (in pixels) for the footer logo
    */
    private ?float $footerWidth = null;
    
    /**
     * @var float|null $headerWidth Max width (in pixels) for the header logo
    */
    private ?float $headerWidth = null;
    
    /**
     * @var string|null $light Light logo file ID (ref: File). Null clears it.
    */
    private ?string $light = null;
    
    /**
     * @var string|null $primary Primary logo file ID (ref: File). Null clears it.
    */
    private ?string $primary = null;
    
    /**
     * Instantiates a new FormBrandLogoInput and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FormBrandLogoInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FormBrandLogoInput {
        return new FormBrandLogoInput();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the favicon property value. Favicon file ID (ref: File). Null clears it.
     * @return string|null
    */
    public function getFavicon(): ?string {
        return $this->favicon;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'favicon' => fn(ParseNode $n) => $o->setFavicon($n->getStringValue()),
            'footerWidth' => fn(ParseNode $n) => $o->setFooterWidth($n->getFloatValue()),
            'headerWidth' => fn(ParseNode $n) => $o->setHeaderWidth($n->getFloatValue()),
            'light' => fn(ParseNode $n) => $o->setLight($n->getStringValue()),
            'primary' => fn(ParseNode $n) => $o->setPrimary($n->getStringValue()),
        ];
    }

    /**
     * Gets the footerWidth property value. Max width (in pixels) for the footer logo
     * @return float|null
    */
    public function getFooterWidth(): ?float {
        return $this->footerWidth;
    }

    /**
     * Gets the headerWidth property value. Max width (in pixels) for the header logo
     * @return float|null
    */
    public function getHeaderWidth(): ?float {
        return $this->headerWidth;
    }

    /**
     * Gets the light property value. Light logo file ID (ref: File). Null clears it.
     * @return string|null
    */
    public function getLight(): ?string {
        return $this->light;
    }

    /**
     * Gets the primary property value. Primary logo file ID (ref: File). Null clears it.
     * @return string|null
    */
    public function getPrimary(): ?string {
        return $this->primary;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('favicon', $this->getFavicon());
        $writer->writeFloatValue('footerWidth', $this->getFooterWidth());
        $writer->writeFloatValue('headerWidth', $this->getHeaderWidth());
        $writer->writeStringValue('light', $this->getLight());
        $writer->writeStringValue('primary', $this->getPrimary());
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
     * Sets the favicon property value. Favicon file ID (ref: File). Null clears it.
     * @param string|null $value Value to set for the favicon property.
    */
    public function setFavicon(?string $value): void {
        $this->favicon = $value;
    }

    /**
     * Sets the footerWidth property value. Max width (in pixels) for the footer logo
     * @param float|null $value Value to set for the footerWidth property.
    */
    public function setFooterWidth(?float $value): void {
        $this->footerWidth = $value;
    }

    /**
     * Sets the headerWidth property value. Max width (in pixels) for the header logo
     * @param float|null $value Value to set for the headerWidth property.
    */
    public function setHeaderWidth(?float $value): void {
        $this->headerWidth = $value;
    }

    /**
     * Sets the light property value. Light logo file ID (ref: File). Null clears it.
     * @param string|null $value Value to set for the light property.
    */
    public function setLight(?string $value): void {
        $this->light = $value;
    }

    /**
     * Sets the primary property value. Primary logo file ID (ref: File). Null clears it.
     * @param string|null $value Value to set for the primary property.
    */
    public function setPrimary(?string $value): void {
        $this->primary = $value;
    }

}
