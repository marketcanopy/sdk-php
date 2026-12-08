<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class KnowledgeProvenanceRef implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $capturedAt The capturedAt property
    */
    private ?DateTime $capturedAt = null;
    
    /**
     * @var string|null $contentHash The contentHash property
    */
    private ?string $contentHash = null;
    
    /**
     * @var KnowledgeProvenanceRef_kind|null $kind The kind property
    */
    private ?KnowledgeProvenanceRef_kind $kind = null;
    
    /**
     * @var string|null $ref `owner/repo#123`, `owner/repo:path@sha`, a URL, a procedure key, an asset id, or an article or conversation id
    */
    private ?string $ref = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new KnowledgeProvenanceRef and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return KnowledgeProvenanceRef
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): KnowledgeProvenanceRef {
        return new KnowledgeProvenanceRef();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the capturedAt property value. The capturedAt property
     * @return DateTime|null
    */
    public function getCapturedAt(): ?DateTime {
        return $this->capturedAt;
    }

    /**
     * Gets the contentHash property value. The contentHash property
     * @return string|null
    */
    public function getContentHash(): ?string {
        return $this->contentHash;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'capturedAt' => fn(ParseNode $n) => $o->setCapturedAt($n->getDateTimeValue()),
            'contentHash' => fn(ParseNode $n) => $o->setContentHash($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(KnowledgeProvenanceRef_kind::class)),
            'ref' => fn(ParseNode $n) => $o->setRef($n->getStringValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
        ];
    }

    /**
     * Gets the kind property value. The kind property
     * @return KnowledgeProvenanceRef_kind|null
    */
    public function getKind(): ?KnowledgeProvenanceRef_kind {
        return $this->kind;
    }

    /**
     * Gets the ref property value. `owner/repo#123`, `owner/repo:path@sha`, a URL, a procedure key, an asset id, or an article or conversation id
     * @return string|null
    */
    public function getRef(): ?string {
        return $this->ref;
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
        $writer->writeDateTimeValue('capturedAt', $this->getCapturedAt());
        $writer->writeStringValue('contentHash', $this->getContentHash());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('ref', $this->getRef());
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
     * Sets the capturedAt property value. The capturedAt property
     * @param DateTime|null $value Value to set for the capturedAt property.
    */
    public function setCapturedAt(?DateTime $value): void {
        $this->capturedAt = $value;
    }

    /**
     * Sets the contentHash property value. The contentHash property
     * @param string|null $value Value to set for the contentHash property.
    */
    public function setContentHash(?string $value): void {
        $this->contentHash = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param KnowledgeProvenanceRef_kind|null $value Value to set for the kind property.
    */
    public function setKind(?KnowledgeProvenanceRef_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the ref property value. `owner/repo#123`, `owner/repo:path@sha`, a URL, a procedure key, an asset id, or an article or conversation id
     * @param string|null $value Value to set for the ref property.
    */
    public function setRef(?string $value): void {
        $this->ref = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

}
