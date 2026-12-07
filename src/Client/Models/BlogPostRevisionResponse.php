<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class BlogPostRevisionResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var string|null $actorUserId The actorUserId property
    */
    private ?string $actorUserId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $excerpt The excerpt property
    */
    private ?string $excerpt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $markdown The body as Markdown, for diffs
    */
    private ?string $markdown = null;
    
    /**
     * @var string|null $postId The postId property
    */
    private ?string $postId = null;
    
    /**
     * @var float|null $postRevision The postRevision property
    */
    private ?float $postRevision = null;
    
    /**
     * @var BlogPostRevisionResponse_reason|null $reason The reason property
    */
    private ?BlogPostRevisionResponse_reason $reason = null;
    
    /**
     * @var string|null $slug The slug property
    */
    private ?string $slug = null;
    
    /**
     * @var BlogPostRevisionResponse_source|null $source The source property
    */
    private ?BlogPostRevisionResponse_source $source = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new BlogPostRevisionResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BlogPostRevisionResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BlogPostRevisionResponse {
        return new BlogPostRevisionResponse();
    }

    /**
     * Gets the actorUserId property value. The actorUserId property
     * @return string|null
    */
    public function getActorUserId(): ?string {
        return $this->actorUserId;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'actorUserId' => fn(ParseNode $n) => $o->setActorUserId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'excerpt' => fn(ParseNode $n) => $o->setExcerpt($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'markdown' => fn(ParseNode $n) => $o->setMarkdown($n->getStringValue()),
            'postId' => fn(ParseNode $n) => $o->setPostId($n->getStringValue()),
            'postRevision' => fn(ParseNode $n) => $o->setPostRevision($n->getFloatValue()),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getEnumValue(BlogPostRevisionResponse_reason::class)),
            'slug' => fn(ParseNode $n) => $o->setSlug($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(BlogPostRevisionResponse_source::class)),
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
     * Gets the markdown property value. The body as Markdown, for diffs
     * @return string|null
    */
    public function getMarkdown(): ?string {
        return $this->markdown;
    }

    /**
     * Gets the postId property value. The postId property
     * @return string|null
    */
    public function getPostId(): ?string {
        return $this->postId;
    }

    /**
     * Gets the postRevision property value. The postRevision property
     * @return float|null
    */
    public function getPostRevision(): ?float {
        return $this->postRevision;
    }

    /**
     * Gets the reason property value. The reason property
     * @return BlogPostRevisionResponse_reason|null
    */
    public function getReason(): ?BlogPostRevisionResponse_reason {
        return $this->reason;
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
     * @return BlogPostRevisionResponse_source|null
    */
    public function getSource(): ?BlogPostRevisionResponse_source {
        return $this->source;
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
        $writer->writeStringValue('actorUserId', $this->getActorUserId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('excerpt', $this->getExcerpt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('markdown', $this->getMarkdown());
        $writer->writeStringValue('postId', $this->getPostId());
        $writer->writeFloatValue('postRevision', $this->getPostRevision());
        $writer->writeEnumValue('reason', $this->getReason());
        $writer->writeStringValue('slug', $this->getSlug());
        $writer->writeEnumValue('source', $this->getSource());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the actorUserId property value. The actorUserId property
     * @param string|null $value Value to set for the actorUserId property.
    */
    public function setActorUserId(?string $value): void {
        $this->actorUserId = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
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
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the markdown property value. The body as Markdown, for diffs
     * @param string|null $value Value to set for the markdown property.
    */
    public function setMarkdown(?string $value): void {
        $this->markdown = $value;
    }

    /**
     * Sets the postId property value. The postId property
     * @param string|null $value Value to set for the postId property.
    */
    public function setPostId(?string $value): void {
        $this->postId = $value;
    }

    /**
     * Sets the postRevision property value. The postRevision property
     * @param float|null $value Value to set for the postRevision property.
    */
    public function setPostRevision(?float $value): void {
        $this->postRevision = $value;
    }

    /**
     * Sets the reason property value. The reason property
     * @param BlogPostRevisionResponse_reason|null $value Value to set for the reason property.
    */
    public function setReason(?BlogPostRevisionResponse_reason $value): void {
        $this->reason = $value;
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
     * @param BlogPostRevisionResponse_source|null $value Value to set for the source property.
    */
    public function setSource(?BlogPostRevisionResponse_source $value): void {
        $this->source = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

}
