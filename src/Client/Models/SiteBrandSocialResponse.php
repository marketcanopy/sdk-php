<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteBrandSocialResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $bbb BBB business profile; when set, checkout shows the BBB Accredited Business seal linking to it
    */
    private ?string $bbb = null;
    
    /**
     * @var string|null $facebook The facebook property
    */
    private ?string $facebook = null;
    
    /**
     * @var string|null $instagram The instagram property
    */
    private ?string $instagram = null;
    
    /**
     * @var string|null $linkedin The linkedin property
    */
    private ?string $linkedin = null;
    
    /**
     * @var string|null $twitter The twitter property
    */
    private ?string $twitter = null;
    
    /**
     * Instantiates a new SiteBrandSocialResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteBrandSocialResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteBrandSocialResponse {
        return new SiteBrandSocialResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the bbb property value. BBB business profile; when set, checkout shows the BBB Accredited Business seal linking to it
     * @return string|null
    */
    public function getBbb(): ?string {
        return $this->bbb;
    }

    /**
     * Gets the facebook property value. The facebook property
     * @return string|null
    */
    public function getFacebook(): ?string {
        return $this->facebook;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'bbb' => fn(ParseNode $n) => $o->setBbb($n->getStringValue()),
            'facebook' => fn(ParseNode $n) => $o->setFacebook($n->getStringValue()),
            'instagram' => fn(ParseNode $n) => $o->setInstagram($n->getStringValue()),
            'linkedin' => fn(ParseNode $n) => $o->setLinkedin($n->getStringValue()),
            'twitter' => fn(ParseNode $n) => $o->setTwitter($n->getStringValue()),
        ];
    }

    /**
     * Gets the instagram property value. The instagram property
     * @return string|null
    */
    public function getInstagram(): ?string {
        return $this->instagram;
    }

    /**
     * Gets the linkedin property value. The linkedin property
     * @return string|null
    */
    public function getLinkedin(): ?string {
        return $this->linkedin;
    }

    /**
     * Gets the twitter property value. The twitter property
     * @return string|null
    */
    public function getTwitter(): ?string {
        return $this->twitter;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('bbb', $this->getBbb());
        $writer->writeStringValue('facebook', $this->getFacebook());
        $writer->writeStringValue('instagram', $this->getInstagram());
        $writer->writeStringValue('linkedin', $this->getLinkedin());
        $writer->writeStringValue('twitter', $this->getTwitter());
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
     * Sets the bbb property value. BBB business profile; when set, checkout shows the BBB Accredited Business seal linking to it
     * @param string|null $value Value to set for the bbb property.
    */
    public function setBbb(?string $value): void {
        $this->bbb = $value;
    }

    /**
     * Sets the facebook property value. The facebook property
     * @param string|null $value Value to set for the facebook property.
    */
    public function setFacebook(?string $value): void {
        $this->facebook = $value;
    }

    /**
     * Sets the instagram property value. The instagram property
     * @param string|null $value Value to set for the instagram property.
    */
    public function setInstagram(?string $value): void {
        $this->instagram = $value;
    }

    /**
     * Sets the linkedin property value. The linkedin property
     * @param string|null $value Value to set for the linkedin property.
    */
    public function setLinkedin(?string $value): void {
        $this->linkedin = $value;
    }

    /**
     * Sets the twitter property value. The twitter property
     * @param string|null $value Value to set for the twitter property.
    */
    public function setTwitter(?string $value): void {
        $this->twitter = $value;
    }

}
