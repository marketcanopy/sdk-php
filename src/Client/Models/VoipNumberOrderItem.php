<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipNumberOrderItem implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $e164 The e164 property
    */
    private ?string $e164 = null;
    
    /**
     * @var string|null $providerRef Opaque carrier reference from the search result
    */
    private ?string $providerRef = null;
    
    /**
     * @var string|null $providerSkuRef Secondary carrier reference (DIDWW SKU id) from the search
    */
    private ?string $providerSkuRef = null;
    
    /**
     * Instantiates a new VoipNumberOrderItem and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipNumberOrderItem
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipNumberOrderItem {
        return new VoipNumberOrderItem();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the e164 property value. The e164 property
     * @return string|null
    */
    public function getE164(): ?string {
        return $this->e164;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'e164' => fn(ParseNode $n) => $o->setE164($n->getStringValue()),
            'providerRef' => fn(ParseNode $n) => $o->setProviderRef($n->getStringValue()),
            'providerSkuRef' => fn(ParseNode $n) => $o->setProviderSkuRef($n->getStringValue()),
        ];
    }

    /**
     * Gets the providerRef property value. Opaque carrier reference from the search result
     * @return string|null
    */
    public function getProviderRef(): ?string {
        return $this->providerRef;
    }

    /**
     * Gets the providerSkuRef property value. Secondary carrier reference (DIDWW SKU id) from the search
     * @return string|null
    */
    public function getProviderSkuRef(): ?string {
        return $this->providerSkuRef;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('e164', $this->getE164());
        $writer->writeStringValue('providerRef', $this->getProviderRef());
        $writer->writeStringValue('providerSkuRef', $this->getProviderSkuRef());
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
     * Sets the e164 property value. The e164 property
     * @param string|null $value Value to set for the e164 property.
    */
    public function setE164(?string $value): void {
        $this->e164 = $value;
    }

    /**
     * Sets the providerRef property value. Opaque carrier reference from the search result
     * @param string|null $value Value to set for the providerRef property.
    */
    public function setProviderRef(?string $value): void {
        $this->providerRef = $value;
    }

    /**
     * Sets the providerSkuRef property value. Secondary carrier reference (DIDWW SKU id) from the search
     * @param string|null $value Value to set for the providerSkuRef property.
    */
    public function setProviderSkuRef(?string $value): void {
        $this->providerSkuRef = $value;
    }

}
