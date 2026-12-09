<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class KnowledgeCorpusWebsiteSync implements AdditionalDataHolder, Parsable 
{
    /**
     * @var float|null $added The added property
    */
    private ?float $added = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $error The error property
    */
    private ?string $error = null;
    
    /**
     * @var float|null $failed The failed property
    */
    private ?float $failed = null;
    
    /**
     * @var DateTime|null $finishedAt Absent while the sync runs.
    */
    private ?DateTime $finishedAt = null;
    
    /**
     * @var float|null $pagesRead The pagesRead property
    */
    private ?float $pagesRead = null;
    
    /**
     * @var float|null $removed The removed property
    */
    private ?float $removed = null;
    
    /**
     * @var DateTime|null $startedAt The startedAt property
    */
    private ?DateTime $startedAt = null;
    
    /**
     * @var float|null $unchanged The unchanged property
    */
    private ?float $unchanged = null;
    
    /**
     * @var float|null $updated The updated property
    */
    private ?float $updated = null;
    
    /**
     * Instantiates a new KnowledgeCorpusWebsiteSync and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return KnowledgeCorpusWebsiteSync
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): KnowledgeCorpusWebsiteSync {
        return new KnowledgeCorpusWebsiteSync();
    }

    /**
     * Gets the added property value. The added property
     * @return float|null
    */
    public function getAdded(): ?float {
        return $this->added;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the error property value. The error property
     * @return string|null
    */
    public function getError(): ?string {
        return $this->error;
    }

    /**
     * Gets the failed property value. The failed property
     * @return float|null
    */
    public function getFailed(): ?float {
        return $this->failed;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'added' => fn(ParseNode $n) => $o->setAdded($n->getFloatValue()),
            'error' => fn(ParseNode $n) => $o->setError($n->getStringValue()),
            'failed' => fn(ParseNode $n) => $o->setFailed($n->getFloatValue()),
            'finishedAt' => fn(ParseNode $n) => $o->setFinishedAt($n->getDateTimeValue()),
            'pagesRead' => fn(ParseNode $n) => $o->setPagesRead($n->getFloatValue()),
            'removed' => fn(ParseNode $n) => $o->setRemoved($n->getFloatValue()),
            'startedAt' => fn(ParseNode $n) => $o->setStartedAt($n->getDateTimeValue()),
            'unchanged' => fn(ParseNode $n) => $o->setUnchanged($n->getFloatValue()),
            'updated' => fn(ParseNode $n) => $o->setUpdated($n->getFloatValue()),
        ];
    }

    /**
     * Gets the finishedAt property value. Absent while the sync runs.
     * @return DateTime|null
    */
    public function getFinishedAt(): ?DateTime {
        return $this->finishedAt;
    }

    /**
     * Gets the pagesRead property value. The pagesRead property
     * @return float|null
    */
    public function getPagesRead(): ?float {
        return $this->pagesRead;
    }

    /**
     * Gets the removed property value. The removed property
     * @return float|null
    */
    public function getRemoved(): ?float {
        return $this->removed;
    }

    /**
     * Gets the startedAt property value. The startedAt property
     * @return DateTime|null
    */
    public function getStartedAt(): ?DateTime {
        return $this->startedAt;
    }

    /**
     * Gets the unchanged property value. The unchanged property
     * @return float|null
    */
    public function getUnchanged(): ?float {
        return $this->unchanged;
    }

    /**
     * Gets the updated property value. The updated property
     * @return float|null
    */
    public function getUpdated(): ?float {
        return $this->updated;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('added', $this->getAdded());
        $writer->writeStringValue('error', $this->getError());
        $writer->writeFloatValue('failed', $this->getFailed());
        $writer->writeDateTimeValue('finishedAt', $this->getFinishedAt());
        $writer->writeFloatValue('pagesRead', $this->getPagesRead());
        $writer->writeFloatValue('removed', $this->getRemoved());
        $writer->writeDateTimeValue('startedAt', $this->getStartedAt());
        $writer->writeFloatValue('unchanged', $this->getUnchanged());
        $writer->writeFloatValue('updated', $this->getUpdated());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the added property value. The added property
     * @param float|null $value Value to set for the added property.
    */
    public function setAdded(?float $value): void {
        $this->added = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the error property value. The error property
     * @param string|null $value Value to set for the error property.
    */
    public function setError(?string $value): void {
        $this->error = $value;
    }

    /**
     * Sets the failed property value. The failed property
     * @param float|null $value Value to set for the failed property.
    */
    public function setFailed(?float $value): void {
        $this->failed = $value;
    }

    /**
     * Sets the finishedAt property value. Absent while the sync runs.
     * @param DateTime|null $value Value to set for the finishedAt property.
    */
    public function setFinishedAt(?DateTime $value): void {
        $this->finishedAt = $value;
    }

    /**
     * Sets the pagesRead property value. The pagesRead property
     * @param float|null $value Value to set for the pagesRead property.
    */
    public function setPagesRead(?float $value): void {
        $this->pagesRead = $value;
    }

    /**
     * Sets the removed property value. The removed property
     * @param float|null $value Value to set for the removed property.
    */
    public function setRemoved(?float $value): void {
        $this->removed = $value;
    }

    /**
     * Sets the startedAt property value. The startedAt property
     * @param DateTime|null $value Value to set for the startedAt property.
    */
    public function setStartedAt(?DateTime $value): void {
        $this->startedAt = $value;
    }

    /**
     * Sets the unchanged property value. The unchanged property
     * @param float|null $value Value to set for the unchanged property.
    */
    public function setUnchanged(?float $value): void {
        $this->unchanged = $value;
    }

    /**
     * Sets the updated property value. The updated property
     * @param float|null $value Value to set for the updated property.
    */
    public function setUpdated(?float $value): void {
        $this->updated = $value;
    }

}
