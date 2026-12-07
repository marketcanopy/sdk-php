<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteTrackingResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $gtmContainerId Google Tag Manager container ID (e.g. GTM-ABC123). Absent or empty means no tag injection on this site’s surfaces.
    */
    private ?string $gtmContainerId = null;
    
    /**
     * Instantiates a new SiteTrackingResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteTrackingResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteTrackingResponse {
        return new SiteTrackingResponse();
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
            'gtmContainerId' => fn(ParseNode $n) => $o->setGtmContainerId($n->getStringValue()),
        ];
    }

    /**
     * Gets the gtmContainerId property value. Google Tag Manager container ID (e.g. GTM-ABC123). Absent or empty means no tag injection on this site’s surfaces.
     * @return string|null
    */
    public function getGtmContainerId(): ?string {
        return $this->gtmContainerId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('gtmContainerId', $this->getGtmContainerId());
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
     * Sets the gtmContainerId property value. Google Tag Manager container ID (e.g. GTM-ABC123). Absent or empty means no tag injection on this site’s surfaces.
     * @param string|null $value Value to set for the gtmContainerId property.
    */
    public function setGtmContainerId(?string $value): void {
        $this->gtmContainerId = $value;
    }

}
