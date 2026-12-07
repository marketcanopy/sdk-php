<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteDomainResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $isShared When true, hostname is platform-owned and may appear on multiple orgs’ sites.
    */
    private ?bool $isShared = null;
    
    /**
     * @var DateTime|null $lastVerificationCheck The lastVerificationCheck property
    */
    private ?DateTime $lastVerificationCheck = null;
    
    /**
     * @var string|null $name Lowercase hostname only (no protocol/path)
    */
    private ?string $name = null;
    
    /**
     * @var SiteDomainResponse_status|null $status The status property
    */
    private ?SiteDomainResponse_status $status = null;
    
    /**
     * @var SiteDomainTlsResponse|null $tls The certificate of a custom marketing host (ADR 0400 decision 11), copied from its verification
    */
    private ?SiteDomainTlsResponse $tls = null;
    
    /**
     * @var DomainVerificationDto|null $verification The DNS records and certificate state of a custom marketing host; absent for shared hosts and the portal host
    */
    private ?DomainVerificationDto $verification = null;
    
    /**
     * Instantiates a new SiteDomainResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteDomainResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteDomainResponse {
        return new SiteDomainResponse();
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
            'isShared' => fn(ParseNode $n) => $o->setIsShared($n->getBooleanValue()),
            'lastVerificationCheck' => fn(ParseNode $n) => $o->setLastVerificationCheck($n->getDateTimeValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(SiteDomainResponse_status::class)),
            'tls' => fn(ParseNode $n) => $o->setTls($n->getObjectValue([SiteDomainTlsResponse::class, 'createFromDiscriminatorValue'])),
            'verification' => fn(ParseNode $n) => $o->setVerification($n->getObjectValue([DomainVerificationDto::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the isShared property value. When true, hostname is platform-owned and may appear on multiple orgs’ sites.
     * @return bool|null
    */
    public function getIsShared(): ?bool {
        return $this->isShared;
    }

    /**
     * Gets the lastVerificationCheck property value. The lastVerificationCheck property
     * @return DateTime|null
    */
    public function getLastVerificationCheck(): ?DateTime {
        return $this->lastVerificationCheck;
    }

    /**
     * Gets the name property value. Lowercase hostname only (no protocol/path)
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the status property value. The status property
     * @return SiteDomainResponse_status|null
    */
    public function getStatus(): ?SiteDomainResponse_status {
        return $this->status;
    }

    /**
     * Gets the tls property value. The certificate of a custom marketing host (ADR 0400 decision 11), copied from its verification
     * @return SiteDomainTlsResponse|null
    */
    public function getTls(): ?SiteDomainTlsResponse {
        return $this->tls;
    }

    /**
     * Gets the verification property value. The DNS records and certificate state of a custom marketing host; absent for shared hosts and the portal host
     * @return DomainVerificationDto|null
    */
    public function getVerification(): ?DomainVerificationDto {
        return $this->verification;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('isShared', $this->getIsShared());
        $writer->writeDateTimeValue('lastVerificationCheck', $this->getLastVerificationCheck());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeObjectValue('tls', $this->getTls());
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
     * Sets the isShared property value. When true, hostname is platform-owned and may appear on multiple orgs’ sites.
     * @param bool|null $value Value to set for the isShared property.
    */
    public function setIsShared(?bool $value): void {
        $this->isShared = $value;
    }

    /**
     * Sets the lastVerificationCheck property value. The lastVerificationCheck property
     * @param DateTime|null $value Value to set for the lastVerificationCheck property.
    */
    public function setLastVerificationCheck(?DateTime $value): void {
        $this->lastVerificationCheck = $value;
    }

    /**
     * Sets the name property value. Lowercase hostname only (no protocol/path)
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param SiteDomainResponse_status|null $value Value to set for the status property.
    */
    public function setStatus(?SiteDomainResponse_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the tls property value. The certificate of a custom marketing host (ADR 0400 decision 11), copied from its verification
     * @param SiteDomainTlsResponse|null $value Value to set for the tls property.
    */
    public function setTls(?SiteDomainTlsResponse $value): void {
        $this->tls = $value;
    }

    /**
     * Sets the verification property value. The DNS records and certificate state of a custom marketing host; absent for shared hosts and the portal host
     * @param DomainVerificationDto|null $value Value to set for the verification property.
    */
    public function setVerification(?DomainVerificationDto $value): void {
        $this->verification = $value;
    }

}
