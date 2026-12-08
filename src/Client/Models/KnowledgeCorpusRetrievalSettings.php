<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class KnowledgeCorpusRetrievalSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $maxPerDocument The maxPerDocument property
    */
    private ?float $maxPerDocument = null;
    
    /**
     * @var float|null $minScore The minScore property
    */
    private ?float $minScore = null;
    
    /**
     * @var float|null $topK The topK property
    */
    private ?float $topK = null;
    
    /**
     * Instantiates a new KnowledgeCorpusRetrievalSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return KnowledgeCorpusRetrievalSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): KnowledgeCorpusRetrievalSettings {
        return new KnowledgeCorpusRetrievalSettings();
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
            'topK' => fn(ParseNode $n) => $o->setTopK($n->getFloatValue()),
        ];
    }

    /**
     * Gets the maxPerDocument property value. The maxPerDocument property
     * @return float|null
    */
    public function getMaxPerDocument(): ?float {
        return $this->maxPerDocument;
    }

    /**
     * Gets the minScore property value. The minScore property
     * @return float|null
    */
    public function getMinScore(): ?float {
        return $this->minScore;
    }

    /**
     * Gets the topK property value. The topK property
     * @return float|null
    */
    public function getTopK(): ?float {
        return $this->topK;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('maxPerDocument', $this->getMaxPerDocument());
        $writer->writeFloatValue('minScore', $this->getMinScore());
        $writer->writeFloatValue('topK', $this->getTopK());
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
     * Sets the maxPerDocument property value. The maxPerDocument property
     * @param float|null $value Value to set for the maxPerDocument property.
    */
    public function setMaxPerDocument(?float $value): void {
        $this->maxPerDocument = $value;
    }

    /**
     * Sets the minScore property value. The minScore property
     * @param float|null $value Value to set for the minScore property.
    */
    public function setMinScore(?float $value): void {
        $this->minScore = $value;
    }

    /**
     * Sets the topK property value. The topK property
     * @param float|null $value Value to set for the topK property.
    */
    public function setTopK(?float $value): void {
        $this->topK = $value;
    }

}
