<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UserVoicemailGreeting implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $fileKey File id of the uploaded audio — the `_id` returned by POST /v1/files (required when kind = audio). Named `fileKey` for historical reasons. See docs/adr/0176.
    */
    private ?string $fileKey = null;
    
    /**
     * @var UserVoicemailGreeting_kind|null $kind Audio source: synthesized speech or an uploaded audio file
    */
    private ?UserVoicemailGreeting_kind $kind = null;
    
    /**
     * @var string|null $language ISO 639-1 language code for TTS synthesis (e.g. es); used when kind = tts
    */
    private ?string $language = null;
    
    /**
     * @var string|null $text Spoken text (used when kind = tts)
    */
    private ?string $text = null;
    
    /**
     * @var string|null $voice TTS voice id (used when kind = tts)
    */
    private ?string $voice = null;
    
    /**
     * Instantiates a new UserVoicemailGreeting and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserVoicemailGreeting
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserVoicemailGreeting {
        return new UserVoicemailGreeting();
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
            'fileKey' => fn(ParseNode $n) => $o->setFileKey($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(UserVoicemailGreeting_kind::class)),
            'language' => fn(ParseNode $n) => $o->setLanguage($n->getStringValue()),
            'text' => fn(ParseNode $n) => $o->setText($n->getStringValue()),
            'voice' => fn(ParseNode $n) => $o->setVoice($n->getStringValue()),
        ];
    }

    /**
     * Gets the fileKey property value. File id of the uploaded audio — the `_id` returned by POST /v1/files (required when kind = audio). Named `fileKey` for historical reasons. See docs/adr/0176.
     * @return string|null
    */
    public function getFileKey(): ?string {
        return $this->fileKey;
    }

    /**
     * Gets the kind property value. Audio source: synthesized speech or an uploaded audio file
     * @return UserVoicemailGreeting_kind|null
    */
    public function getKind(): ?UserVoicemailGreeting_kind {
        return $this->kind;
    }

    /**
     * Gets the language property value. ISO 639-1 language code for TTS synthesis (e.g. es); used when kind = tts
     * @return string|null
    */
    public function getLanguage(): ?string {
        return $this->language;
    }

    /**
     * Gets the text property value. Spoken text (used when kind = tts)
     * @return string|null
    */
    public function getText(): ?string {
        return $this->text;
    }

    /**
     * Gets the voice property value. TTS voice id (used when kind = tts)
     * @return string|null
    */
    public function getVoice(): ?string {
        return $this->voice;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('fileKey', $this->getFileKey());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('language', $this->getLanguage());
        $writer->writeStringValue('text', $this->getText());
        $writer->writeStringValue('voice', $this->getVoice());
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
     * Sets the fileKey property value. File id of the uploaded audio — the `_id` returned by POST /v1/files (required when kind = audio). Named `fileKey` for historical reasons. See docs/adr/0176.
     * @param string|null $value Value to set for the fileKey property.
    */
    public function setFileKey(?string $value): void {
        $this->fileKey = $value;
    }

    /**
     * Sets the kind property value. Audio source: synthesized speech or an uploaded audio file
     * @param UserVoicemailGreeting_kind|null $value Value to set for the kind property.
    */
    public function setKind(?UserVoicemailGreeting_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the language property value. ISO 639-1 language code for TTS synthesis (e.g. es); used when kind = tts
     * @param string|null $value Value to set for the language property.
    */
    public function setLanguage(?string $value): void {
        $this->language = $value;
    }

    /**
     * Sets the text property value. Spoken text (used when kind = tts)
     * @param string|null $value Value to set for the text property.
    */
    public function setText(?string $value): void {
        $this->text = $value;
    }

    /**
     * Sets the voice property value. TTS voice id (used when kind = tts)
     * @param string|null $value Value to set for the voice property.
    */
    public function setVoice(?string $value): void {
        $this->voice = $value;
    }

}
