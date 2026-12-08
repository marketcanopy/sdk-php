<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class CreateKnowledgeArticle implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $associatedArticleId Links localized variants of the same article (ref: KnowledgeArticle)
    */
    private ?string $associatedArticleId = null;
    
    /**
     * @var CreateKnowledgeArticle_audience|null $audience Who the article is for (ADR 0562). Defaults to end_user.
    */
    private ?CreateKnowledgeArticle_audience $audience = null;
    
    /**
     * @var string|null $authorId The person the article is credited to on the help center (ref: User, an active member of the organization). On create it defaults to the person creating it; null clears it, and an article with no author is credited to the content agent's default author.
    */
    private ?string $authorId = null;
    
    /**
     * @var string|null $body Markdown body, stored as-is
    */
    private ?string $body = null;
    
    /**
     * @var string|null $category Optional category label for browse/filter
    */
    private ?string $category = null;
    
    /**
     * @var string|null $collectionId Collection this article belongs to (ref: KnowledgeCollection)
    */
    private ?string $collectionId = null;
    
    /**
     * @var string|null $helpdeskId Helpdesk this article belongs to (ref: Helpdesk)
    */
    private ?string $helpdeskId = null;
    
    /**
     * @var string|null $locale Locale code for this article variant. Defaults to the helpdesk default locale (or "en") when omitted.
    */
    private ?string $locale = null;
    
    /**
     * @var bool|null $published Whether the article is published (publicly visible)
    */
    private ?bool $published = null;
    
    /**
     * @var CreateKnowledgeArticle_seo|null $seo The page's search title, description and keywords; never its content. null clears it
    */
    private ?CreateKnowledgeArticle_seo $seo = null;
    
    /**
     * @var string|null $slug Slug, unique per org (lowercase, alnum + hyphen)
    */
    private ?string $slug = null;
    
    /**
     * @var array<string>|null $tags Tag labels as authored. The server slugifies each label, de-duplicates by slug, and stores tags as { slug, label } pairs.
    */
    private ?array $tags = null;
    
    /**
     * @var string|null $title Article title
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new CreateKnowledgeArticle and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setPublished(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateKnowledgeArticle
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateKnowledgeArticle {
        return new CreateKnowledgeArticle();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the associatedArticleId property value. Links localized variants of the same article (ref: KnowledgeArticle)
     * @return string|null
    */
    public function getAssociatedArticleId(): ?string {
        return $this->associatedArticleId;
    }

    /**
     * Gets the audience property value. Who the article is for (ADR 0562). Defaults to end_user.
     * @return CreateKnowledgeArticle_audience|null
    */
    public function getAudience(): ?CreateKnowledgeArticle_audience {
        return $this->audience;
    }

    /**
     * Gets the authorId property value. The person the article is credited to on the help center (ref: User, an active member of the organization). On create it defaults to the person creating it; null clears it, and an article with no author is credited to the content agent's default author.
     * @return string|null
    */
    public function getAuthorId(): ?string {
        return $this->authorId;
    }

    /**
     * Gets the body property value. Markdown body, stored as-is
     * @return string|null
    */
    public function getBody(): ?string {
        return $this->body;
    }

    /**
     * Gets the category property value. Optional category label for browse/filter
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'associatedArticleId' => fn(ParseNode $n) => $o->setAssociatedArticleId($n->getStringValue()),
            'audience' => fn(ParseNode $n) => $o->setAudience($n->getEnumValue(CreateKnowledgeArticle_audience::class)),
            'authorId' => fn(ParseNode $n) => $o->setAuthorId($n->getStringValue()),
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'category' => fn(ParseNode $n) => $o->setCategory($n->getStringValue()),
            'collectionId' => fn(ParseNode $n) => $o->setCollectionId($n->getStringValue()),
            'helpdeskId' => fn(ParseNode $n) => $o->setHelpdeskId($n->getStringValue()),
            'locale' => fn(ParseNode $n) => $o->setLocale($n->getStringValue()),
            'published' => fn(ParseNode $n) => $o->setPublished($n->getBooleanValue()),
            'seo' => fn(ParseNode $n) => $o->setSeo($n->getObjectValue([CreateKnowledgeArticle_seo::class, 'createFromDiscriminatorValue'])),
            'slug' => fn(ParseNode $n) => $o->setSlug($n->getStringValue()),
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
     * Gets the helpdeskId property value. Helpdesk this article belongs to (ref: Helpdesk)
     * @return string|null
    */
    public function getHelpdeskId(): ?string {
        return $this->helpdeskId;
    }

    /**
     * Gets the locale property value. Locale code for this article variant. Defaults to the helpdesk default locale (or "en") when omitted.
     * @return string|null
    */
    public function getLocale(): ?string {
        return $this->locale;
    }

    /**
     * Gets the published property value. Whether the article is published (publicly visible)
     * @return bool|null
    */
    public function getPublished(): ?bool {
        return $this->published;
    }

    /**
     * Gets the seo property value. The page's search title, description and keywords; never its content. null clears it
     * @return CreateKnowledgeArticle_seo|null
    */
    public function getSeo(): ?CreateKnowledgeArticle_seo {
        return $this->seo;
    }

    /**
     * Gets the slug property value. Slug, unique per org (lowercase, alnum + hyphen)
     * @return string|null
    */
    public function getSlug(): ?string {
        return $this->slug;
    }

    /**
     * Gets the tags property value. Tag labels as authored. The server slugifies each label, de-duplicates by slug, and stores tags as { slug, label } pairs.
     * @return array<string>|null
    */
    public function getTags(): ?array {
        return $this->tags;
    }

    /**
     * Gets the title property value. Article title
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
        $writer->writeStringValue('associatedArticleId', $this->getAssociatedArticleId());
        $writer->writeEnumValue('audience', $this->getAudience());
        $writer->writeStringValue('authorId', $this->getAuthorId());
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeStringValue('category', $this->getCategory());
        $writer->writeStringValue('collectionId', $this->getCollectionId());
        $writer->writeStringValue('helpdeskId', $this->getHelpdeskId());
        $writer->writeStringValue('locale', $this->getLocale());
        $writer->writeBooleanValue('published', $this->getPublished());
        $writer->writeObjectValue('seo', $this->getSeo());
        $writer->writeStringValue('slug', $this->getSlug());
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
     * Sets the associatedArticleId property value. Links localized variants of the same article (ref: KnowledgeArticle)
     * @param string|null $value Value to set for the associatedArticleId property.
    */
    public function setAssociatedArticleId(?string $value): void {
        $this->associatedArticleId = $value;
    }

    /**
     * Sets the audience property value. Who the article is for (ADR 0562). Defaults to end_user.
     * @param CreateKnowledgeArticle_audience|null $value Value to set for the audience property.
    */
    public function setAudience(?CreateKnowledgeArticle_audience $value): void {
        $this->audience = $value;
    }

    /**
     * Sets the authorId property value. The person the article is credited to on the help center (ref: User, an active member of the organization). On create it defaults to the person creating it; null clears it, and an article with no author is credited to the content agent's default author.
     * @param string|null $value Value to set for the authorId property.
    */
    public function setAuthorId(?string $value): void {
        $this->authorId = $value;
    }

    /**
     * Sets the body property value. Markdown body, stored as-is
     * @param string|null $value Value to set for the body property.
    */
    public function setBody(?string $value): void {
        $this->body = $value;
    }

    /**
     * Sets the category property value. Optional category label for browse/filter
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
     * Sets the helpdeskId property value. Helpdesk this article belongs to (ref: Helpdesk)
     * @param string|null $value Value to set for the helpdeskId property.
    */
    public function setHelpdeskId(?string $value): void {
        $this->helpdeskId = $value;
    }

    /**
     * Sets the locale property value. Locale code for this article variant. Defaults to the helpdesk default locale (or "en") when omitted.
     * @param string|null $value Value to set for the locale property.
    */
    public function setLocale(?string $value): void {
        $this->locale = $value;
    }

    /**
     * Sets the published property value. Whether the article is published (publicly visible)
     * @param bool|null $value Value to set for the published property.
    */
    public function setPublished(?bool $value): void {
        $this->published = $value;
    }

    /**
     * Sets the seo property value. The page's search title, description and keywords; never its content. null clears it
     * @param CreateKnowledgeArticle_seo|null $value Value to set for the seo property.
    */
    public function setSeo(?CreateKnowledgeArticle_seo $value): void {
        $this->seo = $value;
    }

    /**
     * Sets the slug property value. Slug, unique per org (lowercase, alnum + hyphen)
     * @param string|null $value Value to set for the slug property.
    */
    public function setSlug(?string $value): void {
        $this->slug = $value;
    }

    /**
     * Sets the tags property value. Tag labels as authored. The server slugifies each label, de-duplicates by slug, and stores tags as { slug, label } pairs.
     * @param array<string>|null $value Value to set for the tags property.
    */
    public function setTags(?array $value): void {
        $this->tags = $value;
    }

    /**
     * Sets the title property value. Article title
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

}
