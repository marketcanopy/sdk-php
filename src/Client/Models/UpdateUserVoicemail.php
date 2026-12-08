<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class UpdateUserVoicemail implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var UpdateUserVoicemailGreeting|null $greeting The greeting property
    */
    private ?UpdateUserVoicemailGreeting $greeting = null;
    
    /**
     * @var float|null $maxMessageSeconds The maxMessageSeconds property
    */
    private ?float $maxMessageSeconds = null;
    
    /**
     * @var array<string>|null $notifyEmails Additional external addresses notified on top of the owner
    */
    private ?array $notifyEmails = null;
    
    /**
     * @var array<string>|null $notifyUserRefs Additional users notified on top of the owner
    */
    private ?array $notifyUserRefs = null;
    
    /**
     * @var float|null $ringTimeoutSec The ringTimeoutSec property
    */
    private ?float $ringTimeoutSec = null;
    
    /**
     * @var string|null $sttLanguage The sttLanguage property
    */
    private ?string $sttLanguage = null;
    
    /**
     * @var string|null $sttModel The sttModel property
    */
    private ?string $sttModel = null;
    
    /**
     * @var string|null $sttProvider The sttProvider property
    */
    private ?string $sttProvider = null;
    
    /**
     * @var bool|null $transcribeEnabled Transcribe recordings and include the transcript in the notification email.
    */
    private ?bool $transcribeEnabled = null;
    
    /**
     * Instantiates a new UpdateUserVoicemail and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateUserVoicemail
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateUserVoicemail {
        return new UpdateUserVoicemail();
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
            'greeting' => fn(ParseNode $n) => $o->setGreeting($n->getObjectValue([UpdateUserVoicemailGreeting::class, 'createFromDiscriminatorValue'])),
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
     * @return UpdateUserVoicemailGreeting|null
    */
    public function getGreeting(): ?UpdateUserVoicemailGreeting {
        return $this->greeting;
    }

    /**
     * Gets the maxMessageSeconds property value. The maxMessageSeconds property
     * @return float|null
    */
    public function getMaxMessageSeconds(): ?float {
        return $this->maxMessageSeconds;
    }

    /**
     * Gets the notifyEmails property value. Additional external addresses notified on top of the owner
     * @return array<string>|null
    */
    public function getNotifyEmails(): ?array {
        return $this->notifyEmails;
    }

    /**
     * Gets the notifyUserRefs property value. Additional users notified on top of the owner
     * @return array<string>|null
    */
    public function getNotifyUserRefs(): ?array {
        return $this->notifyUserRefs;
    }

    /**
     * Gets the ringTimeoutSec property value. The ringTimeoutSec property
     * @return float|null
    */
    public function getRingTimeoutSec(): ?float {
        return $this->ringTimeoutSec;
    }

    /**
     * Gets the sttLanguage property value. The sttLanguage property
     * @return string|null
    */
    public function getSttLanguage(): ?string {
        return $this->sttLanguage;
    }

    /**
     * Gets the sttModel property value. The sttModel property
     * @return string|null
    */
    public function getSttModel(): ?string {
        return $this->sttModel;
    }

    /**
     * Gets the sttProvider property value. The sttProvider property
     * @return string|null
    */
    public function getSttProvider(): ?string {
        return $this->sttProvider;
    }

    /**
     * Gets the transcribeEnabled property value. Transcribe recordings and include the transcript in the notification email.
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
     * @param UpdateUserVoicemailGreeting|null $value Value to set for the greeting property.
    */
    public function setGreeting(?UpdateUserVoicemailGreeting $value): void {
        $this->greeting = $value;
    }

    /**
     * Sets the maxMessageSeconds property value. The maxMessageSeconds property
     * @param float|null $value Value to set for the maxMessageSeconds property.
    */
    public function setMaxMessageSeconds(?float $value): void {
        $this->maxMessageSeconds = $value;
    }

    /**
     * Sets the notifyEmails property value. Additional external addresses notified on top of the owner
     * @param array<string>|null $value Value to set for the notifyEmails property.
    */
    public function setNotifyEmails(?array $value): void {
        $this->notifyEmails = $value;
    }

    /**
     * Sets the notifyUserRefs property value. Additional users notified on top of the owner
     * @param array<string>|null $value Value to set for the notifyUserRefs property.
    */
    public function setNotifyUserRefs(?array $value): void {
        $this->notifyUserRefs = $value;
    }

    /**
     * Sets the ringTimeoutSec property value. The ringTimeoutSec property
     * @param float|null $value Value to set for the ringTimeoutSec property.
    */
    public function setRingTimeoutSec(?float $value): void {
        $this->ringTimeoutSec = $value;
    }

    /**
     * Sets the sttLanguage property value. The sttLanguage property
     * @param string|null $value Value to set for the sttLanguage property.
    */
    public function setSttLanguage(?string $value): void {
        $this->sttLanguage = $value;
    }

    /**
     * Sets the sttModel property value. The sttModel property
     * @param string|null $value Value to set for the sttModel property.
    */
    public function setSttModel(?string $value): void {
        $this->sttModel = $value;
    }

    /**
     * Sets the sttProvider property value. The sttProvider property
     * @param string|null $value Value to set for the sttProvider property.
    */
    public function setSttProvider(?string $value): void {
        $this->sttProvider = $value;
    }

    /**
     * Sets the transcribeEnabled property value. Transcribe recordings and include the transcript in the notification email.
     * @param bool|null $value Value to set for the transcribeEnabled property.
    */
    public function setTranscribeEnabled(?bool $value): void {
        $this->transcribeEnabled = $value;
    }

}
