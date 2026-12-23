<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SchedulingBookingPaymentEntry implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amount The amount property
    */
    private ?float $amount = null;
    
    /**
     * @var string|null $at The at property
    */
    private ?string $at = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var SchedulingBookingPaymentEntry_kind|null $kind The kind property
    */
    private ?SchedulingBookingPaymentEntry_kind $kind = null;
    
    /**
     * @var string|null $method The method property
    */
    private ?string $method = null;
    
    /**
     * @var float|null $refunded The refunded property
    */
    private ?float $refunded = null;
    
    /**
     * Instantiates a new SchedulingBookingPaymentEntry and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SchedulingBookingPaymentEntry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SchedulingBookingPaymentEntry {
        return new SchedulingBookingPaymentEntry();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount property value. The amount property
     * @return float|null
    */
    public function getAmount(): ?float {
        return $this->amount;
    }

    /**
     * Gets the at property value. The at property
     * @return string|null
    */
    public function getAt(): ?string {
        return $this->at;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'at' => fn(ParseNode $n) => $o->setAt($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(SchedulingBookingPaymentEntry_kind::class)),
            'method' => fn(ParseNode $n) => $o->setMethod($n->getStringValue()),
            'refunded' => fn(ParseNode $n) => $o->setRefunded($n->getFloatValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the kind property value. The kind property
     * @return SchedulingBookingPaymentEntry_kind|null
    */
    public function getKind(): ?SchedulingBookingPaymentEntry_kind {
        return $this->kind;
    }

    /**
     * Gets the method property value. The method property
     * @return string|null
    */
    public function getMethod(): ?string {
        return $this->method;
    }

    /**
     * Gets the refunded property value. The refunded property
     * @return float|null
    */
    public function getRefunded(): ?float {
        return $this->refunded;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeStringValue('at', $this->getAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('method', $this->getMethod());
        $writer->writeFloatValue('refunded', $this->getRefunded());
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
     * Sets the amount property value. The amount property
     * @param float|null $value Value to set for the amount property.
    */
    public function setAmount(?float $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the at property value. The at property
     * @param string|null $value Value to set for the at property.
    */
    public function setAt(?string $value): void {
        $this->at = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param SchedulingBookingPaymentEntry_kind|null $value Value to set for the kind property.
    */
    public function setKind(?SchedulingBookingPaymentEntry_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the method property value. The method property
     * @param string|null $value Value to set for the method property.
    */
    public function setMethod(?string $value): void {
        $this->method = $value;
    }

    /**
     * Sets the refunded property value. The refunded property
     * @param float|null $value Value to set for the refunded property.
    */
    public function setRefunded(?float $value): void {
        $this->refunded = $value;
    }

}
