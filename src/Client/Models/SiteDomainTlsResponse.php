<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteDomainTlsResponse implements AdditionalDataHolder, Parsable 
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
     * @var string|null $error The error property
    */
    private ?string $error = null;
    
    /**
     * @var SiteDomainTlsResponse_status|null $status The status property
    */
    private ?SiteDomainTlsResponse_status $status = null;
    
    /**
     * Instantiates a new SiteDomainTlsResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteDomainTlsResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteDomainTlsResponse {
        return new SiteDomainTlsResponse();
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
     * Gets the error property value. The error property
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
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(SiteDomainTlsResponse_status::class)),
        ];
    }

    /**
     * Gets the status property value. The status property
     * @return SiteDomainTlsResponse_status|null
    */
    public function getStatus(): ?SiteDomainTlsResponse_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('checkedAt', $this->getCheckedAt());
        $writer->writeStringValue('error', $this->getError());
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
     * Sets the error property value. The error property
     * @param string|null $value Value to set for the error property.
    */
    public function setError(?string $value): void {
        $this->error = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param SiteDomainTlsResponse_status|null $value Value to set for the status property.
    */
    public function setStatus(?SiteDomainTlsResponse_status $value): void {
        $this->status = $value;
    }

}
