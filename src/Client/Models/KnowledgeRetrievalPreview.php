<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class KnowledgeRetrievalPreview implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $maxPerDocument Most chunks one document could contribute to this answer.
    */
    private ?float $maxPerDocument = null;
    
    /**
     * @var float|null $minScore Score floor applied, from this library configuration.
    */
    private ?float $minScore = null;
    
    /**
     * @var array<KnowledgeRetrievalResult>|null $results The results property
    */
    private ?array $results = null;
    
    /**
     * Instantiates a new KnowledgeRetrievalPreview and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return KnowledgeRetrievalPreview
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): KnowledgeRetrievalPreview {
        return new KnowledgeRetrievalPreview();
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
            'maxPerDocument' => fn(ParseNode $n) => $o->setMaxPerDocument($n->getFloatValue()),
            'minScore' => fn(ParseNode $n) => $o->setMinScore($n->getFloatValue()),
            'results' => fn(ParseNode $n) => $o->setResults($n->getCollectionOfObjectValues([KnowledgeRetrievalResult::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the maxPerDocument property value. Most chunks one document could contribute to this answer.
     * @return float|null
    */
    public function getMaxPerDocument(): ?float {
        return $this->maxPerDocument;
    }

    /**
     * Gets the minScore property value. Score floor applied, from this library configuration.
     * @return float|null
    */
    public function getMinScore(): ?float {
        return $this->minScore;
    }

    /**
     * Gets the results property value. The results property
     * @return array<KnowledgeRetrievalResult>|null
    */
    public function getResults(): ?array {
        return $this->results;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('maxPerDocument', $this->getMaxPerDocument());
        $writer->writeFloatValue('minScore', $this->getMinScore());
        $writer->writeCollectionOfObjectValues('results', $this->getResults());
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
     * Sets the maxPerDocument property value. Most chunks one document could contribute to this answer.
     * @param float|null $value Value to set for the maxPerDocument property.
    */
    public function setMaxPerDocument(?float $value): void {
        $this->maxPerDocument = $value;
    }

    /**
     * Sets the minScore property value. Score floor applied, from this library configuration.
     * @param float|null $value Value to set for the minScore property.
    */
    public function setMinScore(?float $value): void {
        $this->minScore = $value;
    }

    /**
     * Sets the results property value. The results property
     * @param array<KnowledgeRetrievalResult>|null $value Value to set for the results property.
    */
    public function setResults(?array $value): void {
        $this->results = $value;
    }

}
