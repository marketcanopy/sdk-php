<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SchedulingBookingPayment implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $card The card on file, for a no-show fee
    */
    private ?string $card = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $discountCode The discountCode property
    */
    private ?string $discountCode = null;
    
    /**
     * @var float|null $due Still to pay
    */
    private ?float $due = null;
    
    /**
     * @var array<SchedulingBookingPaymentEntry>|null $entries The entries property
    */
    private ?array $entries = null;
    
    /**
     * @var string|null $method The method property
    */
    private ?string $method = null;
    
    /**
     * @var float|null $noShowFee What the visitor agreed may be charged for not showing up
    */
    private ?float $noShowFee = null;
    
    /**
     * @var float|null $paid The paid property
    */
    private ?float $paid = null;
    
    /**
     * @var float|null $price The price before a discount
    */
    private ?float $price = null;
    
    /**
     * @var float|null $refunded The refunded property
    */
    private ?float $refunded = null;
    
    /**
     * @var string|null $refundUntil A cancellation up to here gets its money back
    */
    private ?string $refundUntil = null;
    
    /**
     * @var SchedulingBookingPayment_state|null $state The state property
    */
    private ?SchedulingBookingPayment_state $state = null;
    
    /**
     * @var float|null $total The price after a discount
    */
    private ?float $total = null;
    
    /**
     * Instantiates a new SchedulingBookingPayment and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SchedulingBookingPayment
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SchedulingBookingPayment {
        return new SchedulingBookingPayment();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the card property value. The card on file, for a no-show fee
     * @return string|null
    */
    public function getCard(): ?string {
        return $this->card;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the discountCode property value. The discountCode property
     * @return string|null
    */
    public function getDiscountCode(): ?string {
        return $this->discountCode;
    }

    /**
     * Gets the due property value. Still to pay
     * @return float|null
    */
    public function getDue(): ?float {
        return $this->due;
    }

    /**
     * Gets the entries property value. The entries property
     * @return array<SchedulingBookingPaymentEntry>|null
    */
    public function getEntries(): ?array {
        return $this->entries;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'card' => fn(ParseNode $n) => $o->setCard($n->getStringValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'discountCode' => fn(ParseNode $n) => $o->setDiscountCode($n->getStringValue()),
            'due' => fn(ParseNode $n) => $o->setDue($n->getFloatValue()),
            'entries' => fn(ParseNode $n) => $o->setEntries($n->getCollectionOfObjectValues([SchedulingBookingPaymentEntry::class, 'createFromDiscriminatorValue'])),
            'method' => fn(ParseNode $n) => $o->setMethod($n->getStringValue()),
            'noShowFee' => fn(ParseNode $n) => $o->setNoShowFee($n->getFloatValue()),
            'paid' => fn(ParseNode $n) => $o->setPaid($n->getFloatValue()),
            'price' => fn(ParseNode $n) => $o->setPrice($n->getFloatValue()),
            'refunded' => fn(ParseNode $n) => $o->setRefunded($n->getFloatValue()),
            'refundUntil' => fn(ParseNode $n) => $o->setRefundUntil($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(SchedulingBookingPayment_state::class)),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getFloatValue()),
        ];
    }

    /**
     * Gets the method property value. The method property
     * @return string|null
    */
    public function getMethod(): ?string {
        return $this->method;
    }

    /**
     * Gets the noShowFee property value. What the visitor agreed may be charged for not showing up
     * @return float|null
    */
    public function getNoShowFee(): ?float {
        return $this->noShowFee;
    }

    /**
     * Gets the paid property value. The paid property
     * @return float|null
    */
    public function getPaid(): ?float {
        return $this->paid;
    }

    /**
     * Gets the price property value. The price before a discount
     * @return float|null
    */
    public function getPrice(): ?float {
        return $this->price;
    }

    /**
     * Gets the refunded property value. The refunded property
     * @return float|null
    */
    public function getRefunded(): ?float {
        return $this->refunded;
    }

    /**
     * Gets the refundUntil property value. A cancellation up to here gets its money back
     * @return string|null
    */
    public function getRefundUntil(): ?string {
        return $this->refundUntil;
    }

    /**
     * Gets the state property value. The state property
     * @return SchedulingBookingPayment_state|null
    */
    public function getState(): ?SchedulingBookingPayment_state {
        return $this->state;
    }

    /**
     * Gets the total property value. The price after a discount
     * @return float|null
    */
    public function getTotal(): ?float {
        return $this->total;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('card', $this->getCard());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('discountCode', $this->getDiscountCode());
        $writer->writeFloatValue('due', $this->getDue());
        $writer->writeCollectionOfObjectValues('entries', $this->getEntries());
        $writer->writeStringValue('method', $this->getMethod());
        $writer->writeFloatValue('noShowFee', $this->getNoShowFee());
        $writer->writeFloatValue('paid', $this->getPaid());
        $writer->writeFloatValue('price', $this->getPrice());
        $writer->writeFloatValue('refunded', $this->getRefunded());
        $writer->writeStringValue('refundUntil', $this->getRefundUntil());
        $writer->writeEnumValue('state', $this->getState());
        $writer->writeFloatValue('total', $this->getTotal());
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
     * Sets the card property value. The card on file, for a no-show fee
     * @param string|null $value Value to set for the card property.
    */
    public function setCard(?string $value): void {
        $this->card = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the discountCode property value. The discountCode property
     * @param string|null $value Value to set for the discountCode property.
    */
    public function setDiscountCode(?string $value): void {
        $this->discountCode = $value;
    }

    /**
     * Sets the due property value. Still to pay
     * @param float|null $value Value to set for the due property.
    */
    public function setDue(?float $value): void {
        $this->due = $value;
    }

    /**
     * Sets the entries property value. The entries property
     * @param array<SchedulingBookingPaymentEntry>|null $value Value to set for the entries property.
    */
    public function setEntries(?array $value): void {
        $this->entries = $value;
    }

    /**
     * Sets the method property value. The method property
     * @param string|null $value Value to set for the method property.
    */
    public function setMethod(?string $value): void {
        $this->method = $value;
    }

    /**
     * Sets the noShowFee property value. What the visitor agreed may be charged for not showing up
     * @param float|null $value Value to set for the noShowFee property.
    */
    public function setNoShowFee(?float $value): void {
        $this->noShowFee = $value;
    }

    /**
     * Sets the paid property value. The paid property
     * @param float|null $value Value to set for the paid property.
    */
    public function setPaid(?float $value): void {
        $this->paid = $value;
    }

    /**
     * Sets the price property value. The price before a discount
     * @param float|null $value Value to set for the price property.
    */
    public function setPrice(?float $value): void {
        $this->price = $value;
    }

    /**
     * Sets the refunded property value. The refunded property
     * @param float|null $value Value to set for the refunded property.
    */
    public function setRefunded(?float $value): void {
        $this->refunded = $value;
    }

    /**
     * Sets the refundUntil property value. A cancellation up to here gets its money back
     * @param string|null $value Value to set for the refundUntil property.
    */
    public function setRefundUntil(?string $value): void {
        $this->refundUntil = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param SchedulingBookingPayment_state|null $value Value to set for the state property.
    */
    public function setState(?SchedulingBookingPayment_state $value): void {
        $this->state = $value;
    }

    /**
     * Sets the total property value. The price after a discount
     * @param float|null $value Value to set for the total property.
    */
    public function setTotal(?float $value): void {
        $this->total = $value;
    }

}
