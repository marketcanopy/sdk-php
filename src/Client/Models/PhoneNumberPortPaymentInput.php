<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhoneNumberPortPaymentInput implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $idempotencyKey Client-generated key, the same for every retry of one submit. A retry never charges twice.
    */
    private ?string $idempotencyKey = null;
    
    /**
     * @var PhoneNumberPortPaymentInput_method|null $method The method property
    */
    private ?PhoneNumberPortPaymentInput_method $method = null;
    
    /**
     * @var string|null $paymentMethodId card: the saved payment method id. Omit to charge the default card.
    */
    private ?string $paymentMethodId = null;
    
    /**
     * Instantiates a new PhoneNumberPortPaymentInput and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumberPortPaymentInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumberPortPaymentInput {
        return new PhoneNumberPortPaymentInput();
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
            'idempotencyKey' => fn(ParseNode $n) => $o->setIdempotencyKey($n->getStringValue()),
            'method' => fn(ParseNode $n) => $o->setMethod($n->getEnumValue(PhoneNumberPortPaymentInput_method::class)),
            'paymentMethodId' => fn(ParseNode $n) => $o->setPaymentMethodId($n->getStringValue()),
        ];
    }

    /**
     * Gets the idempotencyKey property value. Client-generated key, the same for every retry of one submit. A retry never charges twice.
     * @return string|null
    */
    public function getIdempotencyKey(): ?string {
        return $this->idempotencyKey;
    }

    /**
     * Gets the method property value. The method property
     * @return PhoneNumberPortPaymentInput_method|null
    */
    public function getMethod(): ?PhoneNumberPortPaymentInput_method {
        return $this->method;
    }

    /**
     * Gets the paymentMethodId property value. card: the saved payment method id. Omit to charge the default card.
     * @return string|null
    */
    public function getPaymentMethodId(): ?string {
        return $this->paymentMethodId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('idempotencyKey', $this->getIdempotencyKey());
        $writer->writeEnumValue('method', $this->getMethod());
        $writer->writeStringValue('paymentMethodId', $this->getPaymentMethodId());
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
     * Sets the idempotencyKey property value. Client-generated key, the same for every retry of one submit. A retry never charges twice.
     * @param string|null $value Value to set for the idempotencyKey property.
    */
    public function setIdempotencyKey(?string $value): void {
        $this->idempotencyKey = $value;
    }

    /**
     * Sets the method property value. The method property
     * @param PhoneNumberPortPaymentInput_method|null $value Value to set for the method property.
    */
    public function setMethod(?PhoneNumberPortPaymentInput_method $value): void {
        $this->method = $value;
    }

    /**
     * Sets the paymentMethodId property value. card: the saved payment method id. Omit to charge the default card.
     * @param string|null $value Value to set for the paymentMethodId property.
    */
    public function setPaymentMethodId(?string $value): void {
        $this->paymentMethodId = $value;
    }

}
