<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TranslateConversationMessageDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $targetLanguage The reader's language (ISO 639-1, optionally with a region): the profile language, English when unset.
    */
    private ?string $targetLanguage = null;
    
    /**
     * Instantiates a new TranslateConversationMessageDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TranslateConversationMessageDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TranslateConversationMessageDto {
        return new TranslateConversationMessageDto();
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
            'targetLanguage' => fn(ParseNode $n) => $o->setTargetLanguage($n->getStringValue()),
        ];
    }

    /**
     * Gets the targetLanguage property value. The reader's language (ISO 639-1, optionally with a region): the profile language, English when unset.
     * @return string|null
    */
    public function getTargetLanguage(): ?string {
        return $this->targetLanguage;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('targetLanguage', $this->getTargetLanguage());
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
     * Sets the targetLanguage property value. The reader's language (ISO 639-1, optionally with a region): the profile language, English when unset.
     * @param string|null $value Value to set for the targetLanguage property.
    */
    public function setTargetLanguage(?string $value): void {
        $this->targetLanguage = $value;
    }

}
