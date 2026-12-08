<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationDefaults implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $defaultDialerCallerNumberId Default dialer caller-ID number ID (ref: PhoneNumber). Used when no user dialer override applies.
    */
    private ?string $defaultDialerCallerNumberId = null;
    
    /**
     * @var string|null $defaultOutboundCallerNumberId Default direct outbound caller-ID number ID (ref: PhoneNumber). Used for non-dialer voice calls when no user override applies.
    */
    private ?string $defaultOutboundCallerNumberId = null;
    
    /**
     * @var string|null $defaultOutboundSmsNumberId Default outbound SMS number ID (ref: PhoneNumber)
    */
    private ?string $defaultOutboundSmsNumberId = null;
    
    /**
     * @var string|null $leadFieldSetId Default lead field set ID (ref: FieldSet)
    */
    private ?string $leadFieldSetId = null;
    
    /**
     * @var string|null $siteId Default Site for this org (applications/leads without explicit siteId). Must belong to this organization.
    */
    private ?string $siteId = null;
    
    /**
     * Instantiates a new OrganizationDefaults and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationDefaults
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationDefaults {
        return new OrganizationDefaults();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the defaultDialerCallerNumberId property value. Default dialer caller-ID number ID (ref: PhoneNumber). Used when no user dialer override applies.
     * @return string|null
    */
    public function getDefaultDialerCallerNumberId(): ?string {
        return $this->defaultDialerCallerNumberId;
    }

    /**
     * Gets the defaultOutboundCallerNumberId property value. Default direct outbound caller-ID number ID (ref: PhoneNumber). Used for non-dialer voice calls when no user override applies.
     * @return string|null
    */
    public function getDefaultOutboundCallerNumberId(): ?string {
        return $this->defaultOutboundCallerNumberId;
    }

    /**
     * Gets the defaultOutboundSmsNumberId property value. Default outbound SMS number ID (ref: PhoneNumber)
     * @return string|null
    */
    public function getDefaultOutboundSmsNumberId(): ?string {
        return $this->defaultOutboundSmsNumberId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'defaultDialerCallerNumberId' => fn(ParseNode $n) => $o->setDefaultDialerCallerNumberId($n->getStringValue()),
            'defaultOutboundCallerNumberId' => fn(ParseNode $n) => $o->setDefaultOutboundCallerNumberId($n->getStringValue()),
            'defaultOutboundSmsNumberId' => fn(ParseNode $n) => $o->setDefaultOutboundSmsNumberId($n->getStringValue()),
            'leadFieldSetId' => fn(ParseNode $n) => $o->setLeadFieldSetId($n->getStringValue()),
            'siteId' => fn(ParseNode $n) => $o->setSiteId($n->getStringValue()),
        ];
    }

    /**
     * Gets the leadFieldSetId property value. Default lead field set ID (ref: FieldSet)
     * @return string|null
    */
    public function getLeadFieldSetId(): ?string {
        return $this->leadFieldSetId;
    }

    /**
     * Gets the siteId property value. Default Site for this org (applications/leads without explicit siteId). Must belong to this organization.
     * @return string|null
    */
    public function getSiteId(): ?string {
        return $this->siteId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('defaultDialerCallerNumberId', $this->getDefaultDialerCallerNumberId());
        $writer->writeStringValue('defaultOutboundCallerNumberId', $this->getDefaultOutboundCallerNumberId());
        $writer->writeStringValue('defaultOutboundSmsNumberId', $this->getDefaultOutboundSmsNumberId());
        $writer->writeStringValue('leadFieldSetId', $this->getLeadFieldSetId());
        $writer->writeStringValue('siteId', $this->getSiteId());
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
     * Sets the defaultDialerCallerNumberId property value. Default dialer caller-ID number ID (ref: PhoneNumber). Used when no user dialer override applies.
     * @param string|null $value Value to set for the defaultDialerCallerNumberId property.
    */
    public function setDefaultDialerCallerNumberId(?string $value): void {
        $this->defaultDialerCallerNumberId = $value;
    }

    /**
     * Sets the defaultOutboundCallerNumberId property value. Default direct outbound caller-ID number ID (ref: PhoneNumber). Used for non-dialer voice calls when no user override applies.
     * @param string|null $value Value to set for the defaultOutboundCallerNumberId property.
    */
    public function setDefaultOutboundCallerNumberId(?string $value): void {
        $this->defaultOutboundCallerNumberId = $value;
    }

    /**
     * Sets the defaultOutboundSmsNumberId property value. Default outbound SMS number ID (ref: PhoneNumber)
     * @param string|null $value Value to set for the defaultOutboundSmsNumberId property.
    */
    public function setDefaultOutboundSmsNumberId(?string $value): void {
        $this->defaultOutboundSmsNumberId = $value;
    }

    /**
     * Sets the leadFieldSetId property value. Default lead field set ID (ref: FieldSet)
     * @param string|null $value Value to set for the leadFieldSetId property.
    */
    public function setLeadFieldSetId(?string $value): void {
        $this->leadFieldSetId = $value;
    }

    /**
     * Sets the siteId property value. Default Site for this org (applications/leads without explicit siteId). Must belong to this organization.
     * @param string|null $value Value to set for the siteId property.
    */
    public function setSiteId(?string $value): void {
        $this->siteId = $value;
    }

}
