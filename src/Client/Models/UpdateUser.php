<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UpdateUser implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $avatar Avatar file ID (ref: File)
    */
    private ?string $avatar = null;
    
    /**
     * @var string|null $faxNumber Fax number
    */
    private ?string $faxNumber = null;
    
    /**
     * @var string|null $firstName The firstName property
    */
    private ?string $firstName = null;
    
    /**
     * @var string|null $jobTitle Job title shown after the name in outbound emails (e.g. "Producer").
    */
    private ?string $jobTitle = null;
    
    /**
     * @var string|null $lastName The lastName property
    */
    private ?string $lastName = null;
    
    /**
     * @var string|null $middleName The middleName property
    */
    private ?string $middleName = null;
    
    /**
     * @var UpdateUserNotificationSettingsDto|null $notificationSettings Customer notification preferences. Complete object when present.
    */
    private ?UpdateUserNotificationSettingsDto $notificationSettings = null;
    
    /**
     * @var string|null $officeId Office ID this user belongs to (ref: Office)
    */
    private ?string $officeId = null;
    
    /**
     * @var UpdateUser_outboundCallerId|null $outboundCallerId Outbound caller ID presented for this user in the active organization, in the shared outbound caller-ID shape (#1737); written to their membership there (ADR 0373 decision 8). An organization control, so it is set here rather than by the user. Setting or changing it clears the verified state — an `external_number` is ignored at call time until ownership is confirmed via POST /v1/voip/caller-id-verifications/user/{userId}. Set `null` to clear.
    */
    private ?UpdateUser_outboundCallerId $outboundCallerId = null;
    
    /**
     * @var string|null $phone The phone property
    */
    private ?string $phone = null;
    
    /**
     * @var string|null $roleId Role ID (ObjectId). Only platform admins can change roles.
    */
    private ?string $roleId = null;
    
    /**
     * @var UpdateUserAdminSettings|null $settings Notification opt-ins managed on the user’s behalf. Only provided fields are written; signatures are self-service and are rejected here.
    */
    private ?UpdateUserAdminSettings $settings = null;
    
    /**
     * @var UpdateUser_status|null $status User status
    */
    private ?UpdateUser_status $status = null;
    
    /**
     * @var string|null $timezone The timezone property
    */
    private ?string $timezone = null;
    
    /**
     * @var UpdateUserVoicemail|null $voicemail Voicemail settings for this user in the active organization (ADR 0177); written to their membership there (ADR 0373 decision 8)
    */
    private ?UpdateUserVoicemail $voicemail = null;
    
    /**
     * Instantiates a new UpdateUser and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateUser
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateUser {
        return new UpdateUser();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the avatar property value. Avatar file ID (ref: File)
     * @return string|null
    */
    public function getAvatar(): ?string {
        return $this->avatar;
    }

    /**
     * Gets the faxNumber property value. Fax number
     * @return string|null
    */
    public function getFaxNumber(): ?string {
        return $this->faxNumber;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'avatar' => fn(ParseNode $n) => $o->setAvatar($n->getStringValue()),
            'faxNumber' => fn(ParseNode $n) => $o->setFaxNumber($n->getStringValue()),
            'firstName' => fn(ParseNode $n) => $o->setFirstName($n->getStringValue()),
            'jobTitle' => fn(ParseNode $n) => $o->setJobTitle($n->getStringValue()),
            'lastName' => fn(ParseNode $n) => $o->setLastName($n->getStringValue()),
            'middleName' => fn(ParseNode $n) => $o->setMiddleName($n->getStringValue()),
            'notificationSettings' => fn(ParseNode $n) => $o->setNotificationSettings($n->getObjectValue([UpdateUserNotificationSettingsDto::class, 'createFromDiscriminatorValue'])),
            'officeId' => fn(ParseNode $n) => $o->setOfficeId($n->getStringValue()),
            'outboundCallerId' => fn(ParseNode $n) => $o->setOutboundCallerId($n->getObjectValue([UpdateUser_outboundCallerId::class, 'createFromDiscriminatorValue'])),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getStringValue()),
            'roleId' => fn(ParseNode $n) => $o->setRoleId($n->getStringValue()),
            'settings' => fn(ParseNode $n) => $o->setSettings($n->getObjectValue([UpdateUserAdminSettings::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(UpdateUser_status::class)),
            'timezone' => fn(ParseNode $n) => $o->setTimezone($n->getStringValue()),
            'voicemail' => fn(ParseNode $n) => $o->setVoicemail($n->getObjectValue([UpdateUserVoicemail::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the firstName property value. The firstName property
     * @return string|null
    */
    public function getFirstName(): ?string {
        return $this->firstName;
    }

    /**
     * Gets the jobTitle property value. Job title shown after the name in outbound emails (e.g. "Producer").
     * @return string|null
    */
    public function getJobTitle(): ?string {
        return $this->jobTitle;
    }

    /**
     * Gets the lastName property value. The lastName property
     * @return string|null
    */
    public function getLastName(): ?string {
        return $this->lastName;
    }

    /**
     * Gets the middleName property value. The middleName property
     * @return string|null
    */
    public function getMiddleName(): ?string {
        return $this->middleName;
    }

    /**
     * Gets the notificationSettings property value. Customer notification preferences. Complete object when present.
     * @return UpdateUserNotificationSettingsDto|null
    */
    public function getNotificationSettings(): ?UpdateUserNotificationSettingsDto {
        return $this->notificationSettings;
    }

    /**
     * Gets the officeId property value. Office ID this user belongs to (ref: Office)
     * @return string|null
    */
    public function getOfficeId(): ?string {
        return $this->officeId;
    }

    /**
     * Gets the outboundCallerId property value. Outbound caller ID presented for this user in the active organization, in the shared outbound caller-ID shape (#1737); written to their membership there (ADR 0373 decision 8). An organization control, so it is set here rather than by the user. Setting or changing it clears the verified state — an `external_number` is ignored at call time until ownership is confirmed via POST /v1/voip/caller-id-verifications/user/{userId}. Set `null` to clear.
     * @return UpdateUser_outboundCallerId|null
    */
    public function getOutboundCallerId(): ?UpdateUser_outboundCallerId {
        return $this->outboundCallerId;
    }

    /**
     * Gets the phone property value. The phone property
     * @return string|null
    */
    public function getPhone(): ?string {
        return $this->phone;
    }

    /**
     * Gets the roleId property value. Role ID (ObjectId). Only platform admins can change roles.
     * @return string|null
    */
    public function getRoleId(): ?string {
        return $this->roleId;
    }

    /**
     * Gets the settings property value. Notification opt-ins managed on the user’s behalf. Only provided fields are written; signatures are self-service and are rejected here.
     * @return UpdateUserAdminSettings|null
    */
    public function getSettings(): ?UpdateUserAdminSettings {
        return $this->settings;
    }

    /**
     * Gets the status property value. User status
     * @return UpdateUser_status|null
    */
    public function getStatus(): ?UpdateUser_status {
        return $this->status;
    }

    /**
     * Gets the timezone property value. The timezone property
     * @return string|null
    */
    public function getTimezone(): ?string {
        return $this->timezone;
    }

    /**
     * Gets the voicemail property value. Voicemail settings for this user in the active organization (ADR 0177); written to their membership there (ADR 0373 decision 8)
     * @return UpdateUserVoicemail|null
    */
    public function getVoicemail(): ?UpdateUserVoicemail {
        return $this->voicemail;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('avatar', $this->getAvatar());
        $writer->writeStringValue('faxNumber', $this->getFaxNumber());
        $writer->writeStringValue('firstName', $this->getFirstName());
        $writer->writeStringValue('jobTitle', $this->getJobTitle());
        $writer->writeStringValue('lastName', $this->getLastName());
        $writer->writeStringValue('middleName', $this->getMiddleName());
        $writer->writeObjectValue('notificationSettings', $this->getNotificationSettings());
        $writer->writeStringValue('officeId', $this->getOfficeId());
        $writer->writeObjectValue('outboundCallerId', $this->getOutboundCallerId());
        $writer->writeStringValue('phone', $this->getPhone());
        $writer->writeStringValue('roleId', $this->getRoleId());
        $writer->writeObjectValue('settings', $this->getSettings());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('timezone', $this->getTimezone());
        $writer->writeObjectValue('voicemail', $this->getVoicemail());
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
     * Sets the avatar property value. Avatar file ID (ref: File)
     * @param string|null $value Value to set for the avatar property.
    */
    public function setAvatar(?string $value): void {
        $this->avatar = $value;
    }

    /**
     * Sets the faxNumber property value. Fax number
     * @param string|null $value Value to set for the faxNumber property.
    */
    public function setFaxNumber(?string $value): void {
        $this->faxNumber = $value;
    }

    /**
     * Sets the firstName property value. The firstName property
     * @param string|null $value Value to set for the firstName property.
    */
    public function setFirstName(?string $value): void {
        $this->firstName = $value;
    }

    /**
     * Sets the jobTitle property value. Job title shown after the name in outbound emails (e.g. "Producer").
     * @param string|null $value Value to set for the jobTitle property.
    */
    public function setJobTitle(?string $value): void {
        $this->jobTitle = $value;
    }

    /**
     * Sets the lastName property value. The lastName property
     * @param string|null $value Value to set for the lastName property.
    */
    public function setLastName(?string $value): void {
        $this->lastName = $value;
    }

    /**
     * Sets the middleName property value. The middleName property
     * @param string|null $value Value to set for the middleName property.
    */
    public function setMiddleName(?string $value): void {
        $this->middleName = $value;
    }

    /**
     * Sets the notificationSettings property value. Customer notification preferences. Complete object when present.
     * @param UpdateUserNotificationSettingsDto|null $value Value to set for the notificationSettings property.
    */
    public function setNotificationSettings(?UpdateUserNotificationSettingsDto $value): void {
        $this->notificationSettings = $value;
    }

    /**
     * Sets the officeId property value. Office ID this user belongs to (ref: Office)
     * @param string|null $value Value to set for the officeId property.
    */
    public function setOfficeId(?string $value): void {
        $this->officeId = $value;
    }

    /**
     * Sets the outboundCallerId property value. Outbound caller ID presented for this user in the active organization, in the shared outbound caller-ID shape (#1737); written to their membership there (ADR 0373 decision 8). An organization control, so it is set here rather than by the user. Setting or changing it clears the verified state — an `external_number` is ignored at call time until ownership is confirmed via POST /v1/voip/caller-id-verifications/user/{userId}. Set `null` to clear.
     * @param UpdateUser_outboundCallerId|null $value Value to set for the outboundCallerId property.
    */
    public function setOutboundCallerId(?UpdateUser_outboundCallerId $value): void {
        $this->outboundCallerId = $value;
    }

    /**
     * Sets the phone property value. The phone property
     * @param string|null $value Value to set for the phone property.
    */
    public function setPhone(?string $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the roleId property value. Role ID (ObjectId). Only platform admins can change roles.
     * @param string|null $value Value to set for the roleId property.
    */
    public function setRoleId(?string $value): void {
        $this->roleId = $value;
    }

    /**
     * Sets the settings property value. Notification opt-ins managed on the user’s behalf. Only provided fields are written; signatures are self-service and are rejected here.
     * @param UpdateUserAdminSettings|null $value Value to set for the settings property.
    */
    public function setSettings(?UpdateUserAdminSettings $value): void {
        $this->settings = $value;
    }

    /**
     * Sets the status property value. User status
     * @param UpdateUser_status|null $value Value to set for the status property.
    */
    public function setStatus(?UpdateUser_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the timezone property value. The timezone property
     * @param string|null $value Value to set for the timezone property.
    */
    public function setTimezone(?string $value): void {
        $this->timezone = $value;
    }

    /**
     * Sets the voicemail property value. Voicemail settings for this user in the active organization (ADR 0177); written to their membership there (ADR 0373 decision 8)
     * @param UpdateUserVoicemail|null $value Value to set for the voicemail property.
    */
    public function setVoicemail(?UpdateUserVoicemail $value): void {
        $this->voicemail = $value;
    }

}
