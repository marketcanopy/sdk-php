<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TenDlcRegistration implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $lastError Why the last call to the provider failed
    */
    private ?string $lastError = null;
    
    /**
     * @var string|null $provider The messaging provider that files the record, e.g. `telnyx`
    */
    private ?string $provider = null;
    
    /**
     * @var string|null $providerId The provider's id for the record
    */
    private ?string $providerId = null;
    
    /**
     * @var string|null $registryId The Campaign Registry's id
    */
    private ?string $registryId = null;
    
    /**
     * @var string|null $submittedAt The submittedAt property
    */
    private ?string $submittedAt = null;
    
    /**
     * @var string|null $syncedAt The syncedAt property
    */
    private ?string $syncedAt = null;
    
    /**
     * Instantiates a new TenDlcRegistration and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TenDlcRegistration
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TenDlcRegistration {
        return new TenDlcRegistration();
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
            'lastError' => fn(ParseNode $n) => $o->setLastError($n->getStringValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getStringValue()),
            'providerId' => fn(ParseNode $n) => $o->setProviderId($n->getStringValue()),
            'registryId' => fn(ParseNode $n) => $o->setRegistryId($n->getStringValue()),
            'submittedAt' => fn(ParseNode $n) => $o->setSubmittedAt($n->getStringValue()),
            'syncedAt' => fn(ParseNode $n) => $o->setSyncedAt($n->getStringValue()),
        ];
    }

    /**
     * Gets the lastError property value. Why the last call to the provider failed
     * @return string|null
    */
    public function getLastError(): ?string {
        return $this->lastError;
    }

    /**
     * Gets the provider property value. The messaging provider that files the record, e.g. `telnyx`
     * @return string|null
    */
    public function getProvider(): ?string {
        return $this->provider;
    }

    /**
     * Gets the providerId property value. The provider's id for the record
     * @return string|null
    */
    public function getProviderId(): ?string {
        return $this->providerId;
    }

    /**
     * Gets the registryId property value. The Campaign Registry's id
     * @return string|null
    */
    public function getRegistryId(): ?string {
        return $this->registryId;
    }

    /**
     * Gets the submittedAt property value. The submittedAt property
     * @return string|null
    */
    public function getSubmittedAt(): ?string {
        return $this->submittedAt;
    }

    /**
     * Gets the syncedAt property value. The syncedAt property
     * @return string|null
    */
    public function getSyncedAt(): ?string {
        return $this->syncedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('lastError', $this->getLastError());
        $writer->writeStringValue('provider', $this->getProvider());
        $writer->writeStringValue('providerId', $this->getProviderId());
        $writer->writeStringValue('registryId', $this->getRegistryId());
        $writer->writeStringValue('submittedAt', $this->getSubmittedAt());
        $writer->writeStringValue('syncedAt', $this->getSyncedAt());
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
     * Sets the lastError property value. Why the last call to the provider failed
     * @param string|null $value Value to set for the lastError property.
    */
    public function setLastError(?string $value): void {
        $this->lastError = $value;
    }

    /**
     * Sets the provider property value. The messaging provider that files the record, e.g. `telnyx`
     * @param string|null $value Value to set for the provider property.
    */
    public function setProvider(?string $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the providerId property value. The provider's id for the record
     * @param string|null $value Value to set for the providerId property.
    */
    public function setProviderId(?string $value): void {
        $this->providerId = $value;
    }

    /**
     * Sets the registryId property value. The Campaign Registry's id
     * @param string|null $value Value to set for the registryId property.
    */
    public function setRegistryId(?string $value): void {
        $this->registryId = $value;
    }

    /**
     * Sets the submittedAt property value. The submittedAt property
     * @param string|null $value Value to set for the submittedAt property.
    */
    public function setSubmittedAt(?string $value): void {
        $this->submittedAt = $value;
    }

    /**
     * Sets the syncedAt property value. The syncedAt property
     * @param string|null $value Value to set for the syncedAt property.
    */
    public function setSyncedAt(?string $value): void {
        $this->syncedAt = $value;
    }

}
