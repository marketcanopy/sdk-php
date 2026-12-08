<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipNumberOrderResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $balanceAfter Prepaid account credit after the purchase
    */
    private ?float $balanceAfter = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $invoiceId The paid invoice issued for the numbers charged; absent when the plan paid for every number
    */
    private ?string $invoiceId = null;
    
    /**
     * @var string|null $invoiceNumber The invoiceNumber property
    */
    private ?string $invoiceNumber = null;
    
    /**
     * @var array<VoipNumberOrderResult>|null $orders The orders property
    */
    private ?array $orders = null;
    
    /**
     * @var float|null $totalCharged Total charged to account credit for this purchase, after refunds
    */
    private ?float $totalCharged = null;
    
    /**
     * Instantiates a new VoipNumberOrderResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipNumberOrderResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipNumberOrderResponse {
        return new VoipNumberOrderResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the balanceAfter property value. Prepaid account credit after the purchase
     * @return float|null
    */
    public function getBalanceAfter(): ?float {
        return $this->balanceAfter;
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
            'balanceAfter' => fn(ParseNode $n) => $o->setBalanceAfter($n->getFloatValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'invoiceNumber' => fn(ParseNode $n) => $o->setInvoiceNumber($n->getStringValue()),
            'orders' => fn(ParseNode $n) => $o->setOrders($n->getCollectionOfObjectValues([VoipNumberOrderResult::class, 'createFromDiscriminatorValue'])),
            'totalCharged' => fn(ParseNode $n) => $o->setTotalCharged($n->getFloatValue()),
        ];
    }

    /**
     * Gets the invoiceId property value. The paid invoice issued for the numbers charged; absent when the plan paid for every number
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
     * Gets the orders property value. The orders property
     * @return array<VoipNumberOrderResult>|null
    */
    public function getOrders(): ?array {
        return $this->orders;
    }

    /**
     * Gets the totalCharged property value. Total charged to account credit for this purchase, after refunds
     * @return float|null
    */
    public function getTotalCharged(): ?float {
        return $this->totalCharged;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('balanceAfter', $this->getBalanceAfter());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeStringValue('invoiceNumber', $this->getInvoiceNumber());
        $writer->writeCollectionOfObjectValues('orders', $this->getOrders());
        $writer->writeFloatValue('totalCharged', $this->getTotalCharged());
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
     * Sets the balanceAfter property value. Prepaid account credit after the purchase
     * @param float|null $value Value to set for the balanceAfter property.
    */
    public function setBalanceAfter(?float $value): void {
        $this->balanceAfter = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the invoiceId property value. The paid invoice issued for the numbers charged; absent when the plan paid for every number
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
     * Sets the orders property value. The orders property
     * @param array<VoipNumberOrderResult>|null $value Value to set for the orders property.
    */
    public function setOrders(?array $value): void {
        $this->orders = $value;
    }

    /**
     * Sets the totalCharged property value. Total charged to account credit for this purchase, after refunds
     * @param float|null $value Value to set for the totalCharged property.
    */
    public function setTotalCharged(?float $value): void {
        $this->totalCharged = $value;
    }

}
