<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class BlogInternalLinkSuggestion implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $anchor The phrase to link: the target’s focus keyword or title
    */
    private ?string $anchor = null;
    
    /**
     * @var bool|null $anchorInDraft Whether the anchor already appears in the draft, word for word
    */
    private ?bool $anchorInDraft = null;
    
    /**
     * @var BlogInternalLinkSuggestion_basis|null $basis `similarity`: nearest by content; `taxonomy`: shares a category or tag (the fallback when the index has nothing)
    */
    private ?BlogInternalLinkSuggestion_basis $basis = null;
    
    /**
     * @var string|null $blogPostId The blogPostId property
    */
    private ?string $blogPostId = null;
    
    /**
     * @var string|null $slug The slug property
    */
    private ?string $slug = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * @var string|null $url The post’s canonical URL
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new BlogInternalLinkSuggestion and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BlogInternalLinkSuggestion
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BlogInternalLinkSuggestion {
        return new BlogInternalLinkSuggestion();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the anchor property value. The phrase to link: the target’s focus keyword or title
     * @return string|null
    */
    public function getAnchor(): ?string {
        return $this->anchor;
    }

    /**
     * Gets the anchorInDraft property value. Whether the anchor already appears in the draft, word for word
     * @return bool|null
    */
    public function getAnchorInDraft(): ?bool {
        return $this->anchorInDraft;
    }

    /**
     * Gets the basis property value. `similarity`: nearest by content; `taxonomy`: shares a category or tag (the fallback when the index has nothing)
     * @return BlogInternalLinkSuggestion_basis|null
    */
    public function getBasis(): ?BlogInternalLinkSuggestion_basis {
        return $this->basis;
    }

    /**
     * Gets the blogPostId property value. The blogPostId property
     * @return string|null
    */
    public function getBlogPostId(): ?string {
        return $this->blogPostId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'anchor' => fn(ParseNode $n) => $o->setAnchor($n->getStringValue()),
            'anchorInDraft' => fn(ParseNode $n) => $o->setAnchorInDraft($n->getBooleanValue()),
            'basis' => fn(ParseNode $n) => $o->setBasis($n->getEnumValue(BlogInternalLinkSuggestion_basis::class)),
            'blogPostId' => fn(ParseNode $n) => $o->setBlogPostId($n->getStringValue()),
            'slug' => fn(ParseNode $n) => $o->setSlug($n->getStringValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
        ];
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
     * Gets the url property value. The post’s canonical URL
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
        $writer->writeStringValue('anchor', $this->getAnchor());
        $writer->writeBooleanValue('anchorInDraft', $this->getAnchorInDraft());
        $writer->writeEnumValue('basis', $this->getBasis());
        $writer->writeStringValue('blogPostId', $this->getBlogPostId());
        $writer->writeStringValue('slug', $this->getSlug());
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
     * Sets the anchor property value. The phrase to link: the target’s focus keyword or title
     * @param string|null $value Value to set for the anchor property.
    */
    public function setAnchor(?string $value): void {
        $this->anchor = $value;
    }

    /**
     * Sets the anchorInDraft property value. Whether the anchor already appears in the draft, word for word
     * @param bool|null $value Value to set for the anchorInDraft property.
    */
    public function setAnchorInDraft(?bool $value): void {
        $this->anchorInDraft = $value;
    }

    /**
     * Sets the basis property value. `similarity`: nearest by content; `taxonomy`: shares a category or tag (the fallback when the index has nothing)
     * @param BlogInternalLinkSuggestion_basis|null $value Value to set for the basis property.
    */
    public function setBasis(?BlogInternalLinkSuggestion_basis $value): void {
        $this->basis = $value;
    }

    /**
     * Sets the blogPostId property value. The blogPostId property
     * @param string|null $value Value to set for the blogPostId property.
    */
    public function setBlogPostId(?string $value): void {
        $this->blogPostId = $value;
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

    /**
     * Sets the url property value. The post’s canonical URL
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

}
