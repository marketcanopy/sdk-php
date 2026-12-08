<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class KnowledgeRetrievalResult implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $documentId The documentId property
    */
    private ?string $documentId = null;
    
    /**
     * @var string|null $headingPath The headingPath property
    */
    private ?string $headingPath = null;
    
    /**
     * @var float|null $page The page property
    */
    private ?float $page = null;
    
    /**
     * @var float|null $score The score property
    */
    private ?float $score = null;
    
    /**
     * @var string|null $text The text property
    */
    private ?string $text = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new KnowledgeRetrievalResult and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return KnowledgeRetrievalResult
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): KnowledgeRetrievalResult {
        return new KnowledgeRetrievalResult();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the documentId property value. The documentId property
     * @return string|null
    */
    public function getDocumentId(): ?string {
        return $this->documentId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'documentId' => fn(ParseNode $n) => $o->setDocumentId($n->getStringValue()),
            'headingPath' => fn(ParseNode $n) => $o->setHeadingPath($n->getStringValue()),
            'page' => fn(ParseNode $n) => $o->setPage($n->getFloatValue()),
            'score' => fn(ParseNode $n) => $o->setScore($n->getFloatValue()),
            'text' => fn(ParseNode $n) => $o->setText($n->getStringValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
        ];
    }

    /**
     * Gets the headingPath property value. The headingPath property
     * @return string|null
    */
    public function getHeadingPath(): ?string {
        return $this->headingPath;
    }

    /**
     * Gets the page property value. The page property
     * @return float|null
    */
    public function getPage(): ?float {
        return $this->page;
    }

    /**
     * Gets the score property value. The score property
     * @return float|null
    */
    public function getScore(): ?float {
        return $this->score;
    }

    /**
     * Gets the text property value. The text property
     * @return string|null
    */
    public function getText(): ?string {
        return $this->text;
    }

    /**
     * Gets the title property value. The title property
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('documentId', $this->getDocumentId());
        $writer->writeStringValue('headingPath', $this->getHeadingPath());
        $writer->writeFloatValue('page', $this->getPage());
        $writer->writeFloatValue('score', $this->getScore());
        $writer->writeStringValue('text', $this->getText());
        $writer->writeStringValue('title', $this->getTitle());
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
     * Sets the documentId property value. The documentId property
     * @param string|null $value Value to set for the documentId property.
    */
    public function setDocumentId(?string $value): void {
        $this->documentId = $value;
    }

    /**
     * Sets the headingPath property value. The headingPath property
     * @param string|null $value Value to set for the headingPath property.
    */
    public function setHeadingPath(?string $value): void {
        $this->headingPath = $value;
    }

    /**
     * Sets the page property value. The page property
     * @param float|null $value Value to set for the page property.
    */
    public function setPage(?float $value): void {
        $this->page = $value;
    }

    /**
     * Sets the score property value. The score property
     * @param float|null $value Value to set for the score property.
    */
    public function setScore(?float $value): void {
        $this->score = $value;
    }

    /**
     * Sets the text property value. The text property
     * @param string|null $value Value to set for the text property.
    */
    public function setText(?string $value): void {
        $this->text = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

}
