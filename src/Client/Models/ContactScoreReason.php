<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ContactScoreReason implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $at The last time; activity reasons only
    */
    private ?DateTime $at = null;
    
    /**
     * @var float|null $count How many times the person did it; activity reasons only
    */
    private ?float $count = null;
    
    /**
     * @var LeadScoreReasonKind|null $kind The kind property
    */
    private ?LeadScoreReasonKind $kind = null;
    
    /**
     * @var float|null $points Points it is worth now, after halving
    */
    private ?float $points = null;
    
    /**
     * Instantiates a new ContactScoreReason and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactScoreReason
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactScoreReason {
        return new ContactScoreReason();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the at property value. The last time; activity reasons only
     * @return DateTime|null
    */
    public function getAt(): ?DateTime {
        return $this->at;
    }

    /**
     * Gets the count property value. How many times the person did it; activity reasons only
     * @return float|null
    */
    public function getCount(): ?float {
        return $this->count;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'at' => fn(ParseNode $n) => $o->setAt($n->getDateTimeValue()),
            'count' => fn(ParseNode $n) => $o->setCount($n->getFloatValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(LeadScoreReasonKind::class)),
            'points' => fn(ParseNode $n) => $o->setPoints($n->getFloatValue()),
        ];
    }

    /**
     * Gets the kind property value. The kind property
     * @return LeadScoreReasonKind|null
    */
    public function getKind(): ?LeadScoreReasonKind {
        return $this->kind;
    }

    /**
     * Gets the points property value. Points it is worth now, after halving
     * @return float|null
    */
    public function getPoints(): ?float {
        return $this->points;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('at', $this->getAt());
        $writer->writeFloatValue('count', $this->getCount());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeFloatValue('points', $this->getPoints());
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
     * Sets the at property value. The last time; activity reasons only
     * @param DateTime|null $value Value to set for the at property.
    */
    public function setAt(?DateTime $value): void {
        $this->at = $value;
    }

    /**
     * Sets the count property value. How many times the person did it; activity reasons only
     * @param float|null $value Value to set for the count property.
    */
    public function setCount(?float $value): void {
        $this->count = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param LeadScoreReasonKind|null $value Value to set for the kind property.
    */
    public function setKind(?LeadScoreReasonKind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the points property value. Points it is worth now, after halving
     * @param float|null $value Value to set for the points property.
    */
    public function setPoints(?float $value): void {
        $this->points = $value;
    }

}
