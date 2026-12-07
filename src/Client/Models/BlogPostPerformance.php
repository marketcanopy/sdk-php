<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class BlogPostPerformance implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $available The available property
    */
    private ?bool $available = null;
    
    /**
     * @var string|null $blogPostId The blogPostId property
    */
    private ?string $blogPostId = null;
    
    /**
     * @var string|null $message Why it is unavailable, for display
    */
    private ?string $message = null;
    
    /**
     * @var array<BlogPagePerformance>|null $pages Each covered URL of the post: the canonical, other delivery modes and the sources of its redirects
    */
    private ?array $pages = null;
    
    /**
     * @var DateTime|null $previousWindowEnd The previousWindowEnd property
    */
    private ?DateTime $previousWindowEnd = null;
    
    /**
     * @var DateTime|null $previousWindowStart The previousWindowStart property
    */
    private ?DateTime $previousWindowStart = null;
    
    /**
     * @var string|null $propertyId The Search Console property read
    */
    private ?string $propertyId = null;
    
    /**
     * @var array<BlogQueryPerformance>|null $queries Queries across every covered URL, by impressions
    */
    private ?array $queries = null;
    
    /**
     * @var BlogPostPerformance_reason|null $reason The reason property
    */
    private ?BlogPostPerformance_reason $reason = null;
    
    /**
     * @var BlogPagePerformance|null $totals Every covered URL of the post together
    */
    private ?BlogPagePerformance $totals = null;
    
    /**
     * @var DateTime|null $windowEnd The windowEnd property
    */
    private ?DateTime $windowEnd = null;
    
    /**
     * @var DateTime|null $windowStart The windowStart property
    */
    private ?DateTime $windowStart = null;
    
    /**
     * Instantiates a new BlogPostPerformance and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BlogPostPerformance
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BlogPostPerformance {
        return new BlogPostPerformance();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the available property value. The available property
     * @return bool|null
    */
    public function getAvailable(): ?bool {
        return $this->available;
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
            'available' => fn(ParseNode $n) => $o->setAvailable($n->getBooleanValue()),
            'blogPostId' => fn(ParseNode $n) => $o->setBlogPostId($n->getStringValue()),
            'message' => fn(ParseNode $n) => $o->setMessage($n->getStringValue()),
            'pages' => fn(ParseNode $n) => $o->setPages($n->getCollectionOfObjectValues([BlogPagePerformance::class, 'createFromDiscriminatorValue'])),
            'previousWindowEnd' => fn(ParseNode $n) => $o->setPreviousWindowEnd($n->getDateTimeValue()),
            'previousWindowStart' => fn(ParseNode $n) => $o->setPreviousWindowStart($n->getDateTimeValue()),
            'propertyId' => fn(ParseNode $n) => $o->setPropertyId($n->getStringValue()),
            'queries' => fn(ParseNode $n) => $o->setQueries($n->getCollectionOfObjectValues([BlogQueryPerformance::class, 'createFromDiscriminatorValue'])),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getEnumValue(BlogPostPerformance_reason::class)),
            'totals' => fn(ParseNode $n) => $o->setTotals($n->getObjectValue([BlogPagePerformance::class, 'createFromDiscriminatorValue'])),
            'windowEnd' => fn(ParseNode $n) => $o->setWindowEnd($n->getDateTimeValue()),
            'windowStart' => fn(ParseNode $n) => $o->setWindowStart($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the message property value. Why it is unavailable, for display
     * @return string|null
    */
    public function getMessage(): ?string {
        return $this->message;
    }

    /**
     * Gets the pages property value. Each covered URL of the post: the canonical, other delivery modes and the sources of its redirects
     * @return array<BlogPagePerformance>|null
    */
    public function getPages(): ?array {
        return $this->pages;
    }

    /**
     * Gets the previousWindowEnd property value. The previousWindowEnd property
     * @return DateTime|null
    */
    public function getPreviousWindowEnd(): ?DateTime {
        return $this->previousWindowEnd;
    }

    /**
     * Gets the previousWindowStart property value. The previousWindowStart property
     * @return DateTime|null
    */
    public function getPreviousWindowStart(): ?DateTime {
        return $this->previousWindowStart;
    }

    /**
     * Gets the propertyId property value. The Search Console property read
     * @return string|null
    */
    public function getPropertyId(): ?string {
        return $this->propertyId;
    }

    /**
     * Gets the queries property value. Queries across every covered URL, by impressions
     * @return array<BlogQueryPerformance>|null
    */
    public function getQueries(): ?array {
        return $this->queries;
    }

    /**
     * Gets the reason property value. The reason property
     * @return BlogPostPerformance_reason|null
    */
    public function getReason(): ?BlogPostPerformance_reason {
        return $this->reason;
    }

    /**
     * Gets the totals property value. Every covered URL of the post together
     * @return BlogPagePerformance|null
    */
    public function getTotals(): ?BlogPagePerformance {
        return $this->totals;
    }

    /**
     * Gets the windowEnd property value. The windowEnd property
     * @return DateTime|null
    */
    public function getWindowEnd(): ?DateTime {
        return $this->windowEnd;
    }

    /**
     * Gets the windowStart property value. The windowStart property
     * @return DateTime|null
    */
    public function getWindowStart(): ?DateTime {
        return $this->windowStart;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('available', $this->getAvailable());
        $writer->writeStringValue('blogPostId', $this->getBlogPostId());
        $writer->writeStringValue('message', $this->getMessage());
        $writer->writeCollectionOfObjectValues('pages', $this->getPages());
        $writer->writeDateTimeValue('previousWindowEnd', $this->getPreviousWindowEnd());
        $writer->writeDateTimeValue('previousWindowStart', $this->getPreviousWindowStart());
        $writer->writeStringValue('propertyId', $this->getPropertyId());
        $writer->writeCollectionOfObjectValues('queries', $this->getQueries());
        $writer->writeEnumValue('reason', $this->getReason());
        $writer->writeObjectValue('totals', $this->getTotals());
        $writer->writeDateTimeValue('windowEnd', $this->getWindowEnd());
        $writer->writeDateTimeValue('windowStart', $this->getWindowStart());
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
     * Sets the available property value. The available property
     * @param bool|null $value Value to set for the available property.
    */
    public function setAvailable(?bool $value): void {
        $this->available = $value;
    }

    /**
     * Sets the blogPostId property value. The blogPostId property
     * @param string|null $value Value to set for the blogPostId property.
    */
    public function setBlogPostId(?string $value): void {
        $this->blogPostId = $value;
    }

    /**
     * Sets the message property value. Why it is unavailable, for display
     * @param string|null $value Value to set for the message property.
    */
    public function setMessage(?string $value): void {
        $this->message = $value;
    }

    /**
     * Sets the pages property value. Each covered URL of the post: the canonical, other delivery modes and the sources of its redirects
     * @param array<BlogPagePerformance>|null $value Value to set for the pages property.
    */
    public function setPages(?array $value): void {
        $this->pages = $value;
    }

    /**
     * Sets the previousWindowEnd property value. The previousWindowEnd property
     * @param DateTime|null $value Value to set for the previousWindowEnd property.
    */
    public function setPreviousWindowEnd(?DateTime $value): void {
        $this->previousWindowEnd = $value;
    }

    /**
     * Sets the previousWindowStart property value. The previousWindowStart property
     * @param DateTime|null $value Value to set for the previousWindowStart property.
    */
    public function setPreviousWindowStart(?DateTime $value): void {
        $this->previousWindowStart = $value;
    }

    /**
     * Sets the propertyId property value. The Search Console property read
     * @param string|null $value Value to set for the propertyId property.
    */
    public function setPropertyId(?string $value): void {
        $this->propertyId = $value;
    }

    /**
     * Sets the queries property value. Queries across every covered URL, by impressions
     * @param array<BlogQueryPerformance>|null $value Value to set for the queries property.
    */
    public function setQueries(?array $value): void {
        $this->queries = $value;
    }

    /**
     * Sets the reason property value. The reason property
     * @param BlogPostPerformance_reason|null $value Value to set for the reason property.
    */
    public function setReason(?BlogPostPerformance_reason $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the totals property value. Every covered URL of the post together
     * @param BlogPagePerformance|null $value Value to set for the totals property.
    */
    public function setTotals(?BlogPagePerformance $value): void {
        $this->totals = $value;
    }

    /**
     * Sets the windowEnd property value. The windowEnd property
     * @param DateTime|null $value Value to set for the windowEnd property.
    */
    public function setWindowEnd(?DateTime $value): void {
        $this->windowEnd = $value;
    }

    /**
     * Sets the windowStart property value. The windowStart property
     * @param DateTime|null $value Value to set for the windowStart property.
    */
    public function setWindowStart(?DateTime $value): void {
        $this->windowStart = $value;
    }

}
