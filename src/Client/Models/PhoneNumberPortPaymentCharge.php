<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhoneNumberPortPaymentCharge implements AdditionalDataHolder, Parsable 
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
     * @var string|null $cardLabel "Visa ending 4242" for a card payment
    */
    private ?string $cardLabel = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var string|null $invoiceNumber The invoiceNumber property
    */
    private ?string $invoiceNumber = null;
    
    /**
     * @var PhoneNumberPortPaymentCharge_method|null $method The method property
    */
    private ?PhoneNumberPortPaymentCharge_method $method = null;
    
    /**
     * @var string|null $paidAt The paidAt property
    */
    private ?string $paidAt = null;
    
    /**
     * Instantiates a new PhoneNumberPortPaymentCharge and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumberPortPaymentCharge
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumberPortPaymentCharge {
        return new PhoneNumberPortPaymentCharge();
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
     * Gets the cardLabel property value. "Visa ending 4242" for a card payment
     * @return string|null
    */
    public function getCardLabel(): ?string {
        return $this->cardLabel;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amountMinor' => fn(ParseNode $n) => $o->setAmountMinor($n->getFloatValue()),
            'cardLabel' => fn(ParseNode $n) => $o->setCardLabel($n->getStringValue()),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'invoiceNumber' => fn(ParseNode $n) => $o->setInvoiceNumber($n->getStringValue()),
            'method' => fn(ParseNode $n) => $o->setMethod($n->getEnumValue(PhoneNumberPortPaymentCharge_method::class)),
            'paidAt' => fn(ParseNode $n) => $o->setPaidAt($n->getStringValue()),
        ];
    }

    /**
     * Gets the invoiceId property value. The invoiceId property
     * @return string|null
    */
    public function getInvoiceId(): ?string {
        return $this->invoiceId;
    }

    /**
     * Gets the invoiceNumber property value. The invoiceNumber property
     * @return string|null
    */
    public function getInvoiceNumber(): ?string {
        return $this->invoiceNumber;
    }

    /**
     * Gets the method property value. The method property
     * @return PhoneNumberPortPaymentCharge_method|null
    */
    public function getMethod(): ?PhoneNumberPortPaymentCharge_method {
        return $this->method;
    }

    /**
     * Gets the paidAt property value. The paidAt property
     * @return string|null
    */
    public function getPaidAt(): ?string {
        return $this->paidAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amountMinor', $this->getAmountMinor());
        $writer->writeStringValue('cardLabel', $this->getCardLabel());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeStringValue('invoiceNumber', $this->getInvoiceNumber());
        $writer->writeEnumValue('method', $this->getMethod());
        $writer->writeStringValue('paidAt', $this->getPaidAt());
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
     * Sets the cardLabel property value. "Visa ending 4242" for a card payment
     * @param string|null $value Value to set for the cardLabel property.
    */
    public function setCardLabel(?string $value): void {
        $this->cardLabel = $value;
    }

    /**
     * Sets the invoiceId property value. The invoiceId property
     * @param string|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?string $value): void {
        $this->invoiceId = $value;
    }

    /**
     * Sets the invoiceNumber property value. The invoiceNumber property
     * @param string|null $value Value to set for the invoiceNumber property.
    */
    public function setInvoiceNumber(?string $value): void {
        $this->invoiceNumber = $value;
    }

    /**
     * Sets the method property value. The method property
     * @param PhoneNumberPortPaymentCharge_method|null $value Value to set for the method property.
    */
    public function setMethod(?PhoneNumberPortPaymentCharge_method $value): void {
        $this->method = $value;
    }

    /**
     * Sets the paidAt property value. The paidAt property
     * @param string|null $value Value to set for the paidAt property.
    */
    public function setPaidAt(?string $value): void {
        $this->paidAt = $value;
    }

}
