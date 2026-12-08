<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class UserVoicemail implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var UserVoicemailGreeting|null $greeting The greeting property
    */
    private ?UserVoicemailGreeting $greeting = null;
    
    /**
     * @var float|null $maxMessageSeconds Maximum length of a single recorded message, in seconds
    */
    private ?float $maxMessageSeconds = null;
    
    /**
     * @var array<string>|null $notifyEmails Additional external email addresses notified when a message is left
    */
    private ?array $notifyEmails = null;
    
    /**
     * @var array<string>|null $notifyUserRefs Additional users notified when a message is left. Each honors their own settings.notifications.voicemailEmail preference.
    */
    private ?array $notifyUserRefs = null;
    
    /**
     * @var float|null $ringTimeoutSec How long this user’s phones ring before voicemail answers, in seconds. Unset falls back to the routing default.
    */
    private ?float $ringTimeoutSec = null;
    
    /**
     * @var string|null $sttLanguage Speech-to-text language code. Unset uses the default.
    */
    private ?string $sttLanguage = null;
    
    /**
     * @var string|null $sttModel Speech-to-text model. Unset uses the default.
    */
    private ?string $sttModel = null;
    
    /**
     * @var string|null $sttProvider Speech-to-text provider from the shared STT catalog. Unset uses the default.
    */
    private ?string $sttProvider = null;
    
    /**
     * @var bool|null $transcribeEnabled Transcribe recordings left for this user and include the transcript in the notification email. Off by default: transcription is unmetered and its cost model is not yet decided (ADR 0173).
    */
    private ?bool $transcribeEnabled = null;
    
    /**
     * Instantiates a new UserVoicemail and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setMaxMessageSeconds(180);
        $this->setTranscribeEnabled(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserVoicemail
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserVoicemail {
        return new UserVoicemail();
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
            'greeting' => fn(ParseNode $n) => $o->setGreeting($n->getObjectValue([UserVoicemailGreeting::class, 'createFromDiscriminatorValue'])),
            'maxMessageSeconds' => fn(ParseNode $n) => $o->setMaxMessageSeconds($n->getFloatValue()),
            'notifyEmails' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setNotifyEmails($val);
            },
            'notifyUserRefs' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setNotifyUserRefs($val);
            },
            'ringTimeoutSec' => fn(ParseNode $n) => $o->setRingTimeoutSec($n->getFloatValue()),
            'sttLanguage' => fn(ParseNode $n) => $o->setSttLanguage($n->getStringValue()),
            'sttModel' => fn(ParseNode $n) => $o->setSttModel($n->getStringValue()),
            'sttProvider' => fn(ParseNode $n) => $o->setSttProvider($n->getStringValue()),
            'transcribeEnabled' => fn(ParseNode $n) => $o->setTranscribeEnabled($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the greeting property value. The greeting property
     * @return UserVoicemailGreeting|null
    */
    public function getGreeting(): ?UserVoicemailGreeting {
        return $this->greeting;
    }

    /**
     * Gets the maxMessageSeconds property value. Maximum length of a single recorded message, in seconds
     * @return float|null
    */
    public function getMaxMessageSeconds(): ?float {
        return $this->maxMessageSeconds;
    }

    /**
     * Gets the notifyEmails property value. Additional external email addresses notified when a message is left
     * @return array<string>|null
    */
    public function getNotifyEmails(): ?array {
        return $this->notifyEmails;
    }

    /**
     * Gets the notifyUserRefs property value. Additional users notified when a message is left. Each honors their own settings.notifications.voicemailEmail preference.
     * @return array<string>|null
    */
    public function getNotifyUserRefs(): ?array {
        return $this->notifyUserRefs;
    }

    /**
     * Gets the ringTimeoutSec property value. How long this user’s phones ring before voicemail answers, in seconds. Unset falls back to the routing default.
     * @return float|null
    */
    public function getRingTimeoutSec(): ?float {
        return $this->ringTimeoutSec;
    }

    /**
     * Gets the sttLanguage property value. Speech-to-text language code. Unset uses the default.
     * @return string|null
    */
    public function getSttLanguage(): ?string {
        return $this->sttLanguage;
    }

    /**
     * Gets the sttModel property value. Speech-to-text model. Unset uses the default.
     * @return string|null
    */
    public function getSttModel(): ?string {
        return $this->sttModel;
    }

    /**
     * Gets the sttProvider property value. Speech-to-text provider from the shared STT catalog. Unset uses the default.
     * @return string|null
    */
    public function getSttProvider(): ?string {
        return $this->sttProvider;
    }

    /**
     * Gets the transcribeEnabled property value. Transcribe recordings left for this user and include the transcript in the notification email. Off by default: transcription is unmetered and its cost model is not yet decided (ADR 0173).
     * @return bool|null
    */
    public function getTranscribeEnabled(): ?bool {
        return $this->transcribeEnabled;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('greeting', $this->getGreeting());
        $writer->writeFloatValue('maxMessageSeconds', $this->getMaxMessageSeconds());
        $writer->writeCollectionOfPrimitiveValues('notifyEmails', $this->getNotifyEmails());
        $writer->writeCollectionOfPrimitiveValues('notifyUserRefs', $this->getNotifyUserRefs());
        $writer->writeFloatValue('ringTimeoutSec', $this->getRingTimeoutSec());
        $writer->writeStringValue('sttLanguage', $this->getSttLanguage());
        $writer->writeStringValue('sttModel', $this->getSttModel());
        $writer->writeStringValue('sttProvider', $this->getSttProvider());
        $writer->writeBooleanValue('transcribeEnabled', $this->getTranscribeEnabled());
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
     * Sets the greeting property value. The greeting property
     * @param UserVoicemailGreeting|null $value Value to set for the greeting property.
    */
    public function setGreeting(?UserVoicemailGreeting $value): void {
        $this->greeting = $value;
    }

    /**
     * Sets the maxMessageSeconds property value. Maximum length of a single recorded message, in seconds
     * @param float|null $value Value to set for the maxMessageSeconds property.
    */
    public function setMaxMessageSeconds(?float $value): void {
        $this->maxMessageSeconds = $value;
    }

    /**
     * Sets the notifyEmails property value. Additional external email addresses notified when a message is left
     * @param array<string>|null $value Value to set for the notifyEmails property.
    */
    public function setNotifyEmails(?array $value): void {
        $this->notifyEmails = $value;
    }

    /**
     * Sets the notifyUserRefs property value. Additional users notified when a message is left. Each honors their own settings.notifications.voicemailEmail preference.
     * @param array<string>|null $value Value to set for the notifyUserRefs property.
    */
    public function setNotifyUserRefs(?array $value): void {
        $this->notifyUserRefs = $value;
    }

    /**
     * Sets the ringTimeoutSec property value. How long this user’s phones ring before voicemail answers, in seconds. Unset falls back to the routing default.
     * @param float|null $value Value to set for the ringTimeoutSec property.
    */
    public function setRingTimeoutSec(?float $value): void {
        $this->ringTimeoutSec = $value;
    }

    /**
     * Sets the sttLanguage property value. Speech-to-text language code. Unset uses the default.
     * @param string|null $value Value to set for the sttLanguage property.
    */
    public function setSttLanguage(?string $value): void {
        $this->sttLanguage = $value;
    }

    /**
     * Sets the sttModel property value. Speech-to-text model. Unset uses the default.
     * @param string|null $value Value to set for the sttModel property.
    */
    public function setSttModel(?string $value): void {
        $this->sttModel = $value;
    }

    /**
     * Sets the sttProvider property value. Speech-to-text provider from the shared STT catalog. Unset uses the default.
     * @param string|null $value Value to set for the sttProvider property.
    */
    public function setSttProvider(?string $value): void {
        $this->sttProvider = $value;
    }

    /**
     * Sets the transcribeEnabled property value. Transcribe recordings left for this user and include the transcript in the notification email. Off by default: transcription is unmetered and its cost model is not yet decided (ADR 0173).
     * @param bool|null $value Value to set for the transcribeEnabled property.
    */
    public function setTranscribeEnabled(?bool $value): void {
        $this->transcribeEnabled = $value;
    }

}
