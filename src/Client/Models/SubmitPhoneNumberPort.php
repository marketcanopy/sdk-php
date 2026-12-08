<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SubmitPhoneNumberPort implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PhoneNumberPortAuthorizationInput|null $authorization The customer’s authorization to port; required unless the port already carries one
    */
    private ?PhoneNumberPortAuthorizationInput $authorization = null;
    
    /**
     * @var PhoneNumberPortPaymentInput|null $payment Required when a charge is due: the total for a draft or failed port, the balance after a change
    */
    private ?PhoneNumberPortPaymentInput $payment = null;
    
    /**
     * Instantiates a new SubmitPhoneNumberPort and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SubmitPhoneNumberPort
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SubmitPhoneNumberPort {
        return new SubmitPhoneNumberPort();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the authorization property value. The customer’s authorization to port; required unless the port already carries one
     * @return PhoneNumberPortAuthorizationInput|null
    */
    public function getAuthorization(): ?PhoneNumberPortAuthorizationInput {
        return $this->authorization;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'authorization' => fn(ParseNode $n) => $o->setAuthorization($n->getObjectValue([PhoneNumberPortAuthorizationInput::class, 'createFromDiscriminatorValue'])),
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([PhoneNumberPortPaymentInput::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the payment property value. Required when a charge is due: the total for a draft or failed port, the balance after a change
     * @return PhoneNumberPortPaymentInput|null
    */
    public function getPayment(): ?PhoneNumberPortPaymentInput {
        return $this->payment;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('authorization', $this->getAuthorization());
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
     * Sets the authorization property value. The customer’s authorization to port; required unless the port already carries one
     * @param PhoneNumberPortAuthorizationInput|null $value Value to set for the authorization property.
    */
    public function setAuthorization(?PhoneNumberPortAuthorizationInput $value): void {
        $this->authorization = $value;
    }

    /**
     * Sets the payment property value. Required when a charge is due: the total for a draft or failed port, the balance after a change
     * @param PhoneNumberPortPaymentInput|null $value Value to set for the payment property.
    */
    public function setPayment(?PhoneNumberPortPaymentInput $value): void {
        $this->payment = $value;
    }

}
