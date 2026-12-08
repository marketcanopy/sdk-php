<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrProviderRefs implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $providerRecordingId Optional provider recording identifier
    */
    private ?string $providerRecordingId = null;
    
    /**
     * @var string|null $providerSessionId Primary provider session identifier (e.g., Twilio CallSid)
    */
    private ?string $providerSessionId = null;
    
    /**
     * Instantiates a new CdrProviderRefs and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrProviderRefs
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrProviderRefs {
        return new CdrProviderRefs();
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
            'providerRecordingId' => fn(ParseNode $n) => $o->setProviderRecordingId($n->getStringValue()),
            'providerSessionId' => fn(ParseNode $n) => $o->setProviderSessionId($n->getStringValue()),
        ];
    }

    /**
     * Gets the providerRecordingId property value. Optional provider recording identifier
     * @return string|null
    */
    public function getProviderRecordingId(): ?string {
        return $this->providerRecordingId;
    }

    /**
     * Gets the providerSessionId property value. Primary provider session identifier (e.g., Twilio CallSid)
     * @return string|null
    */
    public function getProviderSessionId(): ?string {
        return $this->providerSessionId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('providerRecordingId', $this->getProviderRecordingId());
        $writer->writeStringValue('providerSessionId', $this->getProviderSessionId());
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
     * Sets the providerRecordingId property value. Optional provider recording identifier
     * @param string|null $value Value to set for the providerRecordingId property.
    */
    public function setProviderRecordingId(?string $value): void {
        $this->providerRecordingId = $value;
    }

    /**
     * Sets the providerSessionId property value. Primary provider session identifier (e.g., Twilio CallSid)
     * @param string|null $value Value to set for the providerSessionId property.
    */
    public function setProviderSessionId(?string $value): void {
        $this->providerSessionId = $value;
    }

}
