<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DistributionSummaryDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $count Observations. The metric denominator.
    */
    private ?float $count = null;
    
    /**
     * @var float|null $maxMs The maxMs property
    */
    private ?float $maxMs = null;
    
    /**
     * @var float|null $meanMs The meanMs property
    */
    private ?float $meanMs = null;
    
    /**
     * @var float|null $p50Ms The p50Ms property
    */
    private ?float $p50Ms = null;
    
    /**
     * @var float|null $p90Ms The p90Ms property
    */
    private ?float $p90Ms = null;
    
    /**
     * @var float|null $p95Ms The p95Ms property
    */
    private ?float $p95Ms = null;
    
    /**
     * Instantiates a new DistributionSummaryDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DistributionSummaryDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DistributionSummaryDto {
        return new DistributionSummaryDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the count property value. Observations. The metric denominator.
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
            'count' => fn(ParseNode $n) => $o->setCount($n->getFloatValue()),
            'maxMs' => fn(ParseNode $n) => $o->setMaxMs($n->getFloatValue()),
            'meanMs' => fn(ParseNode $n) => $o->setMeanMs($n->getFloatValue()),
            'p50Ms' => fn(ParseNode $n) => $o->setP50Ms($n->getFloatValue()),
            'p90Ms' => fn(ParseNode $n) => $o->setP90Ms($n->getFloatValue()),
            'p95Ms' => fn(ParseNode $n) => $o->setP95Ms($n->getFloatValue()),
        ];
    }

    /**
     * Gets the maxMs property value. The maxMs property
     * @return float|null
    */
    public function getMaxMs(): ?float {
        return $this->maxMs;
    }

    /**
     * Gets the meanMs property value. The meanMs property
     * @return float|null
    */
    public function getMeanMs(): ?float {
        return $this->meanMs;
    }

    /**
     * Gets the p50Ms property value. The p50Ms property
     * @return float|null
    */
    public function getP50Ms(): ?float {
        return $this->p50Ms;
    }

    /**
     * Gets the p90Ms property value. The p90Ms property
     * @return float|null
    */
    public function getP90Ms(): ?float {
        return $this->p90Ms;
    }

    /**
     * Gets the p95Ms property value. The p95Ms property
     * @return float|null
    */
    public function getP95Ms(): ?float {
        return $this->p95Ms;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('count', $this->getCount());
        $writer->writeFloatValue('maxMs', $this->getMaxMs());
        $writer->writeFloatValue('meanMs', $this->getMeanMs());
        $writer->writeFloatValue('p50Ms', $this->getP50Ms());
        $writer->writeFloatValue('p90Ms', $this->getP90Ms());
        $writer->writeFloatValue('p95Ms', $this->getP95Ms());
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
     * Sets the count property value. Observations. The metric denominator.
     * @param float|null $value Value to set for the count property.
    */
    public function setCount(?float $value): void {
        $this->count = $value;
    }

    /**
     * Sets the maxMs property value. The maxMs property
     * @param float|null $value Value to set for the maxMs property.
    */
    public function setMaxMs(?float $value): void {
        $this->maxMs = $value;
    }

    /**
     * Sets the meanMs property value. The meanMs property
     * @param float|null $value Value to set for the meanMs property.
    */
    public function setMeanMs(?float $value): void {
        $this->meanMs = $value;
    }

    /**
     * Sets the p50Ms property value. The p50Ms property
     * @param float|null $value Value to set for the p50Ms property.
    */
    public function setP50Ms(?float $value): void {
        $this->p50Ms = $value;
    }

    /**
     * Sets the p90Ms property value. The p90Ms property
     * @param float|null $value Value to set for the p90Ms property.
    */
    public function setP90Ms(?float $value): void {
        $this->p90Ms = $value;
    }

    /**
     * Sets the p95Ms property value. The p95Ms property
     * @param float|null $value Value to set for the p95Ms property.
    */
    public function setP95Ms(?float $value): void {
        $this->p95Ms = $value;
    }

}
