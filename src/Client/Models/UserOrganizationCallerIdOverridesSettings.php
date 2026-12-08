<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UserOrganizationCallerIdOverridesSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $dialer When true, `UserMe.dialerCallerNumberId` is evaluated during dialer caller-id resolution; when false, that field is ignored at resolution time (stored value unchanged).
    */
    private ?bool $dialer = null;
    
    /**
     * @var bool|null $directOutbound When true, `UserMe.directOutboundCallerNumberId` is evaluated during direct outbound resolution; when false, that field is ignored at resolution time (stored value unchanged).
    */
    private ?bool $directOutbound = null;
    
    /**
     * Instantiates a new UserOrganizationCallerIdOverridesSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserOrganizationCallerIdOverridesSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserOrganizationCallerIdOverridesSettings {
        return new UserOrganizationCallerIdOverridesSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the dialer property value. When true, `UserMe.dialerCallerNumberId` is evaluated during dialer caller-id resolution; when false, that field is ignored at resolution time (stored value unchanged).
     * @return bool|null
    */
    public function getDialer(): ?bool {
        return $this->dialer;
    }

    /**
     * Gets the directOutbound property value. When true, `UserMe.directOutboundCallerNumberId` is evaluated during direct outbound resolution; when false, that field is ignored at resolution time (stored value unchanged).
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
     * Sets the dialer property value. When true, `UserMe.dialerCallerNumberId` is evaluated during dialer caller-id resolution; when false, that field is ignored at resolution time (stored value unchanged).
     * @param bool|null $value Value to set for the dialer property.
    */
    public function setDialer(?bool $value): void {
        $this->dialer = $value;
    }

    /**
     * Sets the directOutbound property value. When true, `UserMe.directOutboundCallerNumberId` is evaluated during direct outbound resolution; when false, that field is ignored at resolution time (stored value unchanged).
     * @param bool|null $value Value to set for the directOutbound property.
    */
    public function setDirectOutbound(?bool $value): void {
        $this->directOutbound = $value;
    }

}
