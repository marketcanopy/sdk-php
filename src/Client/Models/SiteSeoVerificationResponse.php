<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteSeoVerificationResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $bing The bing property
    */
    private ?string $bing = null;
    
    /**
     * @var string|null $google The google property
    */
    private ?string $google = null;
    
    /**
     * Instantiates a new SiteSeoVerificationResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteSeoVerificationResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteSeoVerificationResponse {
        return new SiteSeoVerificationResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the bing property value. The bing property
     * @return string|null
    */
    public function getBing(): ?string {
        return $this->bing;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'bing' => fn(ParseNode $n) => $o->setBing($n->getStringValue()),
            'google' => fn(ParseNode $n) => $o->setGoogle($n->getStringValue()),
        ];
    }

    /**
     * Gets the google property value. The google property
     * @return string|null
    */
    public function getGoogle(): ?string {
        return $this->google;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('bing', $this->getBing());
        $writer->writeStringValue('google', $this->getGoogle());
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
     * Sets the bing property value. The bing property
     * @param string|null $value Value to set for the bing property.
    */
    public function setBing(?string $value): void {
        $this->bing = $value;
    }

    /**
     * Sets the google property value. The google property
     * @param string|null $value Value to set for the google property.
    */
    public function setGoogle(?string $value): void {
        $this->google = $value;
    }

}
