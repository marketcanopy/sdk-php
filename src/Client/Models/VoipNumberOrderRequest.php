<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipNumberOrderRequest implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $includedOnly Buy only numbers the plans include (ADR 0443). A number that does not qualify on the order-time re-quote is refused with `NUMBER_NOT_INCLUDED` and its reason instead of being charged to the wallet.
    */
    private ?bool $includedOnly = null;
    
    /**
     * @var array<VoipNumberOrderItem>|null $numbers The numbers property
    */
    private ?array $numbers = null;
    
    /**
     * @var VoipNumberOrderPaymentInput|null $payment Required when any number is not included in the plan: the account credit charged, before the carrier is asked, for the setup and first month. Refused with `PAYMENT_REQUIRED` when missing.
    */
    private ?VoipNumberOrderPaymentInput $payment = null;
    
    /**
     * @var string|null $provider Provider-catalog slug the numbers were searched from
    */
    private ?string $provider = null;
    
    /**
     * Instantiates a new VoipNumberOrderRequest and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setIncludedOnly(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipNumberOrderRequest
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipNumberOrderRequest {
        return new VoipNumberOrderRequest();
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
            'includedOnly' => fn(ParseNode $n) => $o->setIncludedOnly($n->getBooleanValue()),
            'numbers' => fn(ParseNode $n) => $o->setNumbers($n->getCollectionOfObjectValues([VoipNumberOrderItem::class, 'createFromDiscriminatorValue'])),
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([VoipNumberOrderPaymentInput::class, 'createFromDiscriminatorValue'])),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getStringValue()),
        ];
    }

    /**
     * Gets the includedOnly property value. Buy only numbers the plans include (ADR 0443). A number that does not qualify on the order-time re-quote is refused with `NUMBER_NOT_INCLUDED` and its reason instead of being charged to the wallet.
     * @return bool|null
    */
    public function getIncludedOnly(): ?bool {
        return $this->includedOnly;
    }

    /**
     * Gets the numbers property value. The numbers property
     * @return array<VoipNumberOrderItem>|null
    */
    public function getNumbers(): ?array {
        return $this->numbers;
    }

    /**
     * Gets the payment property value. Required when any number is not included in the plan: the account credit charged, before the carrier is asked, for the setup and first month. Refused with `PAYMENT_REQUIRED` when missing.
     * @return VoipNumberOrderPaymentInput|null
    */
    public function getPayment(): ?VoipNumberOrderPaymentInput {
        return $this->payment;
    }

    /**
     * Gets the provider property value. Provider-catalog slug the numbers were searched from
     * @return string|null
    */
    public function getProvider(): ?string {
        return $this->provider;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('includedOnly', $this->getIncludedOnly());
        $writer->writeCollectionOfObjectValues('numbers', $this->getNumbers());
        $writer->writeObjectValue('payment', $this->getPayment());
        $writer->writeStringValue('provider', $this->getProvider());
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
     * Sets the includedOnly property value. Buy only numbers the plans include (ADR 0443). A number that does not qualify on the order-time re-quote is refused with `NUMBER_NOT_INCLUDED` and its reason instead of being charged to the wallet.
     * @param bool|null $value Value to set for the includedOnly property.
    */
    public function setIncludedOnly(?bool $value): void {
        $this->includedOnly = $value;
    }

    /**
     * Sets the numbers property value. The numbers property
     * @param array<VoipNumberOrderItem>|null $value Value to set for the numbers property.
    */
    public function setNumbers(?array $value): void {
        $this->numbers = $value;
    }

    /**
     * Sets the payment property value. Required when any number is not included in the plan: the account credit charged, before the carrier is asked, for the setup and first month. Refused with `PAYMENT_REQUIRED` when missing.
     * @param VoipNumberOrderPaymentInput|null $value Value to set for the payment property.
    */
    public function setPayment(?VoipNumberOrderPaymentInput $value): void {
        $this->payment = $value;
    }

    /**
     * Sets the provider property value. Provider-catalog slug the numbers were searched from
     * @param string|null $value Value to set for the provider property.
    */
    public function setProvider(?string $value): void {
        $this->provider = $value;
    }

}
