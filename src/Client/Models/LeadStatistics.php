<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class LeadStatistics implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $avgTimeToQuote Average time to quote (days)
    */
    private ?float $avgTimeToQuote = null;
    
    /**
     * @var LeadStatistics_byChannel|null $byChannel Counts keyed by channel
    */
    private ?LeadStatistics_byChannel $byChannel = null;
    
    /**
     * @var LeadStatistics_byStageId|null $byStageId Counts keyed by lead stageId
    */
    private ?LeadStatistics_byStageId $byStageId = null;
    
    /**
     * @var float|null $conversionRate Conversion rate (percentage)
    */
    private ?float $conversionRate = null;
    
    /**
     * @var float|null $total The total property
    */
    private ?float $total = null;
    
    /**
     * Instantiates a new LeadStatistics and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return LeadStatistics
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): LeadStatistics {
        return new LeadStatistics();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the avgTimeToQuote property value. Average time to quote (days)
     * @return float|null
    */
    public function getAvgTimeToQuote(): ?float {
        return $this->avgTimeToQuote;
    }

    /**
     * Gets the byChannel property value. Counts keyed by channel
     * @return LeadStatistics_byChannel|null
    */
    public function getByChannel(): ?LeadStatistics_byChannel {
        return $this->byChannel;
    }

    /**
     * Gets the byStageId property value. Counts keyed by lead stageId
     * @return LeadStatistics_byStageId|null
    */
    public function getByStageId(): ?LeadStatistics_byStageId {
        return $this->byStageId;
    }

    /**
     * Gets the conversionRate property value. Conversion rate (percentage)
     * @return float|null
    */
    public function getConversionRate(): ?float {
        return $this->conversionRate;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'avgTimeToQuote' => fn(ParseNode $n) => $o->setAvgTimeToQuote($n->getFloatValue()),
            'byChannel' => fn(ParseNode $n) => $o->setByChannel($n->getObjectValue([LeadStatistics_byChannel::class, 'createFromDiscriminatorValue'])),
            'byStageId' => fn(ParseNode $n) => $o->setByStageId($n->getObjectValue([LeadStatistics_byStageId::class, 'createFromDiscriminatorValue'])),
            'conversionRate' => fn(ParseNode $n) => $o->setConversionRate($n->getFloatValue()),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getFloatValue()),
        ];
    }

    /**
     * Gets the total property value. The total property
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
        $writer->writeFloatValue('avgTimeToQuote', $this->getAvgTimeToQuote());
        $writer->writeObjectValue('byChannel', $this->getByChannel());
        $writer->writeObjectValue('byStageId', $this->getByStageId());
        $writer->writeFloatValue('conversionRate', $this->getConversionRate());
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
     * Sets the avgTimeToQuote property value. Average time to quote (days)
     * @param float|null $value Value to set for the avgTimeToQuote property.
    */
    public function setAvgTimeToQuote(?float $value): void {
        $this->avgTimeToQuote = $value;
    }

    /**
     * Sets the byChannel property value. Counts keyed by channel
     * @param LeadStatistics_byChannel|null $value Value to set for the byChannel property.
    */
    public function setByChannel(?LeadStatistics_byChannel $value): void {
        $this->byChannel = $value;
    }

    /**
     * Sets the byStageId property value. Counts keyed by lead stageId
     * @param LeadStatistics_byStageId|null $value Value to set for the byStageId property.
    */
    public function setByStageId(?LeadStatistics_byStageId $value): void {
        $this->byStageId = $value;
    }

    /**
     * Sets the conversionRate property value. Conversion rate (percentage)
     * @param float|null $value Value to set for the conversionRate property.
    */
    public function setConversionRate(?float $value): void {
        $this->conversionRate = $value;
    }

    /**
     * Sets the total property value. The total property
     * @param float|null $value Value to set for the total property.
    */
    public function setTotal(?float $value): void {
        $this->total = $value;
    }

}
