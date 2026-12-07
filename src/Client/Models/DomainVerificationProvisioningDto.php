<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DomainVerificationProvisioningDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $checkedAt The checkedAt property
    */
    private ?DateTime $checkedAt = null;
    
    /**
     * @var string|null $error Why the certificate is not active
    */
    private ?string $error = null;
    
    /**
     * @var string|null $provider The provider property
    */
    private ?string $provider = null;
    
    /**
     * @var DomainVerificationProvisioningDto_status|null $status The status property
    */
    private ?DomainVerificationProvisioningDto_status $status = null;
    
    /**
     * Instantiates a new DomainVerificationProvisioningDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DomainVerificationProvisioningDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DomainVerificationProvisioningDto {
        return new DomainVerificationProvisioningDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the checkedAt property value. The checkedAt property
     * @return DateTime|null
    */
    public function getCheckedAt(): ?DateTime {
        return $this->checkedAt;
    }

    /**
     * Gets the error property value. Why the certificate is not active
     * @return string|null
    */
    public function getError(): ?string {
        return $this->error;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'checkedAt' => fn(ParseNode $n) => $o->setCheckedAt($n->getDateTimeValue()),
            'error' => fn(ParseNode $n) => $o->setError($n->getStringValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(DomainVerificationProvisioningDto_status::class)),
        ];
    }

    /**
     * Gets the provider property value. The provider property
     * @return string|null
    */
    public function getProvider(): ?string {
        return $this->provider;
    }

    /**
     * Gets the status property value. The status property
     * @return DomainVerificationProvisioningDto_status|null
    */
    public function getStatus(): ?DomainVerificationProvisioningDto_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('checkedAt', $this->getCheckedAt());
        $writer->writeStringValue('error', $this->getError());
        $writer->writeStringValue('provider', $this->getProvider());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the checkedAt property value. The checkedAt property
     * @param DateTime|null $value Value to set for the checkedAt property.
    */
    public function setCheckedAt(?DateTime $value): void {
        $this->checkedAt = $value;
    }

    /**
     * Sets the error property value. Why the certificate is not active
     * @param string|null $value Value to set for the error property.
    */
    public function setError(?string $value): void {
        $this->error = $value;
    }

    /**
     * Sets the provider property value. The provider property
     * @param string|null $value Value to set for the provider property.
    */
    public function setProvider(?string $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param DomainVerificationProvisioningDto_status|null $value Value to set for the status property.
    */
    public function setStatus(?DomainVerificationProvisioningDto_status $value): void {
        $this->status = $value;
    }

}
