<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteBrandResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var SiteBrandColorsResponse|null $colors The colors property
    */
    private ?SiteBrandColorsResponse $colors = null;
    
    /**
     * @var SiteBrandContactResponse|null $contact The contact property
    */
    private ?SiteBrandContactResponse $contact = null;
    
    /**
     * @var string|null $legalName The legalName property
    */
    private ?string $legalName = null;
    
    /**
     * @var SiteBrandLogoResponse|null $logo The logo property
    */
    private ?SiteBrandLogoResponse $logo = null;
    
    /**
     * @var SiteBrandSocialResponse|null $social The social property
    */
    private ?SiteBrandSocialResponse $social = null;
    
    /**
     * @var string|null $tagline The tagline property
    */
    private ?string $tagline = null;
    
    /**
     * Instantiates a new SiteBrandResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteBrandResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteBrandResponse {
        return new SiteBrandResponse();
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
     * @return SiteBrandColorsResponse|null
    */
    public function getColors(): ?SiteBrandColorsResponse {
        return $this->colors;
    }

    /**
     * Gets the contact property value. The contact property
     * @return SiteBrandContactResponse|null
    */
    public function getContact(): ?SiteBrandContactResponse {
        return $this->contact;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'colors' => fn(ParseNode $n) => $o->setColors($n->getObjectValue([SiteBrandColorsResponse::class, 'createFromDiscriminatorValue'])),
            'contact' => fn(ParseNode $n) => $o->setContact($n->getObjectValue([SiteBrandContactResponse::class, 'createFromDiscriminatorValue'])),
            'legalName' => fn(ParseNode $n) => $o->setLegalName($n->getStringValue()),
            'logo' => fn(ParseNode $n) => $o->setLogo($n->getObjectValue([SiteBrandLogoResponse::class, 'createFromDiscriminatorValue'])),
            'social' => fn(ParseNode $n) => $o->setSocial($n->getObjectValue([SiteBrandSocialResponse::class, 'createFromDiscriminatorValue'])),
            'tagline' => fn(ParseNode $n) => $o->setTagline($n->getStringValue()),
        ];
    }

    /**
     * Gets the legalName property value. The legalName property
     * @return string|null
    */
    public function getLegalName(): ?string {
        return $this->legalName;
    }

    /**
     * Gets the logo property value. The logo property
     * @return SiteBrandLogoResponse|null
    */
    public function getLogo(): ?SiteBrandLogoResponse {
        return $this->logo;
    }

    /**
     * Gets the social property value. The social property
     * @return SiteBrandSocialResponse|null
    */
    public function getSocial(): ?SiteBrandSocialResponse {
        return $this->social;
    }

    /**
     * Gets the tagline property value. The tagline property
     * @return string|null
    */
    public function getTagline(): ?string {
        return $this->tagline;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('colors', $this->getColors());
        $writer->writeObjectValue('contact', $this->getContact());
        $writer->writeStringValue('legalName', $this->getLegalName());
        $writer->writeObjectValue('logo', $this->getLogo());
        $writer->writeObjectValue('social', $this->getSocial());
        $writer->writeStringValue('tagline', $this->getTagline());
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
     * @param SiteBrandColorsResponse|null $value Value to set for the colors property.
    */
    public function setColors(?SiteBrandColorsResponse $value): void {
        $this->colors = $value;
    }

    /**
     * Sets the contact property value. The contact property
     * @param SiteBrandContactResponse|null $value Value to set for the contact property.
    */
    public function setContact(?SiteBrandContactResponse $value): void {
        $this->contact = $value;
    }

    /**
     * Sets the legalName property value. The legalName property
     * @param string|null $value Value to set for the legalName property.
    */
    public function setLegalName(?string $value): void {
        $this->legalName = $value;
    }

    /**
     * Sets the logo property value. The logo property
     * @param SiteBrandLogoResponse|null $value Value to set for the logo property.
    */
    public function setLogo(?SiteBrandLogoResponse $value): void {
        $this->logo = $value;
    }

    /**
     * Sets the social property value. The social property
     * @param SiteBrandSocialResponse|null $value Value to set for the social property.
    */
    public function setSocial(?SiteBrandSocialResponse $value): void {
        $this->social = $value;
    }

    /**
     * Sets the tagline property value. The tagline property
     * @param string|null $value Value to set for the tagline property.
    */
    public function setTagline(?string $value): void {
        $this->tagline = $value;
    }

}
