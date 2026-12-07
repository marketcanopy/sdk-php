<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DomainVerificationDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $attempts The attempts property
    */
    private ?float $attempts = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $domain The domain property
    */
    private ?string $domain = null;
    
    /**
     * @var string|null $id DomainVerification ID
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $lastCheckedAt The lastCheckedAt property
    */
    private ?DateTime $lastCheckedAt = null;
    
    /**
     * @var DateTime|null $nextCheckAt The nextCheckAt property
    */
    private ?DateTime $nextCheckAt = null;
    
    /**
     * @var string|null $organizationId Organization ID (tenant boundary)
    */
    private ?string $organizationId = null;
    
    /**
     * @var DomainVerificationProvisioningDto|null $provisioning Present on a hosting domain (a site marketing host, a blog custom domain): its certificate
    */
    private ?DomainVerificationProvisioningDto $provisioning = null;
    
    /**
     * @var DomainVerificationDto_purpose|null $purpose The purpose property
    */
    private ?DomainVerificationDto_purpose $purpose = null;
    
    /**
     * @var array<DomainVerificationRecordDto>|null $records The records property
    */
    private ?array $records = null;
    
    /**
     * @var DomainVerificationDto_status|null $status The status property
    */
    private ?DomainVerificationDto_status $status = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var DateTime|null $verifiedAt The verifiedAt property
    */
    private ?DateTime $verifiedAt = null;
    
    /**
     * Instantiates a new DomainVerificationDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setAttempts(0);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DomainVerificationDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DomainVerificationDto {
        return new DomainVerificationDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attempts property value. The attempts property
     * @return float|null
    */
    public function getAttempts(): ?float {
        return $this->attempts;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the domain property value. The domain property
     * @return string|null
    */
    public function getDomain(): ?string {
        return $this->domain;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attempts' => fn(ParseNode $n) => $o->setAttempts($n->getFloatValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'domain' => fn(ParseNode $n) => $o->setDomain($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastCheckedAt' => fn(ParseNode $n) => $o->setLastCheckedAt($n->getDateTimeValue()),
            'nextCheckAt' => fn(ParseNode $n) => $o->setNextCheckAt($n->getDateTimeValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'provisioning' => fn(ParseNode $n) => $o->setProvisioning($n->getObjectValue([DomainVerificationProvisioningDto::class, 'createFromDiscriminatorValue'])),
            'purpose' => fn(ParseNode $n) => $o->setPurpose($n->getEnumValue(DomainVerificationDto_purpose::class)),
            'records' => fn(ParseNode $n) => $o->setRecords($n->getCollectionOfObjectValues([DomainVerificationRecordDto::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(DomainVerificationDto_status::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'verifiedAt' => fn(ParseNode $n) => $o->setVerifiedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the id property value. DomainVerification ID
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastCheckedAt property value. The lastCheckedAt property
     * @return DateTime|null
    */
    public function getLastCheckedAt(): ?DateTime {
        return $this->lastCheckedAt;
    }

    /**
     * Gets the nextCheckAt property value. The nextCheckAt property
     * @return DateTime|null
    */
    public function getNextCheckAt(): ?DateTime {
        return $this->nextCheckAt;
    }

    /**
     * Gets the organizationId property value. Organization ID (tenant boundary)
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the provisioning property value. Present on a hosting domain (a site marketing host, a blog custom domain): its certificate
     * @return DomainVerificationProvisioningDto|null
    */
    public function getProvisioning(): ?DomainVerificationProvisioningDto {
        return $this->provisioning;
    }

    /**
     * Gets the purpose property value. The purpose property
     * @return DomainVerificationDto_purpose|null
    */
    public function getPurpose(): ?DomainVerificationDto_purpose {
        return $this->purpose;
    }

    /**
     * Gets the records property value. The records property
     * @return array<DomainVerificationRecordDto>|null
    */
    public function getRecords(): ?array {
        return $this->records;
    }

    /**
     * Gets the status property value. The status property
     * @return DomainVerificationDto_status|null
    */
    public function getStatus(): ?DomainVerificationDto_status {
        return $this->status;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the verifiedAt property value. The verifiedAt property
     * @return DateTime|null
    */
    public function getVerifiedAt(): ?DateTime {
        return $this->verifiedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('attempts', $this->getAttempts());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('domain', $this->getDomain());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('lastCheckedAt', $this->getLastCheckedAt());
        $writer->writeDateTimeValue('nextCheckAt', $this->getNextCheckAt());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeObjectValue('provisioning', $this->getProvisioning());
        $writer->writeEnumValue('purpose', $this->getPurpose());
        $writer->writeCollectionOfObjectValues('records', $this->getRecords());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeDateTimeValue('verifiedAt', $this->getVerifiedAt());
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
     * Sets the attempts property value. The attempts property
     * @param float|null $value Value to set for the attempts property.
    */
    public function setAttempts(?float $value): void {
        $this->attempts = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the domain property value. The domain property
     * @param string|null $value Value to set for the domain property.
    */
    public function setDomain(?string $value): void {
        $this->domain = $value;
    }

    /**
     * Sets the id property value. DomainVerification ID
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastCheckedAt property value. The lastCheckedAt property
     * @param DateTime|null $value Value to set for the lastCheckedAt property.
    */
    public function setLastCheckedAt(?DateTime $value): void {
        $this->lastCheckedAt = $value;
    }

    /**
     * Sets the nextCheckAt property value. The nextCheckAt property
     * @param DateTime|null $value Value to set for the nextCheckAt property.
    */
    public function setNextCheckAt(?DateTime $value): void {
        $this->nextCheckAt = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID (tenant boundary)
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the provisioning property value. Present on a hosting domain (a site marketing host, a blog custom domain): its certificate
     * @param DomainVerificationProvisioningDto|null $value Value to set for the provisioning property.
    */
    public function setProvisioning(?DomainVerificationProvisioningDto $value): void {
        $this->provisioning = $value;
    }

    /**
     * Sets the purpose property value. The purpose property
     * @param DomainVerificationDto_purpose|null $value Value to set for the purpose property.
    */
    public function setPurpose(?DomainVerificationDto_purpose $value): void {
        $this->purpose = $value;
    }

    /**
     * Sets the records property value. The records property
     * @param array<DomainVerificationRecordDto>|null $value Value to set for the records property.
    */
    public function setRecords(?array $value): void {
        $this->records = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param DomainVerificationDto_status|null $value Value to set for the status property.
    */
    public function setStatus(?DomainVerificationDto_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the verifiedAt property value. The verifiedAt property
     * @param DateTime|null $value Value to set for the verifiedAt property.
    */
    public function setVerifiedAt(?DateTime $value): void {
        $this->verifiedAt = $value;
    }

}
