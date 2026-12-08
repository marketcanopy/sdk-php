<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipFaxAllowance implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $inboundIncluded Pages included for received faxes only
    */
    private ?float $inboundIncluded = null;
    
    /**
     * @var float|null $outboundIncluded Pages included for sent faxes only
    */
    private ?float $outboundIncluded = null;
    
    /**
     * @var DateTime|null $periodEnd End of the billing period the allowance covers
    */
    private ?DateTime $periodEnd = null;
    
    /**
     * @var DateTime|null $periodStart Start of the billing period the allowance covers
    */
    private ?DateTime $periodStart = null;
    
    /**
     * @var float|null $sharedIncluded Pages included for either direction, drawn on by received and sent faxes alike
    */
    private ?float $sharedIncluded = null;
    
    /**
     * Instantiates a new VoipFaxAllowance and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipFaxAllowance
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipFaxAllowance {
        return new VoipFaxAllowance();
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
            'inboundIncluded' => fn(ParseNode $n) => $o->setInboundIncluded($n->getFloatValue()),
            'outboundIncluded' => fn(ParseNode $n) => $o->setOutboundIncluded($n->getFloatValue()),
            'periodEnd' => fn(ParseNode $n) => $o->setPeriodEnd($n->getDateTimeValue()),
            'periodStart' => fn(ParseNode $n) => $o->setPeriodStart($n->getDateTimeValue()),
            'sharedIncluded' => fn(ParseNode $n) => $o->setSharedIncluded($n->getFloatValue()),
        ];
    }

    /**
     * Gets the inboundIncluded property value. Pages included for received faxes only
     * @return float|null
    */
    public function getInboundIncluded(): ?float {
        return $this->inboundIncluded;
    }

    /**
     * Gets the outboundIncluded property value. Pages included for sent faxes only
     * @return float|null
    */
    public function getOutboundIncluded(): ?float {
        return $this->outboundIncluded;
    }

    /**
     * Gets the periodEnd property value. End of the billing period the allowance covers
     * @return DateTime|null
    */
    public function getPeriodEnd(): ?DateTime {
        return $this->periodEnd;
    }

    /**
     * Gets the periodStart property value. Start of the billing period the allowance covers
     * @return DateTime|null
    */
    public function getPeriodStart(): ?DateTime {
        return $this->periodStart;
    }

    /**
     * Gets the sharedIncluded property value. Pages included for either direction, drawn on by received and sent faxes alike
     * @return float|null
    */
    public function getSharedIncluded(): ?float {
        return $this->sharedIncluded;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('inboundIncluded', $this->getInboundIncluded());
        $writer->writeFloatValue('outboundIncluded', $this->getOutboundIncluded());
        $writer->writeDateTimeValue('periodEnd', $this->getPeriodEnd());
        $writer->writeDateTimeValue('periodStart', $this->getPeriodStart());
        $writer->writeFloatValue('sharedIncluded', $this->getSharedIncluded());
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
     * Sets the inboundIncluded property value. Pages included for received faxes only
     * @param float|null $value Value to set for the inboundIncluded property.
    */
    public function setInboundIncluded(?float $value): void {
        $this->inboundIncluded = $value;
    }

    /**
     * Sets the outboundIncluded property value. Pages included for sent faxes only
     * @param float|null $value Value to set for the outboundIncluded property.
    */
    public function setOutboundIncluded(?float $value): void {
        $this->outboundIncluded = $value;
    }

    /**
     * Sets the periodEnd property value. End of the billing period the allowance covers
     * @param DateTime|null $value Value to set for the periodEnd property.
    */
    public function setPeriodEnd(?DateTime $value): void {
        $this->periodEnd = $value;
    }

    /**
     * Sets the periodStart property value. Start of the billing period the allowance covers
     * @param DateTime|null $value Value to set for the periodStart property.
    */
    public function setPeriodStart(?DateTime $value): void {
        $this->periodStart = $value;
    }

    /**
     * Sets the sharedIncluded property value. Pages included for either direction, drawn on by received and sent faxes alike
     * @param float|null $value Value to set for the sharedIncluded property.
    */
    public function setSharedIncluded(?float $value): void {
        $this->sharedIncluded = $value;
    }

}
