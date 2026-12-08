<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class KnowledgeDocument implements AdditionalDataHolder, Parsable 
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
     * @var float|null $byteSize The byteSize property
    */
    private ?float $byteSize = null;
    
    /**
     * @var string|null $checksum The checksum property
    */
    private ?string $checksum = null;
    
    /**
     * @var float|null $chunkCount The chunkCount property
    */
    private ?float $chunkCount = null;
    
    /**
     * @var array<string>|null $corpusIds The corpusIds property
    */
    private ?array $corpusIds = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var DateTime|null $effectiveFrom The effectiveFrom property
    */
    private ?DateTime $effectiveFrom = null;
    
    /**
     * @var DateTime|null $effectiveTo The effectiveTo property
    */
    private ?DateTime $effectiveTo = null;
    
    /**
     * @var float|null $extractedCharCount The extractedCharCount property
    */
    private ?float $extractedCharCount = null;
    
    /**
     * @var string|null $failureReason The failureReason property
    */
    private ?string $failureReason = null;
    
    /**
     * @var string|null $fileRef The fileRef property
    */
    private ?string $fileRef = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $jurisdiction The jurisdiction property
    */
    private ?string $jurisdiction = null;
    
    /**
     * @var DateTime|null $lastIndexedAt The lastIndexedAt property
    */
    private ?DateTime $lastIndexedAt = null;
    
    /**
     * @var string|null $mimeType The mimeType property
    */
    private ?string $mimeType = null;
    
    /**
     * @var float|null $revision The revision property
    */
    private ?float $revision = null;
    
    /**
     * @var KnowledgeDocument_sourceKind|null $sourceKind The sourceKind property
    */
    private ?KnowledgeDocument_sourceKind $sourceKind = null;
    
    /**
     * @var KnowledgeDocument_status|null $status The status property
    */
    private ?KnowledgeDocument_status $status = null;
    
    /**
     * @var array<string>|null $tags The tags property
    */
    private ?array $tags = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $url The url property
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new KnowledgeDocument and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return KnowledgeDocument
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): KnowledgeDocument {
        return new KnowledgeDocument();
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
     * Gets the byteSize property value. The byteSize property
     * @return float|null
    */
    public function getByteSize(): ?float {
        return $this->byteSize;
    }

    /**
     * Gets the checksum property value. The checksum property
     * @return string|null
    */
    public function getChecksum(): ?string {
        return $this->checksum;
    }

    /**
     * Gets the chunkCount property value. The chunkCount property
     * @return float|null
    */
    public function getChunkCount(): ?float {
        return $this->chunkCount;
    }

    /**
     * Gets the corpusIds property value. The corpusIds property
     * @return array<string>|null
    */
    public function getCorpusIds(): ?array {
        return $this->corpusIds;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the effectiveFrom property value. The effectiveFrom property
     * @return DateTime|null
    */
    public function getEffectiveFrom(): ?DateTime {
        return $this->effectiveFrom;
    }

    /**
     * Gets the effectiveTo property value. The effectiveTo property
     * @return DateTime|null
    */
    public function getEffectiveTo(): ?DateTime {
        return $this->effectiveTo;
    }

    /**
     * Gets the extractedCharCount property value. The extractedCharCount property
     * @return float|null
    */
    public function getExtractedCharCount(): ?float {
        return $this->extractedCharCount;
    }

    /**
     * Gets the failureReason property value. The failureReason property
     * @return string|null
    */
    public function getFailureReason(): ?string {
        return $this->failureReason;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'authorityTier' => fn(ParseNode $n) => $o->setAuthorityTier($n->getFloatValue()),
            'byteSize' => fn(ParseNode $n) => $o->setByteSize($n->getFloatValue()),
            'checksum' => fn(ParseNode $n) => $o->setChecksum($n->getStringValue()),
            'chunkCount' => fn(ParseNode $n) => $o->setChunkCount($n->getFloatValue()),
            'corpusIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setCorpusIds($val);
            },
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'effectiveFrom' => fn(ParseNode $n) => $o->setEffectiveFrom($n->getDateTimeValue()),
            'effectiveTo' => fn(ParseNode $n) => $o->setEffectiveTo($n->getDateTimeValue()),
            'extractedCharCount' => fn(ParseNode $n) => $o->setExtractedCharCount($n->getFloatValue()),
            'failureReason' => fn(ParseNode $n) => $o->setFailureReason($n->getStringValue()),
            'fileRef' => fn(ParseNode $n) => $o->setFileRef($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'jurisdiction' => fn(ParseNode $n) => $o->setJurisdiction($n->getStringValue()),
            'lastIndexedAt' => fn(ParseNode $n) => $o->setLastIndexedAt($n->getDateTimeValue()),
            'mimeType' => fn(ParseNode $n) => $o->setMimeType($n->getStringValue()),
            'revision' => fn(ParseNode $n) => $o->setRevision($n->getFloatValue()),
            'sourceKind' => fn(ParseNode $n) => $o->setSourceKind($n->getEnumValue(KnowledgeDocument_sourceKind::class)),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(KnowledgeDocument_status::class)),
            'tags' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTags($val);
            },
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the fileRef property value. The fileRef property
     * @return string|null
    */
    public function getFileRef(): ?string {
        return $this->fileRef;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the jurisdiction property value. The jurisdiction property
     * @return string|null
    */
    public function getJurisdiction(): ?string {
        return $this->jurisdiction;
    }

    /**
     * Gets the lastIndexedAt property value. The lastIndexedAt property
     * @return DateTime|null
    */
    public function getLastIndexedAt(): ?DateTime {
        return $this->lastIndexedAt;
    }

    /**
     * Gets the mimeType property value. The mimeType property
     * @return string|null
    */
    public function getMimeType(): ?string {
        return $this->mimeType;
    }

    /**
     * Gets the revision property value. The revision property
     * @return float|null
    */
    public function getRevision(): ?float {
        return $this->revision;
    }

    /**
     * Gets the sourceKind property value. The sourceKind property
     * @return KnowledgeDocument_sourceKind|null
    */
    public function getSourceKind(): ?KnowledgeDocument_sourceKind {
        return $this->sourceKind;
    }

    /**
     * Gets the status property value. The status property
     * @return KnowledgeDocument_status|null
    */
    public function getStatus(): ?KnowledgeDocument_status {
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
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the url property value. The url property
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
        $writer->writeFloatValue('byteSize', $this->getByteSize());
        $writer->writeStringValue('checksum', $this->getChecksum());
        $writer->writeFloatValue('chunkCount', $this->getChunkCount());
        $writer->writeCollectionOfPrimitiveValues('corpusIds', $this->getCorpusIds());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeDateTimeValue('effectiveFrom', $this->getEffectiveFrom());
        $writer->writeDateTimeValue('effectiveTo', $this->getEffectiveTo());
        $writer->writeFloatValue('extractedCharCount', $this->getExtractedCharCount());
        $writer->writeStringValue('failureReason', $this->getFailureReason());
        $writer->writeStringValue('fileRef', $this->getFileRef());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('jurisdiction', $this->getJurisdiction());
        $writer->writeDateTimeValue('lastIndexedAt', $this->getLastIndexedAt());
        $writer->writeStringValue('mimeType', $this->getMimeType());
        $writer->writeFloatValue('revision', $this->getRevision());
        $writer->writeEnumValue('sourceKind', $this->getSourceKind());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeCollectionOfPrimitiveValues('tags', $this->getTags());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the authorityTier property value. The authorityTier property
     * @param float|null $value Value to set for the authorityTier property.
    */
    public function setAuthorityTier(?float $value): void {
        $this->authorityTier = $value;
    }

    /**
     * Sets the byteSize property value. The byteSize property
     * @param float|null $value Value to set for the byteSize property.
    */
    public function setByteSize(?float $value): void {
        $this->byteSize = $value;
    }

    /**
     * Sets the checksum property value. The checksum property
     * @param string|null $value Value to set for the checksum property.
    */
    public function setChecksum(?string $value): void {
        $this->checksum = $value;
    }

    /**
     * Sets the chunkCount property value. The chunkCount property
     * @param float|null $value Value to set for the chunkCount property.
    */
    public function setChunkCount(?float $value): void {
        $this->chunkCount = $value;
    }

    /**
     * Sets the corpusIds property value. The corpusIds property
     * @param array<string>|null $value Value to set for the corpusIds property.
    */
    public function setCorpusIds(?array $value): void {
        $this->corpusIds = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the effectiveFrom property value. The effectiveFrom property
     * @param DateTime|null $value Value to set for the effectiveFrom property.
    */
    public function setEffectiveFrom(?DateTime $value): void {
        $this->effectiveFrom = $value;
    }

    /**
     * Sets the effectiveTo property value. The effectiveTo property
     * @param DateTime|null $value Value to set for the effectiveTo property.
    */
    public function setEffectiveTo(?DateTime $value): void {
        $this->effectiveTo = $value;
    }

    /**
     * Sets the extractedCharCount property value. The extractedCharCount property
     * @param float|null $value Value to set for the extractedCharCount property.
    */
    public function setExtractedCharCount(?float $value): void {
        $this->extractedCharCount = $value;
    }

    /**
     * Sets the failureReason property value. The failureReason property
     * @param string|null $value Value to set for the failureReason property.
    */
    public function setFailureReason(?string $value): void {
        $this->failureReason = $value;
    }

    /**
     * Sets the fileRef property value. The fileRef property
     * @param string|null $value Value to set for the fileRef property.
    */
    public function setFileRef(?string $value): void {
        $this->fileRef = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the jurisdiction property value. The jurisdiction property
     * @param string|null $value Value to set for the jurisdiction property.
    */
    public function setJurisdiction(?string $value): void {
        $this->jurisdiction = $value;
    }

    /**
     * Sets the lastIndexedAt property value. The lastIndexedAt property
     * @param DateTime|null $value Value to set for the lastIndexedAt property.
    */
    public function setLastIndexedAt(?DateTime $value): void {
        $this->lastIndexedAt = $value;
    }

    /**
     * Sets the mimeType property value. The mimeType property
     * @param string|null $value Value to set for the mimeType property.
    */
    public function setMimeType(?string $value): void {
        $this->mimeType = $value;
    }

    /**
     * Sets the revision property value. The revision property
     * @param float|null $value Value to set for the revision property.
    */
    public function setRevision(?float $value): void {
        $this->revision = $value;
    }

    /**
     * Sets the sourceKind property value. The sourceKind property
     * @param KnowledgeDocument_sourceKind|null $value Value to set for the sourceKind property.
    */
    public function setSourceKind(?KnowledgeDocument_sourceKind $value): void {
        $this->sourceKind = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param KnowledgeDocument_status|null $value Value to set for the status property.
    */
    public function setStatus(?KnowledgeDocument_status $value): void {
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

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the url property value. The url property
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

}
