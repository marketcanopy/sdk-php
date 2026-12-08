<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationSignupAttribution implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $gclid Google Ads click id.
    */
    private ?string $gclid = null;
    
    /**
     * @var string|null $landingUrl The first page of the session.
    */
    private ?string $landingUrl = null;
    
    /**
     * @var string|null $msclkid Microsoft Ads click id.
    */
    private ?string $msclkid = null;
    
    /**
     * @var string|null $referrerUrl The referrerUrl property
    */
    private ?string $referrerUrl = null;
    
    /**
     * @var SubmissionUtmParams|null $utm The utm property
    */
    private ?SubmissionUtmParams $utm = null;
    
    /**
     * Instantiates a new OrganizationSignupAttribution and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationSignupAttribution
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationSignupAttribution {
        return new OrganizationSignupAttribution();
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
            'gclid' => fn(ParseNode $n) => $o->setGclid($n->getStringValue()),
            'landingUrl' => fn(ParseNode $n) => $o->setLandingUrl($n->getStringValue()),
            'msclkid' => fn(ParseNode $n) => $o->setMsclkid($n->getStringValue()),
            'referrerUrl' => fn(ParseNode $n) => $o->setReferrerUrl($n->getStringValue()),
            'utm' => fn(ParseNode $n) => $o->setUtm($n->getObjectValue([SubmissionUtmParams::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the gclid property value. Google Ads click id.
     * @return string|null
    */
    public function getGclid(): ?string {
        return $this->gclid;
    }

    /**
     * Gets the landingUrl property value. The first page of the session.
     * @return string|null
    */
    public function getLandingUrl(): ?string {
        return $this->landingUrl;
    }

    /**
     * Gets the msclkid property value. Microsoft Ads click id.
     * @return string|null
    */
    public function getMsclkid(): ?string {
        return $this->msclkid;
    }

    /**
     * Gets the referrerUrl property value. The referrerUrl property
     * @return string|null
    */
    public function getReferrerUrl(): ?string {
        return $this->referrerUrl;
    }

    /**
     * Gets the utm property value. The utm property
     * @return SubmissionUtmParams|null
    */
    public function getUtm(): ?SubmissionUtmParams {
        return $this->utm;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('gclid', $this->getGclid());
        $writer->writeStringValue('landingUrl', $this->getLandingUrl());
        $writer->writeStringValue('msclkid', $this->getMsclkid());
        $writer->writeStringValue('referrerUrl', $this->getReferrerUrl());
        $writer->writeObjectValue('utm', $this->getUtm());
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
     * Sets the gclid property value. Google Ads click id.
     * @param string|null $value Value to set for the gclid property.
    */
    public function setGclid(?string $value): void {
        $this->gclid = $value;
    }

    /**
     * Sets the landingUrl property value. The first page of the session.
     * @param string|null $value Value to set for the landingUrl property.
    */
    public function setLandingUrl(?string $value): void {
        $this->landingUrl = $value;
    }

    /**
     * Sets the msclkid property value. Microsoft Ads click id.
     * @param string|null $value Value to set for the msclkid property.
    */
    public function setMsclkid(?string $value): void {
        $this->msclkid = $value;
    }

    /**
     * Sets the referrerUrl property value. The referrerUrl property
     * @param string|null $value Value to set for the referrerUrl property.
    */
    public function setReferrerUrl(?string $value): void {
        $this->referrerUrl = $value;
    }

    /**
     * Sets the utm property value. The utm property
     * @param SubmissionUtmParams|null $value Value to set for the utm property.
    */
    public function setUtm(?SubmissionUtmParams $value): void {
        $this->utm = $value;
    }

}
