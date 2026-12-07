<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class BlogQueryPerformance implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $clicks The clicks property
    */
    private ?float $clicks = null;
    
    /**
     * @var float|null $ctr clicks / impressions; 0 with no impressions
    */
    private ?float $ctr = null;
    
    /**
     * @var float|null $impressions The impressions property
    */
    private ?float $impressions = null;
    
    /**
     * @var float|null $position Impression-weighted average position; null with no impressions
    */
    private ?float $position = null;
    
    /**
     * @var BlogSearchMetrics|null $previous The previous property
    */
    private ?BlogSearchMetrics $previous = null;
    
    /**
     * @var string|null $query The query property
    */
    private ?string $query = null;
    
    /**
     * Instantiates a new BlogQueryPerformance and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BlogQueryPerformance
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BlogQueryPerformance {
        return new BlogQueryPerformance();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the clicks property value. The clicks property
     * @return float|null
    */
    public function getClicks(): ?float {
        return $this->clicks;
    }

    /**
     * Gets the ctr property value. clicks / impressions; 0 with no impressions
     * @return float|null
    */
    public function getCtr(): ?float {
        return $this->ctr;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'clicks' => fn(ParseNode $n) => $o->setClicks($n->getFloatValue()),
            'ctr' => fn(ParseNode $n) => $o->setCtr($n->getFloatValue()),
            'impressions' => fn(ParseNode $n) => $o->setImpressions($n->getFloatValue()),
            'position' => fn(ParseNode $n) => $o->setPosition($n->getFloatValue()),
            'previous' => fn(ParseNode $n) => $o->setPrevious($n->getObjectValue([BlogSearchMetrics::class, 'createFromDiscriminatorValue'])),
            'query' => fn(ParseNode $n) => $o->setQuery($n->getStringValue()),
        ];
    }

    /**
     * Gets the impressions property value. The impressions property
     * @return float|null
    */
    public function getImpressions(): ?float {
        return $this->impressions;
    }

    /**
     * Gets the position property value. Impression-weighted average position; null with no impressions
     * @return float|null
    */
    public function getPosition(): ?float {
        return $this->position;
    }

    /**
     * Gets the previous property value. The previous property
     * @return BlogSearchMetrics|null
    */
    public function getPrevious(): ?BlogSearchMetrics {
        return $this->previous;
    }

    /**
     * Gets the query property value. The query property
     * @return string|null
    */
    public function getQuery(): ?string {
        return $this->query;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('clicks', $this->getClicks());
        $writer->writeFloatValue('ctr', $this->getCtr());
        $writer->writeFloatValue('impressions', $this->getImpressions());
        $writer->writeFloatValue('position', $this->getPosition());
        $writer->writeObjectValue('previous', $this->getPrevious());
        $writer->writeStringValue('query', $this->getQuery());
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
     * Sets the clicks property value. The clicks property
     * @param float|null $value Value to set for the clicks property.
    */
    public function setClicks(?float $value): void {
        $this->clicks = $value;
    }

    /**
     * Sets the ctr property value. clicks / impressions; 0 with no impressions
     * @param float|null $value Value to set for the ctr property.
    */
    public function setCtr(?float $value): void {
        $this->ctr = $value;
    }

    /**
     * Sets the impressions property value. The impressions property
     * @param float|null $value Value to set for the impressions property.
    */
    public function setImpressions(?float $value): void {
        $this->impressions = $value;
    }

    /**
     * Sets the position property value. Impression-weighted average position; null with no impressions
     * @param float|null $value Value to set for the position property.
    */
    public function setPosition(?float $value): void {
        $this->position = $value;
    }

    /**
     * Sets the previous property value. The previous property
     * @param BlogSearchMetrics|null $value Value to set for the previous property.
    */
    public function setPrevious(?BlogSearchMetrics $value): void {
        $this->previous = $value;
    }

    /**
     * Sets the query property value. The query property
     * @param string|null $value Value to set for the query property.
    */
    public function setQuery(?string $value): void {
        $this->query = $value;
    }

}
