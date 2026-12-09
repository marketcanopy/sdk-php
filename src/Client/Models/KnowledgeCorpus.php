<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class KnowledgeCorpus implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $chunkCount The chunkCount property
    */
    private ?float $chunkCount = null;
    
    /**
     * @var string|null $chunkerVersion The chunkerVersion property
    */
    private ?string $chunkerVersion = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $defaultLocale The defaultLocale property
    */
    private ?string $defaultLocale = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $digest The digest property
    */
    private ?string $digest = null;
    
    /**
     * @var float|null $digestMaxLength Characters the digest may hold.
    */
    private ?float $digestMaxLength = null;
    
    /**
     * @var float|null $documentCount The documentCount property
    */
    private ?float $documentCount = null;
    
    /**
     * @var string|null $embeddingModel The embeddingModel property
    */
    private ?string $embeddingModel = null;
    
    /**
     * @var string|null $grantKey The grantKey property
    */
    private ?string $grantKey = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $key The key property
    */
    private ?string $key = null;
    
    /**
     * @var DateTime|null $lastIndexedAt The lastIndexedAt property
    */
    private ?DateTime $lastIndexedAt = null;
    
    /**
     * @var float|null $maxPerDocument The maxPerDocument property
    */
    private ?float $maxPerDocument = null;
    
    /**
     * @var float|null $minScore The minScore property
    */
    private ?float $minScore = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $ownerProfileId The ownerProfileId property
    */
    private ?string $ownerProfileId = null;
    
    /**
     * @var KnowledgeCorpus_status|null $status The status property
    */
    private ?KnowledgeCorpus_status $status = null;
    
    /**
     * @var float|null $topK The topK property
    */
    private ?float $topK = null;
    
    /**
     * @var float|null $totalBytes The totalBytes property
    */
    private ?float $totalBytes = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var KnowledgeCorpusWebsite|null $website Set for a website library: the sites it reads.
    */
    private ?KnowledgeCorpusWebsite $website = null;
    
    /**
     * Instantiates a new KnowledgeCorpus and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return KnowledgeCorpus
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): KnowledgeCorpus {
        return new KnowledgeCorpus();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the chunkCount property value. The chunkCount property
     * @return float|null
    */
    public function getChunkCount(): ?float {
        return $this->chunkCount;
    }

    /**
     * Gets the chunkerVersion property value. The chunkerVersion property
     * @return string|null
    */
    public function getChunkerVersion(): ?string {
        return $this->chunkerVersion;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the defaultLocale property value. The defaultLocale property
     * @return string|null
    */
    public function getDefaultLocale(): ?string {
        return $this->defaultLocale;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the digest property value. The digest property
     * @return string|null
    */
    public function getDigest(): ?string {
        return $this->digest;
    }

    /**
     * Gets the digestMaxLength property value. Characters the digest may hold.
     * @return float|null
    */
    public function getDigestMaxLength(): ?float {
        return $this->digestMaxLength;
    }

    /**
     * Gets the documentCount property value. The documentCount property
     * @return float|null
    */
    public function getDocumentCount(): ?float {
        return $this->documentCount;
    }

    /**
     * Gets the embeddingModel property value. The embeddingModel property
     * @return string|null
    */
    public function getEmbeddingModel(): ?string {
        return $this->embeddingModel;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'chunkCount' => fn(ParseNode $n) => $o->setChunkCount($n->getFloatValue()),
            'chunkerVersion' => fn(ParseNode $n) => $o->setChunkerVersion($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'defaultLocale' => fn(ParseNode $n) => $o->setDefaultLocale($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'digest' => fn(ParseNode $n) => $o->setDigest($n->getStringValue()),
            'digestMaxLength' => fn(ParseNode $n) => $o->setDigestMaxLength($n->getFloatValue()),
            'documentCount' => fn(ParseNode $n) => $o->setDocumentCount($n->getFloatValue()),
            'embeddingModel' => fn(ParseNode $n) => $o->setEmbeddingModel($n->getStringValue()),
            'grantKey' => fn(ParseNode $n) => $o->setGrantKey($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'lastIndexedAt' => fn(ParseNode $n) => $o->setLastIndexedAt($n->getDateTimeValue()),
            'maxPerDocument' => fn(ParseNode $n) => $o->setMaxPerDocument($n->getFloatValue()),
            'minScore' => fn(ParseNode $n) => $o->setMinScore($n->getFloatValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'ownerProfileId' => fn(ParseNode $n) => $o->setOwnerProfileId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(KnowledgeCorpus_status::class)),
            'topK' => fn(ParseNode $n) => $o->setTopK($n->getFloatValue()),
            'totalBytes' => fn(ParseNode $n) => $o->setTotalBytes($n->getFloatValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'website' => fn(ParseNode $n) => $o->setWebsite($n->getObjectValue([KnowledgeCorpusWebsite::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the grantKey property value. The grantKey property
     * @return string|null
    */
    public function getGrantKey(): ?string {
        return $this->grantKey;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the key property value. The key property
     * @return string|null
    */
    public function getKey(): ?string {
        return $this->key;
    }

    /**
     * Gets the lastIndexedAt property value. The lastIndexedAt property
     * @return DateTime|null
    */
    public function getLastIndexedAt(): ?DateTime {
        return $this->lastIndexedAt;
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
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the ownerProfileId property value. The ownerProfileId property
     * @return string|null
    */
    public function getOwnerProfileId(): ?string {
        return $this->ownerProfileId;
    }

    /**
     * Gets the status property value. The status property
     * @return KnowledgeCorpus_status|null
    */
    public function getStatus(): ?KnowledgeCorpus_status {
        return $this->status;
    }

    /**
     * Gets the topK property value. The topK property
     * @return float|null
    */
    public function getTopK(): ?float {
        return $this->topK;
    }

    /**
     * Gets the totalBytes property value. The totalBytes property
     * @return float|null
    */
    public function getTotalBytes(): ?float {
        return $this->totalBytes;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the website property value. Set for a website library: the sites it reads.
     * @return KnowledgeCorpusWebsite|null
    */
    public function getWebsite(): ?KnowledgeCorpusWebsite {
        return $this->website;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('chunkCount', $this->getChunkCount());
        $writer->writeStringValue('chunkerVersion', $this->getChunkerVersion());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('defaultLocale', $this->getDefaultLocale());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('digest', $this->getDigest());
        $writer->writeFloatValue('digestMaxLength', $this->getDigestMaxLength());
        $writer->writeFloatValue('documentCount', $this->getDocumentCount());
        $writer->writeStringValue('embeddingModel', $this->getEmbeddingModel());
        $writer->writeStringValue('grantKey', $this->getGrantKey());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeDateTimeValue('lastIndexedAt', $this->getLastIndexedAt());
        $writer->writeFloatValue('maxPerDocument', $this->getMaxPerDocument());
        $writer->writeFloatValue('minScore', $this->getMinScore());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('ownerProfileId', $this->getOwnerProfileId());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeFloatValue('topK', $this->getTopK());
        $writer->writeFloatValue('totalBytes', $this->getTotalBytes());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeObjectValue('website', $this->getWebsite());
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
     * Sets the chunkCount property value. The chunkCount property
     * @param float|null $value Value to set for the chunkCount property.
    */
    public function setChunkCount(?float $value): void {
        $this->chunkCount = $value;
    }

    /**
     * Sets the chunkerVersion property value. The chunkerVersion property
     * @param string|null $value Value to set for the chunkerVersion property.
    */
    public function setChunkerVersion(?string $value): void {
        $this->chunkerVersion = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the defaultLocale property value. The defaultLocale property
     * @param string|null $value Value to set for the defaultLocale property.
    */
    public function setDefaultLocale(?string $value): void {
        $this->defaultLocale = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the digest property value. The digest property
     * @param string|null $value Value to set for the digest property.
    */
    public function setDigest(?string $value): void {
        $this->digest = $value;
    }

    /**
     * Sets the digestMaxLength property value. Characters the digest may hold.
     * @param float|null $value Value to set for the digestMaxLength property.
    */
    public function setDigestMaxLength(?float $value): void {
        $this->digestMaxLength = $value;
    }

    /**
     * Sets the documentCount property value. The documentCount property
     * @param float|null $value Value to set for the documentCount property.
    */
    public function setDocumentCount(?float $value): void {
        $this->documentCount = $value;
    }

    /**
     * Sets the embeddingModel property value. The embeddingModel property
     * @param string|null $value Value to set for the embeddingModel property.
    */
    public function setEmbeddingModel(?string $value): void {
        $this->embeddingModel = $value;
    }

    /**
     * Sets the grantKey property value. The grantKey property
     * @param string|null $value Value to set for the grantKey property.
    */
    public function setGrantKey(?string $value): void {
        $this->grantKey = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the key property value. The key property
     * @param string|null $value Value to set for the key property.
    */
    public function setKey(?string $value): void {
        $this->key = $value;
    }

    /**
     * Sets the lastIndexedAt property value. The lastIndexedAt property
     * @param DateTime|null $value Value to set for the lastIndexedAt property.
    */
    public function setLastIndexedAt(?DateTime $value): void {
        $this->lastIndexedAt = $value;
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
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the ownerProfileId property value. The ownerProfileId property
     * @param string|null $value Value to set for the ownerProfileId property.
    */
    public function setOwnerProfileId(?string $value): void {
        $this->ownerProfileId = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param KnowledgeCorpus_status|null $value Value to set for the status property.
    */
    public function setStatus(?KnowledgeCorpus_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the topK property value. The topK property
     * @param float|null $value Value to set for the topK property.
    */
    public function setTopK(?float $value): void {
        $this->topK = $value;
    }

    /**
     * Sets the totalBytes property value. The totalBytes property
     * @param float|null $value Value to set for the totalBytes property.
    */
    public function setTotalBytes(?float $value): void {
        $this->totalBytes = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the website property value. Set for a website library: the sites it reads.
     * @param KnowledgeCorpusWebsite|null $value Value to set for the website property.
    */
    public function setWebsite(?KnowledgeCorpusWebsite $value): void {
        $this->website = $value;
    }

}
