<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationMessageTranslationDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $original True when `text` is what the sender typed and the message body is its translation (a reply sent in the customer's language).
    */
    private ?bool $original = null;
    
    /**
     * @var string|null $sourceLanguage Detected language (ISO 639-1), or `und` when unknown.
    */
    private ?string $sourceLanguage = null;
    
    /**
     * @var string|null $targetLanguage The targetLanguage property
    */
    private ?string $targetLanguage = null;
    
    /**
     * @var string|null $text The translation; absent when the message is already in the target language.
    */
    private ?string $text = null;
    
    /**
     * Instantiates a new ConversationMessageTranslationDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationMessageTranslationDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationMessageTranslationDto {
        return new ConversationMessageTranslationDto();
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
            'original' => fn(ParseNode $n) => $o->setOriginal($n->getBooleanValue()),
            'sourceLanguage' => fn(ParseNode $n) => $o->setSourceLanguage($n->getStringValue()),
            'targetLanguage' => fn(ParseNode $n) => $o->setTargetLanguage($n->getStringValue()),
            'text' => fn(ParseNode $n) => $o->setText($n->getStringValue()),
        ];
    }

    /**
     * Gets the original property value. True when `text` is what the sender typed and the message body is its translation (a reply sent in the customer's language).
     * @return bool|null
    */
    public function getOriginal(): ?bool {
        return $this->original;
    }

    /**
     * Gets the sourceLanguage property value. Detected language (ISO 639-1), or `und` when unknown.
     * @return string|null
    */
    public function getSourceLanguage(): ?string {
        return $this->sourceLanguage;
    }

    /**
     * Gets the targetLanguage property value. The targetLanguage property
     * @return string|null
    */
    public function getTargetLanguage(): ?string {
        return $this->targetLanguage;
    }

    /**
     * Gets the text property value. The translation; absent when the message is already in the target language.
     * @return string|null
    */
    public function getText(): ?string {
        return $this->text;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('original', $this->getOriginal());
        $writer->writeStringValue('sourceLanguage', $this->getSourceLanguage());
        $writer->writeStringValue('targetLanguage', $this->getTargetLanguage());
        $writer->writeStringValue('text', $this->getText());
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
     * Sets the original property value. True when `text` is what the sender typed and the message body is its translation (a reply sent in the customer's language).
     * @param bool|null $value Value to set for the original property.
    */
    public function setOriginal(?bool $value): void {
        $this->original = $value;
    }

    /**
     * Sets the sourceLanguage property value. Detected language (ISO 639-1), or `und` when unknown.
     * @param string|null $value Value to set for the sourceLanguage property.
    */
    public function setSourceLanguage(?string $value): void {
        $this->sourceLanguage = $value;
    }

    /**
     * Sets the targetLanguage property value. The targetLanguage property
     * @param string|null $value Value to set for the targetLanguage property.
    */
    public function setTargetLanguage(?string $value): void {
        $this->targetLanguage = $value;
    }

    /**
     * Sets the text property value. The translation; absent when the message is already in the target language.
     * @param string|null $value Value to set for the text property.
    */
    public function setText(?string $value): void {
        $this->text = $value;
    }

}
