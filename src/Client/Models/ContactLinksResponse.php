<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ContactLinksResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $applicationIds The applicationIds property
    */
    private ?array $applicationIds = null;
    
    /**
     * @var string|null $customerOrganizationId The customerOrganizationId property
    */
    private ?string $customerOrganizationId = null;
    
    /**
     * @var array<string>|null $leadIds The leadIds property
    */
    private ?array $leadIds = null;
    
    /**
     * @var string|null $userId The userId property
    */
    private ?string $userId = null;
    
    /**
     * Instantiates a new ContactLinksResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactLinksResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactLinksResponse {
        return new ContactLinksResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the applicationIds property value. The applicationIds property
     * @return array<string>|null
    */
    public function getApplicationIds(): ?array {
        return $this->applicationIds;
    }

    /**
     * Gets the customerOrganizationId property value. The customerOrganizationId property
     * @return string|null
    */
    public function getCustomerOrganizationId(): ?string {
        return $this->customerOrganizationId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'applicationIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setApplicationIds($val);
            },
            'customerOrganizationId' => fn(ParseNode $n) => $o->setCustomerOrganizationId($n->getStringValue()),
            'leadIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setLeadIds($val);
            },
            'userId' => fn(ParseNode $n) => $o->setUserId($n->getStringValue()),
        ];
    }

    /**
     * Gets the leadIds property value. The leadIds property
     * @return array<string>|null
    */
    public function getLeadIds(): ?array {
        return $this->leadIds;
    }

    /**
     * Gets the userId property value. The userId property
     * @return string|null
    */
    public function getUserId(): ?string {
        return $this->userId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('applicationIds', $this->getApplicationIds());
        $writer->writeStringValue('customerOrganizationId', $this->getCustomerOrganizationId());
        $writer->writeCollectionOfPrimitiveValues('leadIds', $this->getLeadIds());
        $writer->writeStringValue('userId', $this->getUserId());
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
     * Sets the applicationIds property value. The applicationIds property
     * @param array<string>|null $value Value to set for the applicationIds property.
    */
    public function setApplicationIds(?array $value): void {
        $this->applicationIds = $value;
    }

    /**
     * Sets the customerOrganizationId property value. The customerOrganizationId property
     * @param string|null $value Value to set for the customerOrganizationId property.
    */
    public function setCustomerOrganizationId(?string $value): void {
        $this->customerOrganizationId = $value;
    }

    /**
     * Sets the leadIds property value. The leadIds property
     * @param array<string>|null $value Value to set for the leadIds property.
    */
    public function setLeadIds(?array $value): void {
        $this->leadIds = $value;
    }

    /**
     * Sets the userId property value. The userId property
     * @param string|null $value Value to set for the userId property.
    */
    public function setUserId(?string $value): void {
        $this->userId = $value;
    }

}
