<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhoneNumberPortPayment implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amountMinor Everything charged, before refunds, in minor units
    */
    private ?float $amountMinor = null;
    
    /**
     * @var string|null $cardLabel The cardLabel property
    */
    private ?string $cardLabel = null;
    
    /**
     * @var array<PhoneNumberPortPaymentCharge>|null $charges The charges property
    */
    private ?array $charges = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $invoiceId The invoiceId property
    */
    private ?string $invoiceId = null;
    
    /**
     * @var string|null $invoiceNumber The invoiceNumber property
    */
    private ?string $invoiceNumber = null;
    
    /**
     * @var PhoneNumberPortPayment_method|null $method The method property
    */
    private ?PhoneNumberPortPayment_method $method = null;
    
    /**
     * @var string|null $paidAt The paidAt property
    */
    private ?string $paidAt = null;
    
    /**
     * @var float|null $refundedMinor Everything refunded, in minor units
    */
    private ?float $refundedMinor = null;
    
    /**
     * @var array<PhoneNumberPortPaymentRefund>|null $refunds The refunds property
    */
    private ?array $refunds = null;
    
    /**
     * Instantiates a new PhoneNumberPortPayment and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumberPortPayment
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumberPortPayment {
        return new PhoneNumberPortPayment();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amountMinor property value. Everything charged, before refunds, in minor units
     * @return float|null
    */
    public function getAmountMinor(): ?float {
        return $this->amountMinor;
    }

    /**
     * Gets the cardLabel property value. The cardLabel property
     * @return string|null
    */
    public function getCardLabel(): ?string {
        return $this->cardLabel;
    }

    /**
     * Gets the charges property value. The charges property
     * @return array<PhoneNumberPortPaymentCharge>|null
    */
    public function getCharges(): ?array {
        return $this->charges;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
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
            'charges' => fn(ParseNode $n) => $o->setCharges($n->getCollectionOfObjectValues([PhoneNumberPortPaymentCharge::class, 'createFromDiscriminatorValue'])),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'invoiceNumber' => fn(ParseNode $n) => $o->setInvoiceNumber($n->getStringValue()),
            'method' => fn(ParseNode $n) => $o->setMethod($n->getEnumValue(PhoneNumberPortPayment_method::class)),
            'paidAt' => fn(ParseNode $n) => $o->setPaidAt($n->getStringValue()),
            'refundedMinor' => fn(ParseNode $n) => $o->setRefundedMinor($n->getFloatValue()),
            'refunds' => fn(ParseNode $n) => $o->setRefunds($n->getCollectionOfObjectValues([PhoneNumberPortPaymentRefund::class, 'createFromDiscriminatorValue'])),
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
     * @return PhoneNumberPortPayment_method|null
    */
    public function getMethod(): ?PhoneNumberPortPayment_method {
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
     * Gets the refundedMinor property value. Everything refunded, in minor units
     * @return float|null
    */
    public function getRefundedMinor(): ?float {
        return $this->refundedMinor;
    }

    /**
     * Gets the refunds property value. The refunds property
     * @return array<PhoneNumberPortPaymentRefund>|null
    */
    public function getRefunds(): ?array {
        return $this->refunds;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amountMinor', $this->getAmountMinor());
        $writer->writeStringValue('cardLabel', $this->getCardLabel());
        $writer->writeCollectionOfObjectValues('charges', $this->getCharges());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeStringValue('invoiceNumber', $this->getInvoiceNumber());
        $writer->writeEnumValue('method', $this->getMethod());
        $writer->writeStringValue('paidAt', $this->getPaidAt());
        $writer->writeFloatValue('refundedMinor', $this->getRefundedMinor());
        $writer->writeCollectionOfObjectValues('refunds', $this->getRefunds());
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
     * Sets the amountMinor property value. Everything charged, before refunds, in minor units
     * @param float|null $value Value to set for the amountMinor property.
    */
    public function setAmountMinor(?float $value): void {
        $this->amountMinor = $value;
    }

    /**
     * Sets the cardLabel property value. The cardLabel property
     * @param string|null $value Value to set for the cardLabel property.
    */
    public function setCardLabel(?string $value): void {
        $this->cardLabel = $value;
    }

    /**
     * Sets the charges property value. The charges property
     * @param array<PhoneNumberPortPaymentCharge>|null $value Value to set for the charges property.
    */
    public function setCharges(?array $value): void {
        $this->charges = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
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
     * @param PhoneNumberPortPayment_method|null $value Value to set for the method property.
    */
    public function setMethod(?PhoneNumberPortPayment_method $value): void {
        $this->method = $value;
    }

    /**
     * Sets the paidAt property value. The paidAt property
     * @param string|null $value Value to set for the paidAt property.
    */
    public function setPaidAt(?string $value): void {
        $this->paidAt = $value;
    }

    /**
     * Sets the refundedMinor property value. Everything refunded, in minor units
     * @param float|null $value Value to set for the refundedMinor property.
    */
    public function setRefundedMinor(?float $value): void {
        $this->refundedMinor = $value;
    }

    /**
     * Sets the refunds property value. The refunds property
     * @param array<PhoneNumberPortPaymentRefund>|null $value Value to set for the refunds property.
    */
    public function setRefunds(?array $value): void {
        $this->refunds = $value;
    }

}
