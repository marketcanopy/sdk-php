<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteSeoResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $autoWrite The autoWrite property
    */
    private ?bool $autoWrite = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var bool|null $indexable The indexable property
    */
    private ?bool $indexable = null;
    
    /**
     * @var SiteSeoOpenGraphResponse|null $openGraph The openGraph property
    */
    private ?SiteSeoOpenGraphResponse $openGraph = null;
    
    /**
     * @var SiteSeoOrganizationResponse|null $organization The organization property
    */
    private ?SiteSeoOrganizationResponse $organization = null;
    
    /**
     * @var array<SiteSeoPageResponse>|null $pages The pages property
    */
    private ?array $pages = null;
    
    /**
     * @var SiteSeoRobotsResponse|null $robots The robots property
    */
    private ?SiteSeoRobotsResponse $robots = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * @var SiteSeoVerificationResponse|null $verification The verification property
    */
    private ?SiteSeoVerificationResponse $verification = null;
    
    /**
     * Instantiates a new SiteSeoResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setIndexable(true);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteSeoResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteSeoResponse {
        return new SiteSeoResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the autoWrite property value. The autoWrite property
     * @return bool|null
    */
    public function getAutoWrite(): ?bool {
        return $this->autoWrite;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autoWrite' => fn(ParseNode $n) => $o->setAutoWrite($n->getBooleanValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'indexable' => fn(ParseNode $n) => $o->setIndexable($n->getBooleanValue()),
            'openGraph' => fn(ParseNode $n) => $o->setOpenGraph($n->getObjectValue([SiteSeoOpenGraphResponse::class, 'createFromDiscriminatorValue'])),
            'organization' => fn(ParseNode $n) => $o->setOrganization($n->getObjectValue([SiteSeoOrganizationResponse::class, 'createFromDiscriminatorValue'])),
            'pages' => fn(ParseNode $n) => $o->setPages($n->getCollectionOfObjectValues([SiteSeoPageResponse::class, 'createFromDiscriminatorValue'])),
            'robots' => fn(ParseNode $n) => $o->setRobots($n->getObjectValue([SiteSeoRobotsResponse::class, 'createFromDiscriminatorValue'])),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'verification' => fn(ParseNode $n) => $o->setVerification($n->getObjectValue([SiteSeoVerificationResponse::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the indexable property value. The indexable property
     * @return bool|null
    */
    public function getIndexable(): ?bool {
        return $this->indexable;
    }

    /**
     * Gets the openGraph property value. The openGraph property
     * @return SiteSeoOpenGraphResponse|null
    */
    public function getOpenGraph(): ?SiteSeoOpenGraphResponse {
        return $this->openGraph;
    }

    /**
     * Gets the organization property value. The organization property
     * @return SiteSeoOrganizationResponse|null
    */
    public function getOrganization(): ?SiteSeoOrganizationResponse {
        return $this->organization;
    }

    /**
     * Gets the pages property value. The pages property
     * @return array<SiteSeoPageResponse>|null
    */
    public function getPages(): ?array {
        return $this->pages;
    }

    /**
     * Gets the robots property value. The robots property
     * @return SiteSeoRobotsResponse|null
    */
    public function getRobots(): ?SiteSeoRobotsResponse {
        return $this->robots;
    }

    /**
     * Gets the title property value. The title property
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Gets the verification property value. The verification property
     * @return SiteSeoVerificationResponse|null
    */
    public function getVerification(): ?SiteSeoVerificationResponse {
        return $this->verification;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('autoWrite', $this->getAutoWrite());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeBooleanValue('indexable', $this->getIndexable());
        $writer->writeObjectValue('openGraph', $this->getOpenGraph());
        $writer->writeObjectValue('organization', $this->getOrganization());
        $writer->writeCollectionOfObjectValues('pages', $this->getPages());
        $writer->writeObjectValue('robots', $this->getRobots());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeObjectValue('verification', $this->getVerification());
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
     * Sets the autoWrite property value. The autoWrite property
     * @param bool|null $value Value to set for the autoWrite property.
    */
    public function setAutoWrite(?bool $value): void {
        $this->autoWrite = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the indexable property value. The indexable property
     * @param bool|null $value Value to set for the indexable property.
    */
    public function setIndexable(?bool $value): void {
        $this->indexable = $value;
    }

    /**
     * Sets the openGraph property value. The openGraph property
     * @param SiteSeoOpenGraphResponse|null $value Value to set for the openGraph property.
    */
    public function setOpenGraph(?SiteSeoOpenGraphResponse $value): void {
        $this->openGraph = $value;
    }

    /**
     * Sets the organization property value. The organization property
     * @param SiteSeoOrganizationResponse|null $value Value to set for the organization property.
    */
    public function setOrganization(?SiteSeoOrganizationResponse $value): void {
        $this->organization = $value;
    }

    /**
     * Sets the pages property value. The pages property
     * @param array<SiteSeoPageResponse>|null $value Value to set for the pages property.
    */
    public function setPages(?array $value): void {
        $this->pages = $value;
    }

    /**
     * Sets the robots property value. The robots property
     * @param SiteSeoRobotsResponse|null $value Value to set for the robots property.
    */
    public function setRobots(?SiteSeoRobotsResponse $value): void {
        $this->robots = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

    /**
     * Sets the verification property value. The verification property
     * @param SiteSeoVerificationResponse|null $value Value to set for the verification property.
    */
    public function setVerification(?SiteSeoVerificationResponse $value): void {
        $this->verification = $value;
    }

}
