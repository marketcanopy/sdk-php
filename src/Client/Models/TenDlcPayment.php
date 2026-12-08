<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TenDlcPayment implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amountCents The amountCents property
    */
    private ?float $amountCents = null;
    
    /**
     * @var string|null $cardLabel "Visa ending 4242" for a card payment
    */
    private ?string $cardLabel = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $invoiceId The paid invoice issued for the fee
    */
    private ?string $invoiceId = null;
    
    /**
     * @var string|null $invoiceNumber The invoiceNumber property
    */
    private ?string $invoiceNumber = null;
    
    /**
     * @var TenDlcPayment_method|null $method The method property
    */
    private ?TenDlcPayment_method $method = null;
    
    /**
     * @var string|null $paidAt The paidAt property
    */
    private ?string $paidAt = null;
    
    /**
     * Instantiates a new TenDlcPayment and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TenDlcPayment
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TenDlcPayment {
        return new TenDlcPayment();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amountCents property value. The amountCents property
     * @return float|null
    */
    public function getAmountCents(): ?float {
        return $this->amountCents;
    }

    /**
     * Gets the cardLabel property value. "Visa ending 4242" for a card payment
     * @return string|null
    */
    public function getCardLabel(): ?string {
        return $this->cardLabel;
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
            'amountCents' => fn(ParseNode $n) => $o->setAmountCents($n->getFloatValue()),
            'cardLabel' => fn(ParseNode $n) => $o->setCardLabel($n->getStringValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'invoiceNumber' => fn(ParseNode $n) => $o->setInvoiceNumber($n->getStringValue()),
            'method' => fn(ParseNode $n) => $o->setMethod($n->getEnumValue(TenDlcPayment_method::class)),
            'paidAt' => fn(ParseNode $n) => $o->setPaidAt($n->getStringValue()),
        ];
    }

    /**
     * Gets the invoiceId property value. The paid invoice issued for the fee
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
     * @return TenDlcPayment_method|null
    */
    public function getMethod(): ?TenDlcPayment_method {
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
        $writer->writeFloatValue('amountCents', $this->getAmountCents());
        $writer->writeStringValue('cardLabel', $this->getCardLabel());
        $writer->writeStringValue('currency', $this->getCurrency());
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
     * Sets the amountCents property value. The amountCents property
     * @param float|null $value Value to set for the amountCents property.
    */
    public function setAmountCents(?float $value): void {
        $this->amountCents = $value;
    }

    /**
     * Sets the cardLabel property value. "Visa ending 4242" for a card payment
     * @param string|null $value Value to set for the cardLabel property.
    */
    public function setCardLabel(?string $value): void {
        $this->cardLabel = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the invoiceId property value. The paid invoice issued for the fee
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
     * @param TenDlcPayment_method|null $value Value to set for the method property.
    */
    public function setMethod(?TenDlcPayment_method $value): void {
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
