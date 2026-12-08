<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationCallerIdOverridesSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $dialer When true, each user's stored `dialerCallerNumberId` may be used as dialer outbound caller id **at resolution time** (`CallerIdResolverService`). When false, stored overrides are ignored for dialer calls until toggled true again.
    */
    private ?bool $dialer = null;
    
    /**
     * @var bool|null $directOutbound When true, each user's stored `directOutboundCallerNumberId` may be used for direct outbound voice **at resolution time**. When false, stored overrides are ignored for direct outbound until toggled true again.
    */
    private ?bool $directOutbound = null;
    
    /**
     * Instantiates a new OrganizationCallerIdOverridesSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationCallerIdOverridesSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationCallerIdOverridesSettings {
        return new OrganizationCallerIdOverridesSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the dialer property value. When true, each user's stored `dialerCallerNumberId` may be used as dialer outbound caller id **at resolution time** (`CallerIdResolverService`). When false, stored overrides are ignored for dialer calls until toggled true again.
     * @return bool|null
    */
    public function getDialer(): ?bool {
        return $this->dialer;
    }

    /**
     * Gets the directOutbound property value. When true, each user's stored `directOutboundCallerNumberId` may be used for direct outbound voice **at resolution time**. When false, stored overrides are ignored for direct outbound until toggled true again.
     * @return bool|null
    */
    public function getDirectOutbound(): ?bool {
        return $this->directOutbound;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'dialer' => fn(ParseNode $n) => $o->setDialer($n->getBooleanValue()),
            'directOutbound' => fn(ParseNode $n) => $o->setDirectOutbound($n->getBooleanValue()),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('dialer', $this->getDialer());
        $writer->writeBooleanValue('directOutbound', $this->getDirectOutbound());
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
     * Sets the dialer property value. When true, each user's stored `dialerCallerNumberId` may be used as dialer outbound caller id **at resolution time** (`CallerIdResolverService`). When false, stored overrides are ignored for dialer calls until toggled true again.
     * @param bool|null $value Value to set for the dialer property.
    */
    public function setDialer(?bool $value): void {
        $this->dialer = $value;
    }

    /**
     * Sets the directOutbound property value. When true, each user's stored `directOutboundCallerNumberId` may be used for direct outbound voice **at resolution time**. When false, stored overrides are ignored for direct outbound until toggled true again.
     * @param bool|null $value Value to set for the directOutbound property.
    */
    public function setDirectOutbound(?bool $value): void {
        $this->directOutbound = $value;
    }

}
