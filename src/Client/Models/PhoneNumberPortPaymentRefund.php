<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhoneNumberPortPaymentRefund implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amountMinor The amountMinor property
    */
    private ?float $amountMinor = null;
    
    /**
     * @var string|null $e164 The e164 property
    */
    private ?string $e164 = null;
    
    /**
     * @var PhoneNumberPortPaymentRefund_method|null $method The method property
    */
    private ?PhoneNumberPortPaymentRefund_method $method = null;
    
    /**
     * @var string|null $reason The reason property
    */
    private ?string $reason = null;
    
    /**
     * @var string|null $refundedAt The refundedAt property
    */
    private ?string $refundedAt = null;
    
    /**
     * Instantiates a new PhoneNumberPortPaymentRefund and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumberPortPaymentRefund
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumberPortPaymentRefund {
        return new PhoneNumberPortPaymentRefund();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amountMinor property value. The amountMinor property
     * @return float|null
    */
    public function getAmountMinor(): ?float {
        return $this->amountMinor;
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
            'amountMinor' => fn(ParseNode $n) => $o->setAmountMinor($n->getFloatValue()),
            'e164' => fn(ParseNode $n) => $o->setE164($n->getStringValue()),
            'method' => fn(ParseNode $n) => $o->setMethod($n->getEnumValue(PhoneNumberPortPaymentRefund_method::class)),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
            'refundedAt' => fn(ParseNode $n) => $o->setRefundedAt($n->getStringValue()),
        ];
    }

    /**
     * Gets the method property value. The method property
     * @return PhoneNumberPortPaymentRefund_method|null
    */
    public function getMethod(): ?PhoneNumberPortPaymentRefund_method {
        return $this->method;
    }

    /**
     * Gets the reason property value. The reason property
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Gets the refundedAt property value. The refundedAt property
     * @return string|null
    */
    public function getRefundedAt(): ?string {
        return $this->refundedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amountMinor', $this->getAmountMinor());
        $writer->writeStringValue('e164', $this->getE164());
        $writer->writeEnumValue('method', $this->getMethod());
        $writer->writeStringValue('reason', $this->getReason());
        $writer->writeStringValue('refundedAt', $this->getRefundedAt());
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
     * Sets the amountMinor property value. The amountMinor property
     * @param float|null $value Value to set for the amountMinor property.
    */
    public function setAmountMinor(?float $value): void {
        $this->amountMinor = $value;
    }

    /**
     * Sets the e164 property value. The e164 property
     * @param string|null $value Value to set for the e164 property.
    */
    public function setE164(?string $value): void {
        $this->e164 = $value;
    }

    /**
     * Sets the method property value. The method property
     * @param PhoneNumberPortPaymentRefund_method|null $value Value to set for the method property.
    */
    public function setMethod(?PhoneNumberPortPaymentRefund_method $value): void {
        $this->method = $value;
    }

    /**
     * Sets the reason property value. The reason property
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the refundedAt property value. The refundedAt property
     * @param string|null $value Value to set for the refundedAt property.
    */
    public function setRefundedAt(?string $value): void {
        $this->refundedAt = $value;
    }

}
