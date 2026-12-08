<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationSettingsContact implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $billingUserId User responsible for billing activities (ref: User). Used as the recipient for billing and payment alerts such as renewal-cycle notifications and failed-charge follow-ups.
    */
    private ?string $billingUserId = null;
    
    /**
     * @var string|null $salesUserId User responsible for sales activities (ref: User). Used as the recipient for sales-related notifications.
    */
    private ?string $salesUserId = null;
    
    /**
     * @var string|null $supportUserId User responsible for support activities (ref: User). Used as the recipient for support-related notifications.
    */
    private ?string $supportUserId = null;
    
    /**
     * Instantiates a new OrganizationSettingsContact and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationSettingsContact
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationSettingsContact {
        return new OrganizationSettingsContact();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the billingUserId property value. User responsible for billing activities (ref: User). Used as the recipient for billing and payment alerts such as renewal-cycle notifications and failed-charge follow-ups.
     * @return string|null
    */
    public function getBillingUserId(): ?string {
        return $this->billingUserId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'billingUserId' => fn(ParseNode $n) => $o->setBillingUserId($n->getStringValue()),
            'salesUserId' => fn(ParseNode $n) => $o->setSalesUserId($n->getStringValue()),
            'supportUserId' => fn(ParseNode $n) => $o->setSupportUserId($n->getStringValue()),
        ];
    }

    /**
     * Gets the salesUserId property value. User responsible for sales activities (ref: User). Used as the recipient for sales-related notifications.
     * @return string|null
    */
    public function getSalesUserId(): ?string {
        return $this->salesUserId;
    }

    /**
     * Gets the supportUserId property value. User responsible for support activities (ref: User). Used as the recipient for support-related notifications.
     * @return string|null
    */
    public function getSupportUserId(): ?string {
        return $this->supportUserId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('billingUserId', $this->getBillingUserId());
        $writer->writeStringValue('salesUserId', $this->getSalesUserId());
        $writer->writeStringValue('supportUserId', $this->getSupportUserId());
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
     * Sets the billingUserId property value. User responsible for billing activities (ref: User). Used as the recipient for billing and payment alerts such as renewal-cycle notifications and failed-charge follow-ups.
     * @param string|null $value Value to set for the billingUserId property.
    */
    public function setBillingUserId(?string $value): void {
        $this->billingUserId = $value;
    }

    /**
     * Sets the salesUserId property value. User responsible for sales activities (ref: User). Used as the recipient for sales-related notifications.
     * @param string|null $value Value to set for the salesUserId property.
    */
    public function setSalesUserId(?string $value): void {
        $this->salesUserId = $value;
    }

    /**
     * Sets the supportUserId property value. User responsible for support activities (ref: User). Used as the recipient for support-related notifications.
     * @param string|null $value Value to set for the supportUserId property.
    */
    public function setSupportUserId(?string $value): void {
        $this->supportUserId = $value;
    }

}
