<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ErrorEnvelopeBody implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $code Machine-readable error code. Examples include generic HTTP-style codes and domain-specific codes such as QUOTE_VOIDED, QUOTE_EXPIRED, QUOTE_ALREADY_BOUND, QUOTE_NOT_PURCHASABLE, and INVALID_QUOTE_STATUS_TRANSITION.
    */
    private ?string $code = null;
    
    /**
     * @var ErrorEnvelopeBody_details|null $details Optional structured error details (validation errors, field errors, etc.)
    */
    private ?ErrorEnvelopeBody_details $details = null;
    
    /**
     * @var string|null $message The message property
    */
    private ?string $message = null;
    
    /**
     * @var string|null $stack Stack trace is only included in development at runtime.
    */
    private ?string $stack = null;
    
    /**
     * Instantiates a new ErrorEnvelopeBody and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ErrorEnvelopeBody
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ErrorEnvelopeBody {
        return new ErrorEnvelopeBody();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the code property value. Machine-readable error code. Examples include generic HTTP-style codes and domain-specific codes such as QUOTE_VOIDED, QUOTE_EXPIRED, QUOTE_ALREADY_BOUND, QUOTE_NOT_PURCHASABLE, and INVALID_QUOTE_STATUS_TRANSITION.
     * @return string|null
    */
    public function getCode(): ?string {
        return $this->code;
    }

    /**
     * Gets the details property value. Optional structured error details (validation errors, field errors, etc.)
     * @return ErrorEnvelopeBody_details|null
    */
    public function getDetails(): ?ErrorEnvelopeBody_details {
        return $this->details;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'code' => fn(ParseNode $n) => $o->setCode($n->getStringValue()),
            'details' => fn(ParseNode $n) => $o->setDetails($n->getObjectValue([ErrorEnvelopeBody_details::class, 'createFromDiscriminatorValue'])),
            'message' => fn(ParseNode $n) => $o->setMessage($n->getStringValue()),
            'stack' => fn(ParseNode $n) => $o->setStack($n->getStringValue()),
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
     * Gets the stack property value. Stack trace is only included in development at runtime.
     * @return string|null
    */
    public function getStack(): ?string {
        return $this->stack;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('code', $this->getCode());
        $writer->writeObjectValue('details', $this->getDetails());
        $writer->writeStringValue('message', $this->getMessage());
        $writer->writeStringValue('stack', $this->getStack());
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
     * Sets the code property value. Machine-readable error code. Examples include generic HTTP-style codes and domain-specific codes such as QUOTE_VOIDED, QUOTE_EXPIRED, QUOTE_ALREADY_BOUND, QUOTE_NOT_PURCHASABLE, and INVALID_QUOTE_STATUS_TRANSITION.
     * @param string|null $value Value to set for the code property.
    */
    public function setCode(?string $value): void {
        $this->code = $value;
    }

    /**
     * Sets the details property value. Optional structured error details (validation errors, field errors, etc.)
     * @param ErrorEnvelopeBody_details|null $value Value to set for the details property.
    */
    public function setDetails(?ErrorEnvelopeBody_details $value): void {
        $this->details = $value;
    }

    /**
     * Sets the message property value. The message property
     * @param string|null $value Value to set for the message property.
    */
    public function setMessage(?string $value): void {
        $this->message = $value;
    }

    /**
     * Sets the stack property value. Stack trace is only included in development at runtime.
     * @param string|null $value Value to set for the stack property.
    */
    public function setStack(?string $value): void {
        $this->stack = $value;
    }

}
