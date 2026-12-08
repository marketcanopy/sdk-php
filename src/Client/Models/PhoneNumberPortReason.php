<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhoneNumberPortReason implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PhoneNumberPortReason_code|null $code The code property
    */
    private ?PhoneNumberPortReason_code $code = null;
    
    /**
     * @var string|null $message The message property
    */
    private ?string $message = null;
    
    /**
     * @var string|null $providerCode The carrier’s own code
    */
    private ?string $providerCode = null;
    
    /**
     * Instantiates a new PhoneNumberPortReason and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumberPortReason
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumberPortReason {
        return new PhoneNumberPortReason();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the code property value. The code property
     * @return PhoneNumberPortReason_code|null
    */
    public function getCode(): ?PhoneNumberPortReason_code {
        return $this->code;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'code' => fn(ParseNode $n) => $o->setCode($n->getEnumValue(PhoneNumberPortReason_code::class)),
            'message' => fn(ParseNode $n) => $o->setMessage($n->getStringValue()),
            'providerCode' => fn(ParseNode $n) => $o->setProviderCode($n->getStringValue()),
        ];
    }

    /**
     * Gets the message property value. The message property
     * @return string|null
    */
    public function getMessage(): ?string {
        return $this->message;
    }

    /**
     * Gets the providerCode property value. The carrier’s own code
     * @return string|null
    */
    public function getProviderCode(): ?string {
        return $this->providerCode;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('code', $this->getCode());
        $writer->writeStringValue('message', $this->getMessage());
        $writer->writeStringValue('providerCode', $this->getProviderCode());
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
     * Sets the code property value. The code property
     * @param PhoneNumberPortReason_code|null $value Value to set for the code property.
    */
    public function setCode(?PhoneNumberPortReason_code $value): void {
        $this->code = $value;
    }

    /**
     * Sets the message property value. The message property
     * @param string|null $value Value to set for the message property.
    */
    public function setMessage(?string $value): void {
        $this->message = $value;
    }

    /**
     * Sets the providerCode property value. The carrier’s own code
     * @param string|null $value Value to set for the providerCode property.
    */
    public function setProviderCode(?string $value): void {
        $this->providerCode = $value;
    }

}
