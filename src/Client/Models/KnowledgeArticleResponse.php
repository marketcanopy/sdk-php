<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class KnowledgeArticleResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $agentManaged Created or adopted by the content agent
    */
    private ?bool $agentManaged = null;
    
    /**
     * @var bool|null $archived The archived property
    */
    private ?bool $archived = null;
    
    /**
     * @var string|null $associatedArticleId Links localized variants of the same article (ref: KnowledgeArticle)
    */
    private ?string $associatedArticleId = null;
    
    /**
     * @var KnowledgeArticleResponse_audience|null $audience The audience property
    */
    private ?KnowledgeArticleResponse_audience $audience = null;
    
    /**
     * @var string|null $authorId The person the article is credited to (ref: User); absent shows the content agent default author
    */
    private ?string $authorId = null;
    
    /**
     * @var string|null $body Markdown body
    */
    private ?string $body = null;
    
    /**
     * @var string|null $category The category property
    */
    private ?string $category = null;
    
    /**
     * @var string|null $collectionId Collection this article belongs to (ref: KnowledgeCollection)
    */
    private ?string $collectionId = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $helpdeskId Helpdesk this article belongs to (ref: Helpdesk)
    */
    private ?string $helpdeskId = null;
    
    /**
     * @var float|null $helpfulCount "Was this article helpful?" Yes votes from the public help center
    */
    private ?float $helpfulCount = null;
    
    /**
     * @var DateTime|null $humanEditedAt When a person last changed the title, body, collection or slug; null when never or after the article was handed to the agent
    */
    private ?DateTime $humanEditedAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $lastVerifiedAt When the verification sweep last verified the article
    */
    private ?DateTime $lastVerifiedAt = null;
    
    /**
     * @var string|null $locale Locale code
    */
    private ?string $locale = null;
    
    /**
     * @var float|null $neutralCount "Was this article helpful?" neutral votes (the middle face) from the public help center
    */
    private ?float $neutralCount = null;
    
    /**
     * @var float|null $notHelpfulCount "Was this article helpful?" No votes from the public help center
    */
    private ?float $notHelpfulCount = null;
    
    /**
     * @var array<KnowledgeProvenanceRef>|null $provenance The evidence behind the current revision
    */
    private ?array $provenance = null;
    
    /**
     * @var string|null $publicUrl The article's public help-center URL, once it is published and its helpdesk is served on a site or an active custom domain (ADR 0400 decision 12). Carried on single reads and writes, not on lists.
    */
    private ?string $publicUrl = null;
    
    /**
     * @var bool|null $published The published property
    */
    private ?bool $published = null;
    
    /**
     * @var float|null $revision The current revision number
    */
    private ?float $revision = null;
    
    /**
     * @var HelpPageSeo|null $seo The article's search title, description and keywords
    */
    private ?HelpPageSeo $seo = null;
    
    /**
     * @var string|null $slug The slug property
    */
    private ?string $slug = null;
    
    /**
     * @var array<KnowledgeStaleReason>|null $staleReasons The staleReasons property
    */
    private ?array $staleReasons = null;
    
    /**
     * @var DateTime|null $staleSince When the verification sweep marked the article stale
    */
    private ?DateTime $staleSince = null;
    
    /**
     * @var array<KnowledgeArticleTag>|null $tags The tags property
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
     * Instantiates a new KnowledgeArticleResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return KnowledgeArticleResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): KnowledgeArticleResponse {
        return new KnowledgeArticleResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the agentManaged property value. Created or adopted by the content agent
     * @return bool|null
    */
    public function getAgentManaged(): ?bool {
        return $this->agentManaged;
    }

    /**
     * Gets the archived property value. The archived property
     * @return bool|null
    */
    public function getArchived(): ?bool {
        return $this->archived;
    }

    /**
     * Gets the associatedArticleId property value. Links localized variants of the same article (ref: KnowledgeArticle)
     * @return string|null
    */
    public function getAssociatedArticleId(): ?string {
        return $this->associatedArticleId;
    }

    /**
     * Gets the audience property value. The audience property
     * @return KnowledgeArticleResponse_audience|null
    */
    public function getAudience(): ?KnowledgeArticleResponse_audience {
        return $this->audience;
    }

    /**
     * Gets the authorId property value. The person the article is credited to (ref: User); absent shows the content agent default author
     * @return string|null
    */
    public function getAuthorId(): ?string {
        return $this->authorId;
    }

    /**
     * Gets the body property value. Markdown body
     * @return string|null
    */
    public function getBody(): ?string {
        return $this->body;
    }

    /**
     * Gets the category property value. The category property
     * @return string|null
    */
    public function getCategory(): ?string {
        return $this->category;
    }

    /**
     * Gets the collectionId property value. Collection this article belongs to (ref: KnowledgeCollection)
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
            'agentManaged' => fn(ParseNode $n) => $o->setAgentManaged($n->getBooleanValue()),
            'archived' => fn(ParseNode $n) => $o->setArchived($n->getBooleanValue()),
            'associatedArticleId' => fn(ParseNode $n) => $o->setAssociatedArticleId($n->getStringValue()),
            'audience' => fn(ParseNode $n) => $o->setAudience($n->getEnumValue(KnowledgeArticleResponse_audience::class)),
            'authorId' => fn(ParseNode $n) => $o->setAuthorId($n->getStringValue()),
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'category' => fn(ParseNode $n) => $o->setCategory($n->getStringValue()),
            'collectionId' => fn(ParseNode $n) => $o->setCollectionId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'helpdeskId' => fn(ParseNode $n) => $o->setHelpdeskId($n->getStringValue()),
            'helpfulCount' => fn(ParseNode $n) => $o->setHelpfulCount($n->getFloatValue()),
            'humanEditedAt' => fn(ParseNode $n) => $o->setHumanEditedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastVerifiedAt' => fn(ParseNode $n) => $o->setLastVerifiedAt($n->getDateTimeValue()),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getStringValue()),
            'neutralCount' => fn(ParseNode $n) => $o->setNeutralCount($n->getFloatValue()),
            'notHelpfulCount' => fn(ParseNode $n) => $o->setNotHelpfulCount($n->getFloatValue()),
            'provenance' => fn(ParseNode $n) => $o->setProvenance($n->getCollectionOfObjectValues([KnowledgeProvenanceRef::class, 'createFromDiscriminatorValue'])),
            'publicUrl' => fn(ParseNode $n) => $o->setPublicUrl($n->getStringValue()),
            'published' => fn(ParseNode $n) => $o->setPublished($n->getBooleanValue()),
            'revision' => fn(ParseNode $n) => $o->setRevision($n->getFloatValue()),
            'seo' => fn(ParseNode $n) => $o->setSeo($n->getObjectValue([HelpPageSeo::class, 'createFromDiscriminatorValue'])),
            'slug' => fn(ParseNode $n) => $o->setSlug($n->getStringValue()),
            'staleReasons' => fn(ParseNode $n) => $o->setStaleReasons($n->getCollectionOfObjectValues([KnowledgeStaleReason::class, 'createFromDiscriminatorValue'])),
            'staleSince' => fn(ParseNode $n) => $o->setStaleSince($n->getDateTimeValue()),
            'tags' => fn(ParseNode $n) => $o->setTags($n->getCollectionOfObjectValues([KnowledgeArticleTag::class, 'createFromDiscriminatorValue'])),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the helpdeskId property value. Helpdesk this article belongs to (ref: Helpdesk)
     * @return string|null
    */
    public function getHelpdeskId(): ?string {
        return $this->helpdeskId;
    }

    /**
     * Gets the helpfulCount property value. "Was this article helpful?" Yes votes from the public help center
     * @return float|null
    */
    public function getHelpfulCount(): ?float {
        return $this->helpfulCount;
    }

    /**
     * Gets the humanEditedAt property value. When a person last changed the title, body, collection or slug; null when never or after the article was handed to the agent
     * @return DateTime|null
    */
    public function getHumanEditedAt(): ?DateTime {
        return $this->humanEditedAt;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastVerifiedAt property value. When the verification sweep last verified the article
     * @return DateTime|null
    */
    public function getLastVerifiedAt(): ?DateTime {
        return $this->lastVerifiedAt;
    }

    /**
     * Gets the locale property value. Locale code
     * @return string|null
    */
    public function getLocale(): ?string {
        return $this->locale;
    }

    /**
     * Gets the neutralCount property value. "Was this article helpful?" neutral votes (the middle face) from the public help center
     * @return float|null
    */
    public function getNeutralCount(): ?float {
        return $this->neutralCount;
    }

    /**
     * Gets the notHelpfulCount property value. "Was this article helpful?" No votes from the public help center
     * @return float|null
    */
    public function getNotHelpfulCount(): ?float {
        return $this->notHelpfulCount;
    }

    /**
     * Gets the provenance property value. The evidence behind the current revision
     * @return array<KnowledgeProvenanceRef>|null
    */
    public function getProvenance(): ?array {
        return $this->provenance;
    }

    /**
     * Gets the publicUrl property value. The article's public help-center URL, once it is published and its helpdesk is served on a site or an active custom domain (ADR 0400 decision 12). Carried on single reads and writes, not on lists.
     * @return string|null
    */
    public function getPublicUrl(): ?string {
        return $this->publicUrl;
    }

    /**
     * Gets the published property value. The published property
     * @return bool|null
    */
    public function getPublished(): ?bool {
        return $this->published;
    }

    /**
     * Gets the revision property value. The current revision number
     * @return float|null
    */
    public function getRevision(): ?float {
        return $this->revision;
    }

    /**
     * Gets the seo property value. The article's search title, description and keywords
     * @return HelpPageSeo|null
    */
    public function getSeo(): ?HelpPageSeo {
        return $this->seo;
    }

    /**
     * Gets the slug property value. The slug property
     * @return string|null
    */
    public function getSlug(): ?string {
        return $this->slug;
    }

    /**
     * Gets the staleReasons property value. The staleReasons property
     * @return array<KnowledgeStaleReason>|null
    */
    public function getStaleReasons(): ?array {
        return $this->staleReasons;
    }

    /**
     * Gets the staleSince property value. When the verification sweep marked the article stale
     * @return DateTime|null
    */
    public function getStaleSince(): ?DateTime {
        return $this->staleSince;
    }

    /**
     * Gets the tags property value. The tags property
     * @return array<KnowledgeArticleTag>|null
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('agentManaged', $this->getAgentManaged());
        $writer->writeBooleanValue('archived', $this->getArchived());
        $writer->writeStringValue('associatedArticleId', $this->getAssociatedArticleId());
        $writer->writeEnumValue('audience', $this->getAudience());
        $writer->writeStringValue('authorId', $this->getAuthorId());
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeStringValue('category', $this->getCategory());
        $writer->writeStringValue('collectionId', $this->getCollectionId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('helpdeskId', $this->getHelpdeskId());
        $writer->writeFloatValue('helpfulCount', $this->getHelpfulCount());
        $writer->writeDateTimeValue('humanEditedAt', $this->getHumanEditedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('lastVerifiedAt', $this->getLastVerifiedAt());
        $writer->writeStringValue('locale', $this->getLocale());
        $writer->writeFloatValue('neutralCount', $this->getNeutralCount());
        $writer->writeFloatValue('notHelpfulCount', $this->getNotHelpfulCount());
        $writer->writeCollectionOfObjectValues('provenance', $this->getProvenance());
        $writer->writeStringValue('publicUrl', $this->getPublicUrl());
        $writer->writeBooleanValue('published', $this->getPublished());
        $writer->writeFloatValue('revision', $this->getRevision());
        $writer->writeObjectValue('seo', $this->getSeo());
        $writer->writeStringValue('slug', $this->getSlug());
        $writer->writeCollectionOfObjectValues('staleReasons', $this->getStaleReasons());
        $writer->writeDateTimeValue('staleSince', $this->getStaleSince());
        $writer->writeCollectionOfObjectValues('tags', $this->getTags());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the agentManaged property value. Created or adopted by the content agent
     * @param bool|null $value Value to set for the agentManaged property.
    */
    public function setAgentManaged(?bool $value): void {
        $this->agentManaged = $value;
    }

    /**
     * Sets the archived property value. The archived property
     * @param bool|null $value Value to set for the archived property.
    */
    public function setArchived(?bool $value): void {
        $this->archived = $value;
    }

    /**
     * Sets the associatedArticleId property value. Links localized variants of the same article (ref: KnowledgeArticle)
     * @param string|null $value Value to set for the associatedArticleId property.
    */
    public function setAssociatedArticleId(?string $value): void {
        $this->associatedArticleId = $value;
    }

    /**
     * Sets the audience property value. The audience property
     * @param KnowledgeArticleResponse_audience|null $value Value to set for the audience property.
    */
    public function setAudience(?KnowledgeArticleResponse_audience $value): void {
        $this->audience = $value;
    }

    /**
     * Sets the authorId property value. The person the article is credited to (ref: User); absent shows the content agent default author
     * @param string|null $value Value to set for the authorId property.
    */
    public function setAuthorId(?string $value): void {
        $this->authorId = $value;
    }

    /**
     * Sets the body property value. Markdown body
     * @param string|null $value Value to set for the body property.
    */
    public function setBody(?string $value): void {
        $this->body = $value;
    }

    /**
     * Sets the category property value. The category property
     * @param string|null $value Value to set for the category property.
    */
    public function setCategory(?string $value): void {
        $this->category = $value;
    }

    /**
     * Sets the collectionId property value. Collection this article belongs to (ref: KnowledgeCollection)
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
     * Sets the helpdeskId property value. Helpdesk this article belongs to (ref: Helpdesk)
     * @param string|null $value Value to set for the helpdeskId property.
    */
    public function setHelpdeskId(?string $value): void {
        $this->helpdeskId = $value;
    }

    /**
     * Sets the helpfulCount property value. "Was this article helpful?" Yes votes from the public help center
     * @param float|null $value Value to set for the helpfulCount property.
    */
    public function setHelpfulCount(?float $value): void {
        $this->helpfulCount = $value;
    }

    /**
     * Sets the humanEditedAt property value. When a person last changed the title, body, collection or slug; null when never or after the article was handed to the agent
     * @param DateTime|null $value Value to set for the humanEditedAt property.
    */
    public function setHumanEditedAt(?DateTime $value): void {
        $this->humanEditedAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastVerifiedAt property value. When the verification sweep last verified the article
     * @param DateTime|null $value Value to set for the lastVerifiedAt property.
    */
    public function setLastVerifiedAt(?DateTime $value): void {
        $this->lastVerifiedAt = $value;
    }

    /**
     * Sets the locale property value. Locale code
     * @param string|null $value Value to set for the locale property.
    */
    public function setLocale(?string $value): void {
        $this->locale = $value;
    }

    /**
     * Sets the neutralCount property value. "Was this article helpful?" neutral votes (the middle face) from the public help center
     * @param float|null $value Value to set for the neutralCount property.
    */
    public function setNeutralCount(?float $value): void {
        $this->neutralCount = $value;
    }

    /**
     * Sets the notHelpfulCount property value. "Was this article helpful?" No votes from the public help center
     * @param float|null $value Value to set for the notHelpfulCount property.
    */
    public function setNotHelpfulCount(?float $value): void {
        $this->notHelpfulCount = $value;
    }

    /**
     * Sets the provenance property value. The evidence behind the current revision
     * @param array<KnowledgeProvenanceRef>|null $value Value to set for the provenance property.
    */
    public function setProvenance(?array $value): void {
        $this->provenance = $value;
    }

    /**
     * Sets the publicUrl property value. The article's public help-center URL, once it is published and its helpdesk is served on a site or an active custom domain (ADR 0400 decision 12). Carried on single reads and writes, not on lists.
     * @param string|null $value Value to set for the publicUrl property.
    */
    public function setPublicUrl(?string $value): void {
        $this->publicUrl = $value;
    }

    /**
     * Sets the published property value. The published property
     * @param bool|null $value Value to set for the published property.
    */
    public function setPublished(?bool $value): void {
        $this->published = $value;
    }

    /**
     * Sets the revision property value. The current revision number
     * @param float|null $value Value to set for the revision property.
    */
    public function setRevision(?float $value): void {
        $this->revision = $value;
    }

    /**
     * Sets the seo property value. The article's search title, description and keywords
     * @param HelpPageSeo|null $value Value to set for the seo property.
    */
    public function setSeo(?HelpPageSeo $value): void {
        $this->seo = $value;
    }

    /**
     * Sets the slug property value. The slug property
     * @param string|null $value Value to set for the slug property.
    */
    public function setSlug(?string $value): void {
        $this->slug = $value;
    }

    /**
     * Sets the staleReasons property value. The staleReasons property
     * @param array<KnowledgeStaleReason>|null $value Value to set for the staleReasons property.
    */
    public function setStaleReasons(?array $value): void {
        $this->staleReasons = $value;
    }

    /**
     * Sets the staleSince property value. When the verification sweep marked the article stale
     * @param DateTime|null $value Value to set for the staleSince property.
    */
    public function setStaleSince(?DateTime $value): void {
        $this->staleSince = $value;
    }

    /**
     * Sets the tags property value. The tags property
     * @param array<KnowledgeArticleTag>|null $value Value to set for the tags property.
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

}
