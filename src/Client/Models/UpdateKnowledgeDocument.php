<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class UpdateKnowledgeDocument implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $authorityTier The authorityTier property
    */
    private ?float $authorityTier = null;
    
    /**
     * @var array<string>|null $corpusIds The corpusIds property
    */
    private ?array $corpusIds = null;
    
    /**
     * @var string|null $effectiveFrom The effectiveFrom property
    */
    private ?string $effectiveFrom = null;
    
    /**
     * @var string|null $effectiveTo The effectiveTo property
    */
    private ?string $effectiveTo = null;
    
    /**
     * @var string|null $jurisdiction The jurisdiction property
    */
    private ?string $jurisdiction = null;
    
    /**
     * @var UpdateKnowledgeDocument_status|null $status The status property
    */
    private ?UpdateKnowledgeDocument_status $status = null;
    
    /**
     * @var array<string>|null $tags The tags property
    */
    private ?array $tags = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new UpdateKnowledgeDocument and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateKnowledgeDocument
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateKnowledgeDocument {
        return new UpdateKnowledgeDocument();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the authorityTier property value. The authorityTier property
     * @return float|null
    */
    public function getAuthorityTier(): ?float {
        return $this->authorityTier;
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
     * Gets the effectiveTo property value. The effectiveTo property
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
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(UpdateKnowledgeDocument_status::class)),
            'tags' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTags($val);
            },
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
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
     * Gets the status property value. The status property
     * @return UpdateKnowledgeDocument_status|null
    */
    public function getStatus(): ?UpdateKnowledgeDocument_status {
        return $this->status;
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('authorityTier', $this->getAuthorityTier());
        $writer->writeCollectionOfPrimitiveValues('corpusIds', $this->getCorpusIds());
        $writer->writeStringValue('effectiveFrom', $this->getEffectiveFrom());
        $writer->writeStringValue('effectiveTo', $this->getEffectiveTo());
        $writer->writeStringValue('jurisdiction', $this->getJurisdiction());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeCollectionOfPrimitiveValues('tags', $this->getTags());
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
     * Sets the authorityTier property value. The authorityTier property
     * @param float|null $value Value to set for the authorityTier property.
    */
    public function setAuthorityTier(?float $value): void {
        $this->authorityTier = $value;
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
     * Sets the effectiveTo property value. The effectiveTo property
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
     * Sets the status property value. The status property
     * @param UpdateKnowledgeDocument_status|null $value Value to set for the status property.
    */
    public function setStatus(?UpdateKnowledgeDocument_status $value): void {
        $this->status = $value;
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

}
