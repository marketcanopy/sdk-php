<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class BlogPostSeoResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $canonicalUrl The canonicalUrl property
    */
    private ?string $canonicalUrl = null;
    
    /**
     * @var DateTime|null $checkedAt The checkedAt property
    */
    private ?DateTime $checkedAt = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $focusKeyword The focusKeyword property
    */
    private ?string $focusKeyword = null;
    
    /**
     * @var bool|null $noindex The noindex property
    */
    private ?bool $noindex = null;
    
    /**
     * @var string|null $ogImageFileId The ogImageFileId property
    */
    private ?string $ogImageFileId = null;
    
    /**
     * @var string|null $ogImageUrl Resolved public URL of the OG image
    */
    private ?string $ogImageUrl = null;
    
    /**
     * @var float|null $score Last SEO score, 0 to 100
    */
    private ?float $score = null;
    
    /**
     * @var array<string>|null $secondaryKeywords The secondaryKeywords property
    */
    private ?array $secondaryKeywords = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new BlogPostSeoResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BlogPostSeoResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BlogPostSeoResponse {
        return new BlogPostSeoResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the canonicalUrl property value. The canonicalUrl property
     * @return string|null
    */
    public function getCanonicalUrl(): ?string {
        return $this->canonicalUrl;
    }

    /**
     * Gets the checkedAt property value. The checkedAt property
     * @return DateTime|null
    */
    public function getCheckedAt(): ?DateTime {
        return $this->checkedAt;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'canonicalUrl' => fn(ParseNode $n) => $o->setCanonicalUrl($n->getStringValue()),
            'checkedAt' => fn(ParseNode $n) => $o->setCheckedAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'focusKeyword' => fn(ParseNode $n) => $o->setFocusKeyword($n->getStringValue()),
            'noindex' => fn(ParseNode $n) => $o->setNoindex($n->getBooleanValue()),
            'ogImageFileId' => fn(ParseNode $n) => $o->setOgImageFileId($n->getStringValue()),
            'ogImageUrl' => fn(ParseNode $n) => $o->setOgImageUrl($n->getStringValue()),
            'score' => fn(ParseNode $n) => $o->setScore($n->getFloatValue()),
            'secondaryKeywords' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setSecondaryKeywords($val);
            },
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
        ];
    }

    /**
     * Gets the focusKeyword property value. The focusKeyword property
     * @return string|null
    */
    public function getFocusKeyword(): ?string {
        return $this->focusKeyword;
    }

    /**
     * Gets the noindex property value. The noindex property
     * @return bool|null
    */
    public function getNoindex(): ?bool {
        return $this->noindex;
    }

    /**
     * Gets the ogImageFileId property value. The ogImageFileId property
     * @return string|null
    */
    public function getOgImageFileId(): ?string {
        return $this->ogImageFileId;
    }

    /**
     * Gets the ogImageUrl property value. Resolved public URL of the OG image
     * @return string|null
    */
    public function getOgImageUrl(): ?string {
        return $this->ogImageUrl;
    }

    /**
     * Gets the score property value. Last SEO score, 0 to 100
     * @return float|null
    */
    public function getScore(): ?float {
        return $this->score;
    }

    /**
     * Gets the secondaryKeywords property value. The secondaryKeywords property
     * @return array<string>|null
    */
    public function getSecondaryKeywords(): ?array {
        return $this->secondaryKeywords;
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
        $writer->writeStringValue('canonicalUrl', $this->getCanonicalUrl());
        $writer->writeDateTimeValue('checkedAt', $this->getCheckedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('focusKeyword', $this->getFocusKeyword());
        $writer->writeBooleanValue('noindex', $this->getNoindex());
        $writer->writeStringValue('ogImageFileId', $this->getOgImageFileId());
        $writer->writeStringValue('ogImageUrl', $this->getOgImageUrl());
        $writer->writeFloatValue('score', $this->getScore());
        $writer->writeCollectionOfPrimitiveValues('secondaryKeywords', $this->getSecondaryKeywords());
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
     * Sets the canonicalUrl property value. The canonicalUrl property
     * @param string|null $value Value to set for the canonicalUrl property.
    */
    public function setCanonicalUrl(?string $value): void {
        $this->canonicalUrl = $value;
    }

    /**
     * Sets the checkedAt property value. The checkedAt property
     * @param DateTime|null $value Value to set for the checkedAt property.
    */
    public function setCheckedAt(?DateTime $value): void {
        $this->checkedAt = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the focusKeyword property value. The focusKeyword property
     * @param string|null $value Value to set for the focusKeyword property.
    */
    public function setFocusKeyword(?string $value): void {
        $this->focusKeyword = $value;
    }

    /**
     * Sets the noindex property value. The noindex property
     * @param bool|null $value Value to set for the noindex property.
    */
    public function setNoindex(?bool $value): void {
        $this->noindex = $value;
    }

    /**
     * Sets the ogImageFileId property value. The ogImageFileId property
     * @param string|null $value Value to set for the ogImageFileId property.
    */
    public function setOgImageFileId(?string $value): void {
        $this->ogImageFileId = $value;
    }

    /**
     * Sets the ogImageUrl property value. Resolved public URL of the OG image
     * @param string|null $value Value to set for the ogImageUrl property.
    */
    public function setOgImageUrl(?string $value): void {
        $this->ogImageUrl = $value;
    }

    /**
     * Sets the score property value. Last SEO score, 0 to 100
     * @param float|null $value Value to set for the score property.
    */
    public function setScore(?float $value): void {
        $this->score = $value;
    }

    /**
     * Sets the secondaryKeywords property value. The secondaryKeywords property
     * @param array<string>|null $value Value to set for the secondaryKeywords property.
    */
    public function setSecondaryKeywords(?array $value): void {
        $this->secondaryKeywords = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

}
