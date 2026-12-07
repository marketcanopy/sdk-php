<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SuggestBlogInternalLinks implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $html Rendered body, so posts it already links are skipped
    */
    private ?string $html = null;
    
    /**
     * @var float|null $limit The limit property
    */
    private ?float $limit = null;
    
    /**
     * @var string|null $text Plain text of the body
    */
    private ?string $text = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new SuggestBlogInternalLinks and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setLimit(5);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SuggestBlogInternalLinks
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SuggestBlogInternalLinks {
        return new SuggestBlogInternalLinks();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'html' => fn(ParseNode $n) => $o->setHtml($n->getStringValue()),
            'limit' => fn(ParseNode $n) => $o->setLimit($n->getFloatValue()),
            'text' => fn(ParseNode $n) => $o->setText($n->getStringValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
        ];
    }

    /**
     * Gets the html property value. Rendered body, so posts it already links are skipped
     * @return string|null
    */
    public function getHtml(): ?string {
        return $this->html;
    }

    /**
     * Gets the limit property value. The limit property
     * @return float|null
    */
    public function getLimit(): ?float {
        return $this->limit;
    }

    /**
     * Gets the text property value. Plain text of the body
     * @return string|null
    */
    public function getText(): ?string {
        return $this->text;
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
        $writer->writeStringValue('html', $this->getHtml());
        $writer->writeFloatValue('limit', $this->getLimit());
        $writer->writeStringValue('text', $this->getText());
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
     * Sets the html property value. Rendered body, so posts it already links are skipped
     * @param string|null $value Value to set for the html property.
    */
    public function setHtml(?string $value): void {
        $this->html = $value;
    }

    /**
     * Sets the limit property value. The limit property
     * @param float|null $value Value to set for the limit property.
    */
    public function setLimit(?float $value): void {
        $this->limit = $value;
    }

    /**
     * Sets the text property value. Plain text of the body
     * @param string|null $value Value to set for the text property.
    */
    public function setText(?string $value): void {
        $this->text = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

}
