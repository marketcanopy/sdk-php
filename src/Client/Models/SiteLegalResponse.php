<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteLegalResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $indemnityUrl Indemnity agreement URL for this site
    */
    private ?string $indemnityUrl = null;
    
    /**
     * @var string|null $privacyUrl Privacy policy URL for this site
    */
    private ?string $privacyUrl = null;
    
    /**
     * @var string|null $termsUrl Terms of service URL for this site
    */
    private ?string $termsUrl = null;
    
    /**
     * Instantiates a new SiteLegalResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteLegalResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteLegalResponse {
        return new SiteLegalResponse();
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
            'indemnityUrl' => fn(ParseNode $n) => $o->setIndemnityUrl($n->getStringValue()),
            'privacyUrl' => fn(ParseNode $n) => $o->setPrivacyUrl($n->getStringValue()),
            'termsUrl' => fn(ParseNode $n) => $o->setTermsUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the indemnityUrl property value. Indemnity agreement URL for this site
     * @return string|null
    */
    public function getIndemnityUrl(): ?string {
        return $this->indemnityUrl;
    }

    /**
     * Gets the privacyUrl property value. Privacy policy URL for this site
     * @return string|null
    */
    public function getPrivacyUrl(): ?string {
        return $this->privacyUrl;
    }

    /**
     * Gets the termsUrl property value. Terms of service URL for this site
     * @return string|null
    */
    public function getTermsUrl(): ?string {
        return $this->termsUrl;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('indemnityUrl', $this->getIndemnityUrl());
        $writer->writeStringValue('privacyUrl', $this->getPrivacyUrl());
        $writer->writeStringValue('termsUrl', $this->getTermsUrl());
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
     * Sets the indemnityUrl property value. Indemnity agreement URL for this site
     * @param string|null $value Value to set for the indemnityUrl property.
    */
    public function setIndemnityUrl(?string $value): void {
        $this->indemnityUrl = $value;
    }

    /**
     * Sets the privacyUrl property value. Privacy policy URL for this site
     * @param string|null $value Value to set for the privacyUrl property.
    */
    public function setPrivacyUrl(?string $value): void {
        $this->privacyUrl = $value;
    }

    /**
     * Sets the termsUrl property value. Terms of service URL for this site
     * @param string|null $value Value to set for the termsUrl property.
    */
    public function setTermsUrl(?string $value): void {
        $this->termsUrl = $value;
    }

}
