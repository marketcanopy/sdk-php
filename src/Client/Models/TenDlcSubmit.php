<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TenDlcSubmit implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TenDlcPaymentInput|null $payment Required the first time a draft is submitted, unless it is a mock brand
    */
    private ?TenDlcPaymentInput $payment = null;
    
    /**
     * Instantiates a new TenDlcSubmit and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TenDlcSubmit
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TenDlcSubmit {
        return new TenDlcSubmit();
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
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([TenDlcPaymentInput::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the payment property value. Required the first time a draft is submitted, unless it is a mock brand
     * @return TenDlcPaymentInput|null
    */
    public function getPayment(): ?TenDlcPaymentInput {
        return $this->payment;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('payment', $this->getPayment());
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
     * Sets the payment property value. Required the first time a draft is submitted, unless it is a mock brand
     * @param TenDlcPaymentInput|null $value Value to set for the payment property.
    */
    public function setPayment(?TenDlcPaymentInput $value): void {
        $this->payment = $value;
    }

}
