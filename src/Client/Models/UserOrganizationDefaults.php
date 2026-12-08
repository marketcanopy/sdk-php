<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UserOrganizationDefaults implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $defaultDialerCallerNumberId Org default caller-id for the **embedded dialer** (`callType: dialer`). Must reference an org-owned PhoneNumber that is `active` with `voice: true`. Used after gated user override when `settings.callerIdOverrides.dialer` is true.
    */
    private ?string $defaultDialerCallerNumberId = null;
    
    /**
     * @var string|null $defaultOutboundCallerNumberId Org default caller-id for **direct outbound** voice only (`CallerIdResolverService`, `callType: direct_outbound`). Must reference an org-owned PhoneNumber that is `active` with `voice: true`. Used after gated user override when `settings.callerIdOverrides.directOutbound` is true.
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
     * Instantiates a new UserOrganizationDefaults and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserOrganizationDefaults
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserOrganizationDefaults {
        return new UserOrganizationDefaults();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the defaultDialerCallerNumberId property value. Org default caller-id for the **embedded dialer** (`callType: dialer`). Must reference an org-owned PhoneNumber that is `active` with `voice: true`. Used after gated user override when `settings.callerIdOverrides.dialer` is true.
     * @return string|null
    */
    public function getDefaultDialerCallerNumberId(): ?string {
        return $this->defaultDialerCallerNumberId;
    }

    /**
     * Gets the defaultOutboundCallerNumberId property value. Org default caller-id for **direct outbound** voice only (`CallerIdResolverService`, `callType: direct_outbound`). Must reference an org-owned PhoneNumber that is `active` with `voice: true`. Used after gated user override when `settings.callerIdOverrides.directOutbound` is true.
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('defaultDialerCallerNumberId', $this->getDefaultDialerCallerNumberId());
        $writer->writeStringValue('defaultOutboundCallerNumberId', $this->getDefaultOutboundCallerNumberId());
        $writer->writeStringValue('defaultOutboundSmsNumberId', $this->getDefaultOutboundSmsNumberId());
        $writer->writeStringValue('leadFieldSetId', $this->getLeadFieldSetId());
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
     * Sets the defaultDialerCallerNumberId property value. Org default caller-id for the **embedded dialer** (`callType: dialer`). Must reference an org-owned PhoneNumber that is `active` with `voice: true`. Used after gated user override when `settings.callerIdOverrides.dialer` is true.
     * @param string|null $value Value to set for the defaultDialerCallerNumberId property.
    */
    public function setDefaultDialerCallerNumberId(?string $value): void {
        $this->defaultDialerCallerNumberId = $value;
    }

    /**
     * Sets the defaultOutboundCallerNumberId property value. Org default caller-id for **direct outbound** voice only (`CallerIdResolverService`, `callType: direct_outbound`). Must reference an org-owned PhoneNumber that is `active` with `voice: true`. Used after gated user override when `settings.callerIdOverrides.directOutbound` is true.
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

}
