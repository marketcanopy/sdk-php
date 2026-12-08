<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UserSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $autoOpenCallerIdOnCall When true, the call window opens the caller-id panel on a match. Never opens when the script panel auto-opens (script takes the rail). Defaults to true when unset.
    */
    private ?bool $autoOpenCallerIdOnCall = null;
    
    /**
     * @var bool|null $autoOpenScriptOnCall When true, the call window opens and starts the campaign script on each new call. Defaults to true when unset.
    */
    private ?bool $autoOpenScriptOnCall = null;
    
    /**
     * @var bool|null $autoTranslateMessages When true, inbox messages in a language other than the person's own show a translation under them. Defaults to true when unset.
    */
    private ?bool $autoTranslateMessages = null;
    
    /**
     * @var UserCommandCenterSettings|null $commandCenter Canopy preferences (ADR 0310 decision 4)
    */
    private ?UserCommandCenterSettings $commandCenter = null;
    
    /**
     * @var UserNotifications|null $notifications Per-user notification opt-outs
    */
    private ?UserNotifications $notifications = null;
    
    /**
     * @var bool|null $sendOnEnter When true, Enter sends in inbox compose (Shift+Enter for newline). Defaults to true when unset.
    */
    private ?bool $sendOnEnter = null;
    
    /**
     * @var UserSignatures|null $signatures Per-channel signature content and defaults
    */
    private ?UserSignatures $signatures = null;
    
    /**
     * @var UserTaskSettings|null $tasks Task surface preferences
    */
    private ?UserTaskSettings $tasks = null;
    
    /**
     * @var float|null $wrapUpSeconds Call wrap-up time in seconds
    */
    private ?float $wrapUpSeconds = null;
    
    /**
     * Instantiates a new UserSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserSettings {
        return new UserSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the autoOpenCallerIdOnCall property value. When true, the call window opens the caller-id panel on a match. Never opens when the script panel auto-opens (script takes the rail). Defaults to true when unset.
     * @return bool|null
    */
    public function getAutoOpenCallerIdOnCall(): ?bool {
        return $this->autoOpenCallerIdOnCall;
    }

    /**
     * Gets the autoOpenScriptOnCall property value. When true, the call window opens and starts the campaign script on each new call. Defaults to true when unset.
     * @return bool|null
    */
    public function getAutoOpenScriptOnCall(): ?bool {
        return $this->autoOpenScriptOnCall;
    }

    /**
     * Gets the autoTranslateMessages property value. When true, inbox messages in a language other than the person's own show a translation under them. Defaults to true when unset.
     * @return bool|null
    */
    public function getAutoTranslateMessages(): ?bool {
        return $this->autoTranslateMessages;
    }

    /**
     * Gets the commandCenter property value. Canopy preferences (ADR 0310 decision 4)
     * @return UserCommandCenterSettings|null
    */
    public function getCommandCenter(): ?UserCommandCenterSettings {
        return $this->commandCenter;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autoOpenCallerIdOnCall' => fn(ParseNode $n) => $o->setAutoOpenCallerIdOnCall($n->getBooleanValue()),
            'autoOpenScriptOnCall' => fn(ParseNode $n) => $o->setAutoOpenScriptOnCall($n->getBooleanValue()),
            'autoTranslateMessages' => fn(ParseNode $n) => $o->setAutoTranslateMessages($n->getBooleanValue()),
            'commandCenter' => fn(ParseNode $n) => $o->setCommandCenter($n->getObjectValue([UserCommandCenterSettings::class, 'createFromDiscriminatorValue'])),
            'notifications' => fn(ParseNode $n) => $o->setNotifications($n->getObjectValue([UserNotifications::class, 'createFromDiscriminatorValue'])),
            'sendOnEnter' => fn(ParseNode $n) => $o->setSendOnEnter($n->getBooleanValue()),
            'signatures' => fn(ParseNode $n) => $o->setSignatures($n->getObjectValue([UserSignatures::class, 'createFromDiscriminatorValue'])),
            'tasks' => fn(ParseNode $n) => $o->setTasks($n->getObjectValue([UserTaskSettings::class, 'createFromDiscriminatorValue'])),
            'wrapUpSeconds' => fn(ParseNode $n) => $o->setWrapUpSeconds($n->getFloatValue()),
        ];
    }

    /**
     * Gets the notifications property value. Per-user notification opt-outs
     * @return UserNotifications|null
    */
    public function getNotifications(): ?UserNotifications {
        return $this->notifications;
    }

    /**
     * Gets the sendOnEnter property value. When true, Enter sends in inbox compose (Shift+Enter for newline). Defaults to true when unset.
     * @return bool|null
    */
    public function getSendOnEnter(): ?bool {
        return $this->sendOnEnter;
    }

    /**
     * Gets the signatures property value. Per-channel signature content and defaults
     * @return UserSignatures|null
    */
    public function getSignatures(): ?UserSignatures {
        return $this->signatures;
    }

    /**
     * Gets the tasks property value. Task surface preferences
     * @return UserTaskSettings|null
    */
    public function getTasks(): ?UserTaskSettings {
        return $this->tasks;
    }

    /**
     * Gets the wrapUpSeconds property value. Call wrap-up time in seconds
     * @return float|null
    */
    public function getWrapUpSeconds(): ?float {
        return $this->wrapUpSeconds;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('autoOpenCallerIdOnCall', $this->getAutoOpenCallerIdOnCall());
        $writer->writeBooleanValue('autoOpenScriptOnCall', $this->getAutoOpenScriptOnCall());
        $writer->writeBooleanValue('autoTranslateMessages', $this->getAutoTranslateMessages());
        $writer->writeObjectValue('commandCenter', $this->getCommandCenter());
        $writer->writeObjectValue('notifications', $this->getNotifications());
        $writer->writeBooleanValue('sendOnEnter', $this->getSendOnEnter());
        $writer->writeObjectValue('signatures', $this->getSignatures());
        $writer->writeObjectValue('tasks', $this->getTasks());
        $writer->writeFloatValue('wrapUpSeconds', $this->getWrapUpSeconds());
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
     * Sets the autoOpenCallerIdOnCall property value. When true, the call window opens the caller-id panel on a match. Never opens when the script panel auto-opens (script takes the rail). Defaults to true when unset.
     * @param bool|null $value Value to set for the autoOpenCallerIdOnCall property.
    */
    public function setAutoOpenCallerIdOnCall(?bool $value): void {
        $this->autoOpenCallerIdOnCall = $value;
    }

    /**
     * Sets the autoOpenScriptOnCall property value. When true, the call window opens and starts the campaign script on each new call. Defaults to true when unset.
     * @param bool|null $value Value to set for the autoOpenScriptOnCall property.
    */
    public function setAutoOpenScriptOnCall(?bool $value): void {
        $this->autoOpenScriptOnCall = $value;
    }

    /**
     * Sets the autoTranslateMessages property value. When true, inbox messages in a language other than the person's own show a translation under them. Defaults to true when unset.
     * @param bool|null $value Value to set for the autoTranslateMessages property.
    */
    public function setAutoTranslateMessages(?bool $value): void {
        $this->autoTranslateMessages = $value;
    }

    /**
     * Sets the commandCenter property value. Canopy preferences (ADR 0310 decision 4)
     * @param UserCommandCenterSettings|null $value Value to set for the commandCenter property.
    */
    public function setCommandCenter(?UserCommandCenterSettings $value): void {
        $this->commandCenter = $value;
    }

    /**
     * Sets the notifications property value. Per-user notification opt-outs
     * @param UserNotifications|null $value Value to set for the notifications property.
    */
    public function setNotifications(?UserNotifications $value): void {
        $this->notifications = $value;
    }

    /**
     * Sets the sendOnEnter property value. When true, Enter sends in inbox compose (Shift+Enter for newline). Defaults to true when unset.
     * @param bool|null $value Value to set for the sendOnEnter property.
    */
    public function setSendOnEnter(?bool $value): void {
        $this->sendOnEnter = $value;
    }

    /**
     * Sets the signatures property value. Per-channel signature content and defaults
     * @param UserSignatures|null $value Value to set for the signatures property.
    */
    public function setSignatures(?UserSignatures $value): void {
        $this->signatures = $value;
    }

    /**
     * Sets the tasks property value. Task surface preferences
     * @param UserTaskSettings|null $value Value to set for the tasks property.
    */
    public function setTasks(?UserTaskSettings $value): void {
        $this->tasks = $value;
    }

    /**
     * Sets the wrapUpSeconds property value. Call wrap-up time in seconds
     * @param float|null $value Value to set for the wrapUpSeconds property.
    */
    public function setWrapUpSeconds(?float $value): void {
        $this->wrapUpSeconds = $value;
    }

}
