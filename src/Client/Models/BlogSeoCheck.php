<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class BlogSeoCheck implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $checkedAt The checkedAt property
    */
    private ?DateTime $checkedAt = null;
    
    /**
     * @var float|null $externalLinks The externalLinks property
    */
    private ?float $externalLinks = null;
    
    /**
     * @var array<BlogSeoFinding>|null $findings The findings property
    */
    private ?array $findings = null;
    
    /**
     * @var array<string>|null $imagesWithoutAlt The imagesWithoutAlt property
    */
    private ?array $imagesWithoutAlt = null;
    
    /**
     * @var float|null $internalLinks The internalLinks property
    */
    private ?float $internalLinks = null;
    
    /**
     * @var float|null $score The score property
    */
    private ?float $score = null;
    
    /**
     * @var float|null $wordCount The wordCount property
    */
    private ?float $wordCount = null;
    
    /**
     * Instantiates a new BlogSeoCheck and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BlogSeoCheck
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BlogSeoCheck {
        return new BlogSeoCheck();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the checkedAt property value. The checkedAt property
     * @return DateTime|null
    */
    public function getCheckedAt(): ?DateTime {
        return $this->checkedAt;
    }

    /**
     * Gets the externalLinks property value. The externalLinks property
     * @return float|null
    */
    public function getExternalLinks(): ?float {
        return $this->externalLinks;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'checkedAt' => fn(ParseNode $n) => $o->setCheckedAt($n->getDateTimeValue()),
            'externalLinks' => fn(ParseNode $n) => $o->setExternalLinks($n->getFloatValue()),
            'findings' => fn(ParseNode $n) => $o->setFindings($n->getCollectionOfObjectValues([BlogSeoFinding::class, 'createFromDiscriminatorValue'])),
            'imagesWithoutAlt' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setImagesWithoutAlt($val);
            },
            'internalLinks' => fn(ParseNode $n) => $o->setInternalLinks($n->getFloatValue()),
            'score' => fn(ParseNode $n) => $o->setScore($n->getFloatValue()),
            'wordCount' => fn(ParseNode $n) => $o->setWordCount($n->getFloatValue()),
        ];
    }

    /**
     * Gets the findings property value. The findings property
     * @return array<BlogSeoFinding>|null
    */
    public function getFindings(): ?array {
        return $this->findings;
    }

    /**
     * Gets the imagesWithoutAlt property value. The imagesWithoutAlt property
     * @return array<string>|null
    */
    public function getImagesWithoutAlt(): ?array {
        return $this->imagesWithoutAlt;
    }

    /**
     * Gets the internalLinks property value. The internalLinks property
     * @return float|null
    */
    public function getInternalLinks(): ?float {
        return $this->internalLinks;
    }

    /**
     * Gets the score property value. The score property
     * @return float|null
    */
    public function getScore(): ?float {
        return $this->score;
    }

    /**
     * Gets the wordCount property value. The wordCount property
     * @return float|null
    */
    public function getWordCount(): ?float {
        return $this->wordCount;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('checkedAt', $this->getCheckedAt());
        $writer->writeFloatValue('externalLinks', $this->getExternalLinks());
        $writer->writeCollectionOfObjectValues('findings', $this->getFindings());
        $writer->writeCollectionOfPrimitiveValues('imagesWithoutAlt', $this->getImagesWithoutAlt());
        $writer->writeFloatValue('internalLinks', $this->getInternalLinks());
        $writer->writeFloatValue('score', $this->getScore());
        $writer->writeFloatValue('wordCount', $this->getWordCount());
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
     * Sets the checkedAt property value. The checkedAt property
     * @param DateTime|null $value Value to set for the checkedAt property.
    */
    public function setCheckedAt(?DateTime $value): void {
        $this->checkedAt = $value;
    }

    /**
     * Sets the externalLinks property value. The externalLinks property
     * @param float|null $value Value to set for the externalLinks property.
    */
    public function setExternalLinks(?float $value): void {
        $this->externalLinks = $value;
    }

    /**
     * Sets the findings property value. The findings property
     * @param array<BlogSeoFinding>|null $value Value to set for the findings property.
    */
    public function setFindings(?array $value): void {
        $this->findings = $value;
    }

    /**
     * Sets the imagesWithoutAlt property value. The imagesWithoutAlt property
     * @param array<string>|null $value Value to set for the imagesWithoutAlt property.
    */
    public function setImagesWithoutAlt(?array $value): void {
        $this->imagesWithoutAlt = $value;
    }

    /**
     * Sets the internalLinks property value. The internalLinks property
     * @param float|null $value Value to set for the internalLinks property.
    */
    public function setInternalLinks(?float $value): void {
        $this->internalLinks = $value;
    }

    /**
     * Sets the score property value. The score property
     * @param float|null $value Value to set for the score property.
    */
    public function setScore(?float $value): void {
        $this->score = $value;
    }

    /**
     * Sets the wordCount property value. The wordCount property
     * @param float|null $value Value to set for the wordCount property.
    */
    public function setWordCount(?float $value): void {
        $this->wordCount = $value;
    }

}
