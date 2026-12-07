<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class BlogPostResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $authorIds The authorIds property
    */
    private ?array $authorIds = null;
    
    /**
     * @var string|null $blogId The blogId property
    */
    private ?string $blogId = null;
    
    /**
     * @var string|null $canonicalUrl The canonical URL the post is (or will be) served at
    */
    private ?string $canonicalUrl = null;
    
    /**
     * @var array<string>|null $categoryIds The categoryIds property
    */
    private ?array $categoryIds = null;
    
    /**
     * @var BlogPostResponse_content|null $content Tiptap JSON document
    */
    private ?BlogPostResponse_content $content = null;
    
    /**
     * @var DateTime|null $contentUpdatedAt The contentUpdatedAt property
    */
    private ?DateTime $contentUpdatedAt = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $excerpt The excerpt property
    */
    private ?string $excerpt = null;
    
    /**
     * @var BlogPostFeaturedImageResponse|null $featuredImage The featuredImage property
    */
    private ?BlogPostFeaturedImageResponse $featuredImage = null;
    
    /**
     * @var string|null $html Sanitized HTML rendered at write
    */
    private ?string $html = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $mktAgentItemId The mktAgentItemId property
    */
    private ?string $mktAgentItemId = null;
    
    /**
     * @var DateTime|null $publishedAt The publishedAt property
    */
    private ?DateTime $publishedAt = null;
    
    /**
     * @var BlogPostPublishFailure|null $publishFailure The publishFailure property
    */
    private ?BlogPostPublishFailure $publishFailure = null;
    
    /**
     * @var float|null $readingMinutes The readingMinutes property
    */
    private ?float $readingMinutes = null;
    
    /**
     * @var float|null $revision The revision property
    */
    private ?float $revision = null;
    
    /**
     * @var DateTime|null $scheduledAt The scheduledAt property
    */
    private ?DateTime $scheduledAt = null;
    
    /**
     * @var BlogPostResponse_schemaType|null $schemaType The schemaType property
    */
    private ?BlogPostResponse_schemaType $schemaType = null;
    
    /**
     * @var BlogPostSeoResponse|null $seo The seo property
    */
    private ?BlogPostSeoResponse $seo = null;
    
    /**
     * @var string|null $slug The slug property
    */
    private ?string $slug = null;
    
    /**
     * @var BlogPostResponse_source|null $source The source property
    */
    private ?BlogPostResponse_source $source = null;
    
    /**
     * @var BlogPostResponse_status|null $status The status property
    */
    private ?BlogPostResponse_status $status = null;
    
    /**
     * @var array<string>|null $tagIds The tagIds property
    */
    private ?array $tagIds = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new BlogPostResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BlogPostResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BlogPostResponse {
        return new BlogPostResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the authorIds property value. The authorIds property
     * @return array<string>|null
    */
    public function getAuthorIds(): ?array {
        return $this->authorIds;
    }

    /**
     * Gets the blogId property value. The blogId property
     * @return string|null
    */
    public function getBlogId(): ?string {
        return $this->blogId;
    }

    /**
     * Gets the canonicalUrl property value. The canonical URL the post is (or will be) served at
     * @return string|null
    */
    public function getCanonicalUrl(): ?string {
        return $this->canonicalUrl;
    }

    /**
     * Gets the categoryIds property value. The categoryIds property
     * @return array<string>|null
    */
    public function getCategoryIds(): ?array {
        return $this->categoryIds;
    }

    /**
     * Gets the content property value. Tiptap JSON document
     * @return BlogPostResponse_content|null
    */
    public function getContent(): ?BlogPostResponse_content {
        return $this->content;
    }

    /**
     * Gets the contentUpdatedAt property value. The contentUpdatedAt property
     * @return DateTime|null
    */
    public function getContentUpdatedAt(): ?DateTime {
        return $this->contentUpdatedAt;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the excerpt property value. The excerpt property
     * @return string|null
    */
    public function getExcerpt(): ?string {
        return $this->excerpt;
    }

    /**
     * Gets the featuredImage property value. The featuredImage property
     * @return BlogPostFeaturedImageResponse|null
    */
    public function getFeaturedImage(): ?BlogPostFeaturedImageResponse {
        return $this->featuredImage;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'authorIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAuthorIds($val);
            },
            'blogId' => fn(ParseNode $n) => $o->setBlogId($n->getStringValue()),
            'canonicalUrl' => fn(ParseNode $n) => $o->setCanonicalUrl($n->getStringValue()),
            'categoryIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setCategoryIds($val);
            },
            'content' => fn(ParseNode $n) => $o->setContent($n->getObjectValue([BlogPostResponse_content::class, 'createFromDiscriminatorValue'])),
            'contentUpdatedAt' => fn(ParseNode $n) => $o->setContentUpdatedAt($n->getDateTimeValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'excerpt' => fn(ParseNode $n) => $o->setExcerpt($n->getStringValue()),
            'featuredImage' => fn(ParseNode $n) => $o->setFeaturedImage($n->getObjectValue([BlogPostFeaturedImageResponse::class, 'createFromDiscriminatorValue'])),
            'html' => fn(ParseNode $n) => $o->setHtml($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'mktAgentItemId' => fn(ParseNode $n) => $o->setMktAgentItemId($n->getStringValue()),
            'publishedAt' => fn(ParseNode $n) => $o->setPublishedAt($n->getDateTimeValue()),
            'publishFailure' => fn(ParseNode $n) => $o->setPublishFailure($n->getObjectValue([BlogPostPublishFailure::class, 'createFromDiscriminatorValue'])),
            'readingMinutes' => fn(ParseNode $n) => $o->setReadingMinutes($n->getFloatValue()),
            'revision' => fn(ParseNode $n) => $o->setRevision($n->getFloatValue()),
            'scheduledAt' => fn(ParseNode $n) => $o->setScheduledAt($n->getDateTimeValue()),
            'schemaType' => fn(ParseNode $n) => $o->setSchemaType($n->getEnumValue(BlogPostResponse_schemaType::class)),
            'seo' => fn(ParseNode $n) => $o->setSeo($n->getObjectValue([BlogPostSeoResponse::class, 'createFromDiscriminatorValue'])),
            'slug' => fn(ParseNode $n) => $o->setSlug($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(BlogPostResponse_source::class)),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(BlogPostResponse_status::class)),
            'tagIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTagIds($val);
            },
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the html property value. Sanitized HTML rendered at write
     * @return string|null
    */
    public function getHtml(): ?string {
        return $this->html;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the mktAgentItemId property value. The mktAgentItemId property
     * @return string|null
    */
    public function getMktAgentItemId(): ?string {
        return $this->mktAgentItemId;
    }

    /**
     * Gets the publishedAt property value. The publishedAt property
     * @return DateTime|null
    */
    public function getPublishedAt(): ?DateTime {
        return $this->publishedAt;
    }

    /**
     * Gets the publishFailure property value. The publishFailure property
     * @return BlogPostPublishFailure|null
    */
    public function getPublishFailure(): ?BlogPostPublishFailure {
        return $this->publishFailure;
    }

    /**
     * Gets the readingMinutes property value. The readingMinutes property
     * @return float|null
    */
    public function getReadingMinutes(): ?float {
        return $this->readingMinutes;
    }

    /**
     * Gets the revision property value. The revision property
     * @return float|null
    */
    public function getRevision(): ?float {
        return $this->revision;
    }

    /**
     * Gets the scheduledAt property value. The scheduledAt property
     * @return DateTime|null
    */
    public function getScheduledAt(): ?DateTime {
        return $this->scheduledAt;
    }

    /**
     * Gets the schemaType property value. The schemaType property
     * @return BlogPostResponse_schemaType|null
    */
    public function getSchemaType(): ?BlogPostResponse_schemaType {
        return $this->schemaType;
    }

    /**
     * Gets the seo property value. The seo property
     * @return BlogPostSeoResponse|null
    */
    public function getSeo(): ?BlogPostSeoResponse {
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
     * Gets the source property value. The source property
     * @return BlogPostResponse_source|null
    */
    public function getSource(): ?BlogPostResponse_source {
        return $this->source;
    }

    /**
     * Gets the status property value. The status property
     * @return BlogPostResponse_status|null
    */
    public function getStatus(): ?BlogPostResponse_status {
        return $this->status;
    }

    /**
     * Gets the tagIds property value. The tagIds property
     * @return array<string>|null
    */
    public function getTagIds(): ?array {
        return $this->tagIds;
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
        $writer->writeCollectionOfPrimitiveValues('authorIds', $this->getAuthorIds());
        $writer->writeStringValue('blogId', $this->getBlogId());
        $writer->writeStringValue('canonicalUrl', $this->getCanonicalUrl());
        $writer->writeCollectionOfPrimitiveValues('categoryIds', $this->getCategoryIds());
        $writer->writeObjectValue('content', $this->getContent());
        $writer->writeDateTimeValue('contentUpdatedAt', $this->getContentUpdatedAt());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('excerpt', $this->getExcerpt());
        $writer->writeObjectValue('featuredImage', $this->getFeaturedImage());
        $writer->writeStringValue('html', $this->getHtml());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('mktAgentItemId', $this->getMktAgentItemId());
        $writer->writeDateTimeValue('publishedAt', $this->getPublishedAt());
        $writer->writeObjectValue('publishFailure', $this->getPublishFailure());
        $writer->writeFloatValue('readingMinutes', $this->getReadingMinutes());
        $writer->writeFloatValue('revision', $this->getRevision());
        $writer->writeDateTimeValue('scheduledAt', $this->getScheduledAt());
        $writer->writeEnumValue('schemaType', $this->getSchemaType());
        $writer->writeObjectValue('seo', $this->getSeo());
        $writer->writeStringValue('slug', $this->getSlug());
        $writer->writeEnumValue('source', $this->getSource());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeCollectionOfPrimitiveValues('tagIds', $this->getTagIds());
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
     * Sets the authorIds property value. The authorIds property
     * @param array<string>|null $value Value to set for the authorIds property.
    */
    public function setAuthorIds(?array $value): void {
        $this->authorIds = $value;
    }

    /**
     * Sets the blogId property value. The blogId property
     * @param string|null $value Value to set for the blogId property.
    */
    public function setBlogId(?string $value): void {
        $this->blogId = $value;
    }

    /**
     * Sets the canonicalUrl property value. The canonical URL the post is (or will be) served at
     * @param string|null $value Value to set for the canonicalUrl property.
    */
    public function setCanonicalUrl(?string $value): void {
        $this->canonicalUrl = $value;
    }

    /**
     * Sets the categoryIds property value. The categoryIds property
     * @param array<string>|null $value Value to set for the categoryIds property.
    */
    public function setCategoryIds(?array $value): void {
        $this->categoryIds = $value;
    }

    /**
     * Sets the content property value. Tiptap JSON document
     * @param BlogPostResponse_content|null $value Value to set for the content property.
    */
    public function setContent(?BlogPostResponse_content $value): void {
        $this->content = $value;
    }

    /**
     * Sets the contentUpdatedAt property value. The contentUpdatedAt property
     * @param DateTime|null $value Value to set for the contentUpdatedAt property.
    */
    public function setContentUpdatedAt(?DateTime $value): void {
        $this->contentUpdatedAt = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the excerpt property value. The excerpt property
     * @param string|null $value Value to set for the excerpt property.
    */
    public function setExcerpt(?string $value): void {
        $this->excerpt = $value;
    }

    /**
     * Sets the featuredImage property value. The featuredImage property
     * @param BlogPostFeaturedImageResponse|null $value Value to set for the featuredImage property.
    */
    public function setFeaturedImage(?BlogPostFeaturedImageResponse $value): void {
        $this->featuredImage = $value;
    }

    /**
     * Sets the html property value. Sanitized HTML rendered at write
     * @param string|null $value Value to set for the html property.
    */
    public function setHtml(?string $value): void {
        $this->html = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the mktAgentItemId property value. The mktAgentItemId property
     * @param string|null $value Value to set for the mktAgentItemId property.
    */
    public function setMktAgentItemId(?string $value): void {
        $this->mktAgentItemId = $value;
    }

    /**
     * Sets the publishedAt property value. The publishedAt property
     * @param DateTime|null $value Value to set for the publishedAt property.
    */
    public function setPublishedAt(?DateTime $value): void {
        $this->publishedAt = $value;
    }

    /**
     * Sets the publishFailure property value. The publishFailure property
     * @param BlogPostPublishFailure|null $value Value to set for the publishFailure property.
    */
    public function setPublishFailure(?BlogPostPublishFailure $value): void {
        $this->publishFailure = $value;
    }

    /**
     * Sets the readingMinutes property value. The readingMinutes property
     * @param float|null $value Value to set for the readingMinutes property.
    */
    public function setReadingMinutes(?float $value): void {
        $this->readingMinutes = $value;
    }

    /**
     * Sets the revision property value. The revision property
     * @param float|null $value Value to set for the revision property.
    */
    public function setRevision(?float $value): void {
        $this->revision = $value;
    }

    /**
     * Sets the scheduledAt property value. The scheduledAt property
     * @param DateTime|null $value Value to set for the scheduledAt property.
    */
    public function setScheduledAt(?DateTime $value): void {
        $this->scheduledAt = $value;
    }

    /**
     * Sets the schemaType property value. The schemaType property
     * @param BlogPostResponse_schemaType|null $value Value to set for the schemaType property.
    */
    public function setSchemaType(?BlogPostResponse_schemaType $value): void {
        $this->schemaType = $value;
    }

    /**
     * Sets the seo property value. The seo property
     * @param BlogPostSeoResponse|null $value Value to set for the seo property.
    */
    public function setSeo(?BlogPostSeoResponse $value): void {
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
     * Sets the source property value. The source property
     * @param BlogPostResponse_source|null $value Value to set for the source property.
    */
    public function setSource(?BlogPostResponse_source $value): void {
        $this->source = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param BlogPostResponse_status|null $value Value to set for the status property.
    */
    public function setStatus(?BlogPostResponse_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the tagIds property value. The tagIds property
     * @param array<string>|null $value Value to set for the tagIds property.
    */
    public function setTagIds(?array $value): void {
        $this->tagIds = $value;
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
