<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class CreateBlogPost implements AdditionalDataHolder, Parsable 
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
     * @var array<string>|null $categoryIds The categoryIds property
    */
    private ?array $categoryIds = null;
    
    /**
     * @var CreateBlogPost_content|null $content Tiptap JSON (object) or, with contentFormat markdown, a string
    */
    private ?CreateBlogPost_content $content = null;
    
    /**
     * @var CreateBlogPost_contentFormat|null $contentFormat The contentFormat property
    */
    private ?CreateBlogPost_contentFormat $contentFormat = null;
    
    /**
     * @var string|null $excerpt The excerpt property
    */
    private ?string $excerpt = null;
    
    /**
     * @var CreateBlogPost_featuredImage|null $featuredImage The featuredImage property
    */
    private ?CreateBlogPost_featuredImage $featuredImage = null;
    
    /**
     * @var CreateBlogPost_schemaType|null $schemaType The schemaType property
    */
    private ?CreateBlogPost_schemaType $schemaType = null;
    
    /**
     * @var BlogPostSeo|null $seo The seo property
    */
    private ?BlogPostSeo $seo = null;
    
    /**
     * @var string|null $slug Unique per blog; derived from the title when omitted
    */
    private ?string $slug = null;
    
    /**
     * @var array<string>|null $tags Tag labels; created on the fly and de-duplicated by slug
    */
    private ?array $tags = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new CreateBlogPost and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setContentFormat(new CreateBlogPost_contentFormat('tiptap'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateBlogPost
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateBlogPost {
        return new CreateBlogPost();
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
     * Gets the categoryIds property value. The categoryIds property
     * @return array<string>|null
    */
    public function getCategoryIds(): ?array {
        return $this->categoryIds;
    }

    /**
     * Gets the content property value. Tiptap JSON (object) or, with contentFormat markdown, a string
     * @return CreateBlogPost_content|null
    */
    public function getContent(): ?CreateBlogPost_content {
        return $this->content;
    }

    /**
     * Gets the contentFormat property value. The contentFormat property
     * @return CreateBlogPost_contentFormat|null
    */
    public function getContentFormat(): ?CreateBlogPost_contentFormat {
        return $this->contentFormat;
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
     * @return CreateBlogPost_featuredImage|null
    */
    public function getFeaturedImage(): ?CreateBlogPost_featuredImage {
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
            'categoryIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setCategoryIds($val);
            },
            'content' => fn(ParseNode $n) => $o->setContent($n->getObjectValue([CreateBlogPost_content::class, 'createFromDiscriminatorValue'])),
            'contentFormat' => fn(ParseNode $n) => $o->setContentFormat($n->getEnumValue(CreateBlogPost_contentFormat::class)),
            'excerpt' => fn(ParseNode $n) => $o->setExcerpt($n->getStringValue()),
            'featuredImage' => fn(ParseNode $n) => $o->setFeaturedImage($n->getObjectValue([CreateBlogPost_featuredImage::class, 'createFromDiscriminatorValue'])),
            'schemaType' => fn(ParseNode $n) => $o->setSchemaType($n->getEnumValue(CreateBlogPost_schemaType::class)),
            'seo' => fn(ParseNode $n) => $o->setSeo($n->getObjectValue([BlogPostSeo::class, 'createFromDiscriminatorValue'])),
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
     * Gets the schemaType property value. The schemaType property
     * @return CreateBlogPost_schemaType|null
    */
    public function getSchemaType(): ?CreateBlogPost_schemaType {
        return $this->schemaType;
    }

    /**
     * Gets the seo property value. The seo property
     * @return BlogPostSeo|null
    */
    public function getSeo(): ?BlogPostSeo {
        return $this->seo;
    }

    /**
     * Gets the slug property value. Unique per blog; derived from the title when omitted
     * @return string|null
    */
    public function getSlug(): ?string {
        return $this->slug;
    }

    /**
     * Gets the tags property value. Tag labels; created on the fly and de-duplicated by slug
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
        $writer->writeCollectionOfPrimitiveValues('authorIds', $this->getAuthorIds());
        $writer->writeCollectionOfPrimitiveValues('categoryIds', $this->getCategoryIds());
        $writer->writeObjectValue('content', $this->getContent());
        $writer->writeEnumValue('contentFormat', $this->getContentFormat());
        $writer->writeStringValue('excerpt', $this->getExcerpt());
        $writer->writeObjectValue('featuredImage', $this->getFeaturedImage());
        $writer->writeEnumValue('schemaType', $this->getSchemaType());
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
     * Sets the authorIds property value. The authorIds property
     * @param array<string>|null $value Value to set for the authorIds property.
    */
    public function setAuthorIds(?array $value): void {
        $this->authorIds = $value;
    }

    /**
     * Sets the categoryIds property value. The categoryIds property
     * @param array<string>|null $value Value to set for the categoryIds property.
    */
    public function setCategoryIds(?array $value): void {
        $this->categoryIds = $value;
    }

    /**
     * Sets the content property value. Tiptap JSON (object) or, with contentFormat markdown, a string
     * @param CreateBlogPost_content|null $value Value to set for the content property.
    */
    public function setContent(?CreateBlogPost_content $value): void {
        $this->content = $value;
    }

    /**
     * Sets the contentFormat property value. The contentFormat property
     * @param CreateBlogPost_contentFormat|null $value Value to set for the contentFormat property.
    */
    public function setContentFormat(?CreateBlogPost_contentFormat $value): void {
        $this->contentFormat = $value;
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
     * @param CreateBlogPost_featuredImage|null $value Value to set for the featuredImage property.
    */
    public function setFeaturedImage(?CreateBlogPost_featuredImage $value): void {
        $this->featuredImage = $value;
    }

    /**
     * Sets the schemaType property value. The schemaType property
     * @param CreateBlogPost_schemaType|null $value Value to set for the schemaType property.
    */
    public function setSchemaType(?CreateBlogPost_schemaType $value): void {
        $this->schemaType = $value;
    }

    /**
     * Sets the seo property value. The seo property
     * @param BlogPostSeo|null $value Value to set for the seo property.
    */
    public function setSeo(?BlogPostSeo $value): void {
        $this->seo = $value;
    }

    /**
     * Sets the slug property value. Unique per blog; derived from the title when omitted
     * @param string|null $value Value to set for the slug property.
    */
    public function setSlug(?string $value): void {
        $this->slug = $value;
    }

    /**
     * Sets the tags property value. Tag labels; created on the fly and de-duplicated by slug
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
