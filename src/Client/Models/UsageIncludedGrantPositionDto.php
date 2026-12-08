<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UsageIncludedGrantPositionDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $allowanceKey The allowanceKey property
    */
    private ?string $allowanceKey = null;
    
    /**
     * @var IncludedUsageDisplay|null $display The display property
    */
    private ?IncludedUsageDisplay $display = null;
    
    /**
     * @var string|null $holderUserId The person on the seat; absent while it is unassigned and in a child brand report
    */
    private ?string $holderUserId = null;
    
    /**
     * @var float|null $seatSlot The seat this grant is, numbered from 0 (ADR 0615)
    */
    private ?float $seatSlot = null;
    
    /**
     * Instantiates a new UsageIncludedGrantPositionDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UsageIncludedGrantPositionDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UsageIncludedGrantPositionDto {
        return new UsageIncludedGrantPositionDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the allowanceKey property value. The allowanceKey property
     * @return string|null
    */
    public function getAllowanceKey(): ?string {
        return $this->allowanceKey;
    }

    /**
     * Gets the display property value. The display property
     * @return IncludedUsageDisplay|null
    */
    public function getDisplay(): ?IncludedUsageDisplay {
        return $this->display;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'allowanceKey' => fn(ParseNode $n) => $o->setAllowanceKey($n->getStringValue()),
            'display' => fn(ParseNode $n) => $o->setDisplay($n->getObjectValue([IncludedUsageDisplay::class, 'createFromDiscriminatorValue'])),
            'holderUserId' => fn(ParseNode $n) => $o->setHolderUserId($n->getStringValue()),
            'seatSlot' => fn(ParseNode $n) => $o->setSeatSlot($n->getFloatValue()),
        ];
    }

    /**
     * Gets the holderUserId property value. The person on the seat; absent while it is unassigned and in a child brand report
     * @return string|null
    */
    public function getHolderUserId(): ?string {
        return $this->holderUserId;
    }

    /**
     * Gets the seatSlot property value. The seat this grant is, numbered from 0 (ADR 0615)
     * @return float|null
    */
    public function getSeatSlot(): ?float {
        return $this->seatSlot;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('allowanceKey', $this->getAllowanceKey());
        $writer->writeObjectValue('display', $this->getDisplay());
        $writer->writeStringValue('holderUserId', $this->getHolderUserId());
        $writer->writeFloatValue('seatSlot', $this->getSeatSlot());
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
     * Sets the allowanceKey property value. The allowanceKey property
     * @param string|null $value Value to set for the allowanceKey property.
    */
    public function setAllowanceKey(?string $value): void {
        $this->allowanceKey = $value;
    }

    /**
     * Sets the display property value. The display property
     * @param IncludedUsageDisplay|null $value Value to set for the display property.
    */
    public function setDisplay(?IncludedUsageDisplay $value): void {
        $this->display = $value;
    }

    /**
     * Sets the holderUserId property value. The person on the seat; absent while it is unassigned and in a child brand report
     * @param string|null $value Value to set for the holderUserId property.
    */
    public function setHolderUserId(?string $value): void {
        $this->holderUserId = $value;
    }

    /**
     * Sets the seatSlot property value. The seat this grant is, numbered from 0 (ADR 0615)
     * @param float|null $value Value to set for the seatSlot property.
    */
    public function setSeatSlot(?float $value): void {
        $this->seatSlot = $value;
    }

}
