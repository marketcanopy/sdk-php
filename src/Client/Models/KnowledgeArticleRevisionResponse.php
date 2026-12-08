<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class KnowledgeArticleRevisionResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var KnowledgeArticleRevisionResponse_action|null $action The action property
    */
    private ?KnowledgeArticleRevisionResponse_action $action = null;
    
    /**
     * @var KnowledgeRevisionActor|null $actor The actor property
    */
    private ?KnowledgeRevisionActor $actor = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $archived The archived property
    */
    private ?bool $archived = null;
    
    /**
     * @var string|null $articleId The article (ref: KnowledgeArticle)
    */
    private ?string $articleId = null;
    
    /**
     * @var KnowledgeArticleRevisionResponse_audience|null $audience The audience property
    */
    private ?KnowledgeArticleRevisionResponse_audience $audience = null;
    
    /**
     * @var string|null $body Markdown body at this revision
    */
    private ?string $body = null;
    
    /**
     * @var string|null $changeSetId The change set this revision applied (ref: KnowledgeChangeSet)
    */
    private ?string $changeSetId = null;
    
    /**
     * @var string|null $collectionId Collection (ref: KnowledgeCollection)
    */
    private ?string $collectionId = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var array<KnowledgeProvenanceRef>|null $provenance The provenance property
    */
    private ?array $provenance = null;
    
    /**
     * @var bool|null $published The published property
    */
    private ?bool $published = null;
    
    /**
     * @var float|null $revision The revision property
    */
    private ?float $revision = null;
    
    /**
     * @var string|null $slug The slug property
    */
    private ?string $slug = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new KnowledgeArticleRevisionResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return KnowledgeArticleRevisionResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): KnowledgeArticleRevisionResponse {
        return new KnowledgeArticleRevisionResponse();
    }

    /**
     * Gets the action property value. The action property
     * @return KnowledgeArticleRevisionResponse_action|null
    */
    public function getAction(): ?KnowledgeArticleRevisionResponse_action {
        return $this->action;
    }

    /**
     * Gets the actor property value. The actor property
     * @return KnowledgeRevisionActor|null
    */
    public function getActor(): ?KnowledgeRevisionActor {
        return $this->actor;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the archived property value. The archived property
     * @return bool|null
    */
    public function getArchived(): ?bool {
        return $this->archived;
    }

    /**
     * Gets the articleId property value. The article (ref: KnowledgeArticle)
     * @return string|null
    */
    public function getArticleId(): ?string {
        return $this->articleId;
    }

    /**
     * Gets the audience property value. The audience property
     * @return KnowledgeArticleRevisionResponse_audience|null
    */
    public function getAudience(): ?KnowledgeArticleRevisionResponse_audience {
        return $this->audience;
    }

    /**
     * Gets the body property value. Markdown body at this revision
     * @return string|null
    */
    public function getBody(): ?string {
        return $this->body;
    }

    /**
     * Gets the changeSetId property value. The change set this revision applied (ref: KnowledgeChangeSet)
     * @return string|null
    */
    public function getChangeSetId(): ?string {
        return $this->changeSetId;
    }

    /**
     * Gets the collectionId property value. Collection (ref: KnowledgeCollection)
     * @return string|null
    */
    public function getCollectionId(): ?string {
        return $this->collectionId;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'action' => fn(ParseNode $n) => $o->setAction($n->getEnumValue(KnowledgeArticleRevisionResponse_action::class)),
            'actor' => fn(ParseNode $n) => $o->setActor($n->getObjectValue([KnowledgeRevisionActor::class, 'createFromDiscriminatorValue'])),
            'archived' => fn(ParseNode $n) => $o->setArchived($n->getBooleanValue()),
            'articleId' => fn(ParseNode $n) => $o->setArticleId($n->getStringValue()),
            'audience' => fn(ParseNode $n) => $o->setAudience($n->getEnumValue(KnowledgeArticleRevisionResponse_audience::class)),
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'changeSetId' => fn(ParseNode $n) => $o->setChangeSetId($n->getStringValue()),
            'collectionId' => fn(ParseNode $n) => $o->setCollectionId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'provenance' => fn(ParseNode $n) => $o->setProvenance($n->getCollectionOfObjectValues([KnowledgeProvenanceRef::class, 'createFromDiscriminatorValue'])),
            'published' => fn(ParseNode $n) => $o->setPublished($n->getBooleanValue()),
            'revision' => fn(ParseNode $n) => $o->setRevision($n->getFloatValue()),
            'slug' => fn(ParseNode $n) => $o->setSlug($n->getStringValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the provenance property value. The provenance property
     * @return array<KnowledgeProvenanceRef>|null
    */
    public function getProvenance(): ?array {
        return $this->provenance;
    }

    /**
     * Gets the published property value. The published property
     * @return bool|null
    */
    public function getPublished(): ?bool {
        return $this->published;
    }

    /**
     * Gets the revision property value. The revision property
     * @return float|null
    */
    public function getRevision(): ?float {
        return $this->revision;
    }

    /**
     * Gets the slug property value. The slug property
     * @return string|null
    */
    public function getSlug(): ?string {
        return $this->slug;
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
        $writer->writeEnumValue('action', $this->getAction());
        $writer->writeObjectValue('actor', $this->getActor());
        $writer->writeBooleanValue('archived', $this->getArchived());
        $writer->writeStringValue('articleId', $this->getArticleId());
        $writer->writeEnumValue('audience', $this->getAudience());
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeStringValue('changeSetId', $this->getChangeSetId());
        $writer->writeStringValue('collectionId', $this->getCollectionId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeCollectionOfObjectValues('provenance', $this->getProvenance());
        $writer->writeBooleanValue('published', $this->getPublished());
        $writer->writeFloatValue('revision', $this->getRevision());
        $writer->writeStringValue('slug', $this->getSlug());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the action property value. The action property
     * @param KnowledgeArticleRevisionResponse_action|null $value Value to set for the action property.
    */
    public function setAction(?KnowledgeArticleRevisionResponse_action $value): void {
        $this->action = $value;
    }

    /**
     * Sets the actor property value. The actor property
     * @param KnowledgeRevisionActor|null $value Value to set for the actor property.
    */
    public function setActor(?KnowledgeRevisionActor $value): void {
        $this->actor = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the archived property value. The archived property
     * @param bool|null $value Value to set for the archived property.
    */
    public function setArchived(?bool $value): void {
        $this->archived = $value;
    }

    /**
     * Sets the articleId property value. The article (ref: KnowledgeArticle)
     * @param string|null $value Value to set for the articleId property.
    */
    public function setArticleId(?string $value): void {
        $this->articleId = $value;
    }

    /**
     * Sets the audience property value. The audience property
     * @param KnowledgeArticleRevisionResponse_audience|null $value Value to set for the audience property.
    */
    public function setAudience(?KnowledgeArticleRevisionResponse_audience $value): void {
        $this->audience = $value;
    }

    /**
     * Sets the body property value. Markdown body at this revision
     * @param string|null $value Value to set for the body property.
    */
    public function setBody(?string $value): void {
        $this->body = $value;
    }

    /**
     * Sets the changeSetId property value. The change set this revision applied (ref: KnowledgeChangeSet)
     * @param string|null $value Value to set for the changeSetId property.
    */
    public function setChangeSetId(?string $value): void {
        $this->changeSetId = $value;
    }

    /**
     * Sets the collectionId property value. Collection (ref: KnowledgeCollection)
     * @param string|null $value Value to set for the collectionId property.
    */
    public function setCollectionId(?string $value): void {
        $this->collectionId = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the provenance property value. The provenance property
     * @param array<KnowledgeProvenanceRef>|null $value Value to set for the provenance property.
    */
    public function setProvenance(?array $value): void {
        $this->provenance = $value;
    }

    /**
     * Sets the published property value. The published property
     * @param bool|null $value Value to set for the published property.
    */
    public function setPublished(?bool $value): void {
        $this->published = $value;
    }

    /**
     * Sets the revision property value. The revision property
     * @param float|null $value Value to set for the revision property.
    */
    public function setRevision(?float $value): void {
        $this->revision = $value;
    }

    /**
     * Sets the slug property value. The slug property
     * @param string|null $value Value to set for the slug property.
    */
    public function setSlug(?string $value): void {
        $this->slug = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

}
