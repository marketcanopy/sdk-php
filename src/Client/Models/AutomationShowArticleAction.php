<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AutomationShowArticleAction implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $articleId Knowledge article to surface (ref: KnowledgeArticle)
    */
    private ?string $articleId = null;
    
    /**
     * @var bool|null $autoOpen Auto-open the panel to the article; default false (passive nudge)
    */
    private ?bool $autoOpen = null;
    
    /**
     * Instantiates a new AutomationShowArticleAction and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationShowArticleAction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationShowArticleAction {
        return new AutomationShowArticleAction();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the articleId property value. Knowledge article to surface (ref: KnowledgeArticle)
     * @return string|null
    */
    public function getArticleId(): ?string {
        return $this->articleId;
    }

    /**
     * Gets the autoOpen property value. Auto-open the panel to the article; default false (passive nudge)
     * @return bool|null
    */
    public function getAutoOpen(): ?bool {
        return $this->autoOpen;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'articleId' => fn(ParseNode $n) => $o->setArticleId($n->getStringValue()),
            'autoOpen' => fn(ParseNode $n) => $o->setAutoOpen($n->getBooleanValue()),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('articleId', $this->getArticleId());
        $writer->writeBooleanValue('autoOpen', $this->getAutoOpen());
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
     * Sets the articleId property value. Knowledge article to surface (ref: KnowledgeArticle)
     * @param string|null $value Value to set for the articleId property.
    */
    public function setArticleId(?string $value): void {
        $this->articleId = $value;
    }

    /**
     * Sets the autoOpen property value. Auto-open the panel to the article; default false (passive nudge)
     * @param bool|null $value Value to set for the autoOpen property.
    */
    public function setAutoOpen(?bool $value): void {
        $this->autoOpen = $value;
    }

}
