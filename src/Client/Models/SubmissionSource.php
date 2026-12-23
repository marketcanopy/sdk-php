<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SubmissionSource implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var SubmissionSource_channel|null $channel The channel property
    */
    private ?SubmissionSource_channel $channel = null;
    
    /**
     * @var string|null $embedId The embedId property
    */
    private ?string $embedId = null;
    
    /**
     * @var string|null $gclid Google Ads click ID (gclid), captured for attribution and future offline conversion uploads
    */
    private ?string $gclid = null;
    
    /**
     * @var string|null $landingUrl The first page of the visit, without its query string
    */
    private ?string $landingUrl = null;
    
    /**
     * @var string|null $msclkid Microsoft Ads click ID (msclkid), captured for attribution and future offline conversion uploads
    */
    private ?string $msclkid = null;
    
    /**
     * @var string|null $originOrgId Org where lead originated (if different from owner org)
    */
    private ?string $originOrgId = null;
    
    /**
     * @var string|null $referrerUrl The referrerUrl property
    */
    private ?string $referrerUrl = null;
    
    /**
     * @var SubmissionSourceUtm|null $utm The utm property
    */
    private ?SubmissionSourceUtm $utm = null;
    
    /**
     * Instantiates a new SubmissionSource and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SubmissionSource
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SubmissionSource {
        return new SubmissionSource();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the channel property value. The channel property
     * @return SubmissionSource_channel|null
    */
    public function getChannel(): ?SubmissionSource_channel {
        return $this->channel;
    }

    /**
     * Gets the embedId property value. The embedId property
     * @return string|null
    */
    public function getEmbedId(): ?string {
        return $this->embedId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getEnumValue(SubmissionSource_channel::class)),
            'embedId' => fn(ParseNode $n) => $o->setEmbedId($n->getStringValue()),
            'gclid' => fn(ParseNode $n) => $o->setGclid($n->getStringValue()),
            'landingUrl' => fn(ParseNode $n) => $o->setLandingUrl($n->getStringValue()),
            'msclkid' => fn(ParseNode $n) => $o->setMsclkid($n->getStringValue()),
            'originOrgId' => fn(ParseNode $n) => $o->setOriginOrgId($n->getStringValue()),
            'referrerUrl' => fn(ParseNode $n) => $o->setReferrerUrl($n->getStringValue()),
            'utm' => fn(ParseNode $n) => $o->setUtm($n->getObjectValue([SubmissionSourceUtm::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the gclid property value. Google Ads click ID (gclid), captured for attribution and future offline conversion uploads
     * @return string|null
    */
    public function getGclid(): ?string {
        return $this->gclid;
    }

    /**
     * Gets the landingUrl property value. The first page of the visit, without its query string
     * @return string|null
    */
    public function getLandingUrl(): ?string {
        return $this->landingUrl;
    }

    /**
     * Gets the msclkid property value. Microsoft Ads click ID (msclkid), captured for attribution and future offline conversion uploads
     * @return string|null
    */
    public function getMsclkid(): ?string {
        return $this->msclkid;
    }

    /**
     * Gets the originOrgId property value. Org where lead originated (if different from owner org)
     * @return string|null
    */
    public function getOriginOrgId(): ?string {
        return $this->originOrgId;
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
     * @return SubmissionSourceUtm|null
    */
    public function getUtm(): ?SubmissionSourceUtm {
        return $this->utm;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('channel', $this->getChannel());
        $writer->writeStringValue('embedId', $this->getEmbedId());
        $writer->writeStringValue('gclid', $this->getGclid());
        $writer->writeStringValue('landingUrl', $this->getLandingUrl());
        $writer->writeStringValue('msclkid', $this->getMsclkid());
        $writer->writeStringValue('originOrgId', $this->getOriginOrgId());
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
     * Sets the channel property value. The channel property
     * @param SubmissionSource_channel|null $value Value to set for the channel property.
    */
    public function setChannel(?SubmissionSource_channel $value): void {
        $this->channel = $value;
    }

    /**
     * Sets the embedId property value. The embedId property
     * @param string|null $value Value to set for the embedId property.
    */
    public function setEmbedId(?string $value): void {
        $this->embedId = $value;
    }

    /**
     * Sets the gclid property value. Google Ads click ID (gclid), captured for attribution and future offline conversion uploads
     * @param string|null $value Value to set for the gclid property.
    */
    public function setGclid(?string $value): void {
        $this->gclid = $value;
    }

    /**
     * Sets the landingUrl property value. The first page of the visit, without its query string
     * @param string|null $value Value to set for the landingUrl property.
    */
    public function setLandingUrl(?string $value): void {
        $this->landingUrl = $value;
    }

    /**
     * Sets the msclkid property value. Microsoft Ads click ID (msclkid), captured for attribution and future offline conversion uploads
     * @param string|null $value Value to set for the msclkid property.
    */
    public function setMsclkid(?string $value): void {
        $this->msclkid = $value;
    }

    /**
     * Sets the originOrgId property value. Org where lead originated (if different from owner org)
     * @param string|null $value Value to set for the originOrgId property.
    */
    public function setOriginOrgId(?string $value): void {
        $this->originOrgId = $value;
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
     * @param SubmissionSourceUtm|null $value Value to set for the utm property.
    */
    public function setUtm(?SubmissionSourceUtm $value): void {
        $this->utm = $value;
    }

}
