<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class CreateKnowledgeDocument implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $authorityTier 1 = statutory or official.
    */
    private ?float $authorityTier = null;
    
    /**
     * @var string|null $body sourceKind inline: operator-typed markdown
    */
    private ?string $body = null;
    
    /**
     * @var array<string>|null $corpusIds The corpusIds property
    */
    private ?array $corpusIds = null;
    
    /**
     * @var string|null $effectiveFrom The effectiveFrom property
    */
    private ?string $effectiveFrom = null;
    
    /**
     * @var string|null $effectiveTo Chunks past this date are dropped from retrieval.
    */
    private ?string $effectiveTo = null;
    
    /**
     * @var string|null $jurisdiction The jurisdiction property
    */
    private ?string $jurisdiction = null;
    
    /**
     * @var KnowledgeDocumentLinkedRef|null $linkedRef The linkedRef property
    */
    private ?KnowledgeDocumentLinkedRef $linkedRef = null;
    
    /**
     * @var string|null $mimeType The mimeType property
    */
    private ?string $mimeType = null;
    
    /**
     * @var CreateKnowledgeDocument_sourceKind|null $sourceKind The sourceKind property
    */
    private ?CreateKnowledgeDocument_sourceKind $sourceKind = null;
    
    /**
     * @var array<string>|null $tags The tags property
    */
    private ?array $tags = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * @var string|null $url sourceKind url
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new CreateKnowledgeDocument and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateKnowledgeDocument
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateKnowledgeDocument {
        return new CreateKnowledgeDocument();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the authorityTier property value. 1 = statutory or official.
     * @return float|null
    */
    public function getAuthorityTier(): ?float {
        return $this->authorityTier;
    }

    /**
     * Gets the body property value. sourceKind inline: operator-typed markdown
     * @return string|null
    */
    public function getBody(): ?string {
        return $this->body;
    }

    /**
     * Gets the corpusIds property value. The corpusIds property
     * @return array<string>|null
    */
    public function getCorpusIds(): ?array {
        return $this->corpusIds;
    }

    /**
     * Gets the effectiveFrom property value. The effectiveFrom property
     * @return string|null
    */
    public function getEffectiveFrom(): ?string {
        return $this->effectiveFrom;
    }

    /**
     * Gets the effectiveTo property value. Chunks past this date are dropped from retrieval.
     * @return string|null
    */
    public function getEffectiveTo(): ?string {
        return $this->effectiveTo;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'authorityTier' => fn(ParseNode $n) => $o->setAuthorityTier($n->getFloatValue()),
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'corpusIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setCorpusIds($val);
            },
            'effectiveFrom' => fn(ParseNode $n) => $o->setEffectiveFrom($n->getStringValue()),
            'effectiveTo' => fn(ParseNode $n) => $o->setEffectiveTo($n->getStringValue()),
            'jurisdiction' => fn(ParseNode $n) => $o->setJurisdiction($n->getStringValue()),
            'linkedRef' => fn(ParseNode $n) => $o->setLinkedRef($n->getObjectValue([KnowledgeDocumentLinkedRef::class, 'createFromDiscriminatorValue'])),
            'mimeType' => fn(ParseNode $n) => $o->setMimeType($n->getStringValue()),
            'sourceKind' => fn(ParseNode $n) => $o->setSourceKind($n->getEnumValue(CreateKnowledgeDocument_sourceKind::class)),
            'tags' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTags($val);
            },
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the jurisdiction property value. The jurisdiction property
     * @return string|null
    */
    public function getJurisdiction(): ?string {
        return $this->jurisdiction;
    }

    /**
     * Gets the linkedRef property value. The linkedRef property
     * @return KnowledgeDocumentLinkedRef|null
    */
    public function getLinkedRef(): ?KnowledgeDocumentLinkedRef {
        return $this->linkedRef;
    }

    /**
     * Gets the mimeType property value. The mimeType property
     * @return string|null
    */
    public function getMimeType(): ?string {
        return $this->mimeType;
    }

    /**
     * Gets the sourceKind property value. The sourceKind property
     * @return CreateKnowledgeDocument_sourceKind|null
    */
    public function getSourceKind(): ?CreateKnowledgeDocument_sourceKind {
        return $this->sourceKind;
    }

    /**
     * Gets the tags property value. The tags property
     * @return array<string>|null
    */
    public function getTags(): ?array {
        return $this->tags;
    }

    /**
     * Gets the title property value. The title property
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Gets the url property value. sourceKind url
     * @return string|null
    */
    public function getUrl(): ?string {
        return $this->url;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('authorityTier', $this->getAuthorityTier());
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeCollectionOfPrimitiveValues('corpusIds', $this->getCorpusIds());
        $writer->writeStringValue('effectiveFrom', $this->getEffectiveFrom());
        $writer->writeStringValue('effectiveTo', $this->getEffectiveTo());
        $writer->writeStringValue('jurisdiction', $this->getJurisdiction());
        $writer->writeObjectValue('linkedRef', $this->getLinkedRef());
        $writer->writeStringValue('mimeType', $this->getMimeType());
        $writer->writeEnumValue('sourceKind', $this->getSourceKind());
        $writer->writeCollectionOfPrimitiveValues('tags', $this->getTags());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeStringValue('url', $this->getUrl());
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
     * Sets the authorityTier property value. 1 = statutory or official.
     * @param float|null $value Value to set for the authorityTier property.
    */
    public function setAuthorityTier(?float $value): void {
        $this->authorityTier = $value;
    }

    /**
     * Sets the body property value. sourceKind inline: operator-typed markdown
     * @param string|null $value Value to set for the body property.
    */
    public function setBody(?string $value): void {
        $this->body = $value;
    }

    /**
     * Sets the corpusIds property value. The corpusIds property
     * @param array<string>|null $value Value to set for the corpusIds property.
    */
    public function setCorpusIds(?array $value): void {
        $this->corpusIds = $value;
    }

    /**
     * Sets the effectiveFrom property value. The effectiveFrom property
     * @param string|null $value Value to set for the effectiveFrom property.
    */
    public function setEffectiveFrom(?string $value): void {
        $this->effectiveFrom = $value;
    }

    /**
     * Sets the effectiveTo property value. Chunks past this date are dropped from retrieval.
     * @param string|null $value Value to set for the effectiveTo property.
    */
    public function setEffectiveTo(?string $value): void {
        $this->effectiveTo = $value;
    }

    /**
     * Sets the jurisdiction property value. The jurisdiction property
     * @param string|null $value Value to set for the jurisdiction property.
    */
    public function setJurisdiction(?string $value): void {
        $this->jurisdiction = $value;
    }

    /**
     * Sets the linkedRef property value. The linkedRef property
     * @param KnowledgeDocumentLinkedRef|null $value Value to set for the linkedRef property.
    */
    public function setLinkedRef(?KnowledgeDocumentLinkedRef $value): void {
        $this->linkedRef = $value;
    }

    /**
     * Sets the mimeType property value. The mimeType property
     * @param string|null $value Value to set for the mimeType property.
    */
    public function setMimeType(?string $value): void {
        $this->mimeType = $value;
    }

    /**
     * Sets the sourceKind property value. The sourceKind property
     * @param CreateKnowledgeDocument_sourceKind|null $value Value to set for the sourceKind property.
    */
    public function setSourceKind(?CreateKnowledgeDocument_sourceKind $value): void {
        $this->sourceKind = $value;
    }

    /**
     * Sets the tags property value. The tags property
     * @param array<string>|null $value Value to set for the tags property.
    */
    public function setTags(?array $value): void {
        $this->tags = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

    /**
     * Sets the url property value. sourceKind url
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

}
