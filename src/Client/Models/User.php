<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class User implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var User_availability|null $availability Organization-visible user availability (ADR-0195)
    */
    private ?User_availability $availability = null;
    
    /**
     * @var string|null $avatar Avatar file ID (ref: File)
    */
    private ?string $avatar = null;
    
    /**
     * @var string|null $avatarUrl Stable API path for the user's avatar image, empty when the user has no avatar or its file is missing. Fetch it as an image; the endpoint redirects to short-lived storage. Do not treat it as a direct storage URL.
    */
    private ?string $avatarUrl = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $email Email address
    */
    private ?string $email = null;
    
    /**
     * @var bool|null $emailVerified Whether the email address has been verified
    */
    private ?bool $emailVerified = null;
    
    /**
     * @var string|null $faxNumber Fax number
    */
    private ?string $faxNumber = null;
    
    /**
     * @var string|null $firstName First name
    */
    private ?string $firstName = null;
    
    /**
     * @var UserHomeOrganization|null $homeOrganization The person's home organization, which owns their identity (ADR 0373 decision 15). When it is not the acting organization, identity fields, account status, password reset and email or mobile changes are refused with 403; the role, membership and voice settings stay writable.
    */
    private ?UserHomeOrganization $homeOrganization = null;
    
    /**
     * @var string|null $id User ID
    */
    private ?string $id = null;
    
    /**
     * @var array<InviteDelivery>|null $invites Only in the answer to `POST /users` with `inviteChannels`: whether each invite went out.
    */
    private ?array $invites = null;
    
    /**
     * @var bool|null $isPrimaryAdmin Whether this user is the primary administrator of the active organization.
    */
    private ?bool $isPrimaryAdmin = null;
    
    /**
     * @var string|null $jobTitle Job title shown after the name in outbound emails
    */
    private ?string $jobTitle = null;
    
    /**
     * @var string|null $language The language this person reads and speaks (ISO 639-1). Calls they answer and manage translate into it; unset means English.
    */
    private ?string $language = null;
    
    /**
     * @var string|null $lastName Last name
    */
    private ?string $lastName = null;
    
    /**
     * @var string|null $middleName Middle name
    */
    private ?string $middleName = null;
    
    /**
     * @var string|null $mobile Mobile number
    */
    private ?string $mobile = null;
    
    /**
     * @var bool|null $mobileVerified Whether the mobile number has been verified
    */
    private ?bool $mobileVerified = null;
    
    /**
     * @var string|null $officeId Office this user belongs to (ref: Office)
    */
    private ?string $officeId = null;
    
    /**
     * @var User_onboardingStatus|null $onboardingStatus ADR 0300 decision 3: a projection of the derived onboarding step plan, never a stored fact. `pending_profile` while an identity step (email, mobile, factor) is pending; `pending_org` while only organization steps are, or while the organization runs a profile it has not completed; `complete` otherwise. On `/users/me` it is derived for the ACTIVE organization; on other user surfaces it reflects the identity steps only.
    */
    private ?User_onboardingStatus $onboardingStatus = null;
    
    /**
     * @var UserOrganizationContext|null $organization User's organization context (id, name, defaults)
    */
    private ?UserOrganizationContext $organization = null;
    
    /**
     * @var OutboundCallerId|null $outboundCallerId Outbound caller ID presented for this user in this response's organization, in the shared outbound caller-ID shape (#1737). Read from their membership there (ADR 0373 decision 8). An organization control, set by an admin. `verifiedAt` unset on an `external_number` means it is ignored during caller-ID resolution.
    */
    private ?OutboundCallerId $outboundCallerId = null;
    
    /**
     * @var string|null $phone Phone number
    */
    private ?string $phone = null;
    
    /**
     * @var string|null $phoneNumberId The user's work number in this response's organization (ref: PhoneNumber) — the number they place and receive calls on there, and the default outbound caller ID. Read from their membership in that organization (ADR 0373 decision 8). Managed through PUT/DELETE /v1/users/:id/phone-number, not this DTO.
    */
    private ?string $phoneNumberId = null;
    
    /**
     * @var string|null $roleId Role ID
    */
    private ?string $roleId = null;
    
    /**
     * @var UserSettings|null $settings User's settings
    */
    private ?UserSettings $settings = null;
    
    /**
     * @var User_status|null $status User status
    */
    private ?User_status $status = null;
    
    /**
     * @var string|null $timezone Timezone
    */
    private ?string $timezone = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var UserVoicemail|null $voicemail User's voicemail configuration in this response's organization (ADR 0177), read from their membership there (ADR 0373 decision 8). Reachability is derived from the voip.voicemail entitlement, not stored here.
    */
    private ?UserVoicemail $voicemail = null;
    
    /**
     * Instantiates a new User and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return User
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): User {
        return new User();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the availability property value. Organization-visible user availability (ADR-0195)
     * @return User_availability|null
    */
    public function getAvailability(): ?User_availability {
        return $this->availability;
    }

    /**
     * Gets the avatar property value. Avatar file ID (ref: File)
     * @return string|null
    */
    public function getAvatar(): ?string {
        return $this->avatar;
    }

    /**
     * Gets the avatarUrl property value. Stable API path for the user's avatar image, empty when the user has no avatar or its file is missing. Fetch it as an image; the endpoint redirects to short-lived storage. Do not treat it as a direct storage URL.
     * @return string|null
    */
    public function getAvatarUrl(): ?string {
        return $this->avatarUrl;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the email property value. Email address
     * @return string|null
    */
    public function getEmail(): ?string {
        return $this->email;
    }

    /**
     * Gets the emailVerified property value. Whether the email address has been verified
     * @return bool|null
    */
    public function getEmailVerified(): ?bool {
        return $this->emailVerified;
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
            'availability' => fn(ParseNode $n) => $o->setAvailability($n->getEnumValue(User_availability::class)),
            'avatar' => fn(ParseNode $n) => $o->setAvatar($n->getStringValue()),
            'avatarUrl' => fn(ParseNode $n) => $o->setAvatarUrl($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'email' => fn(ParseNode $n) => $o->setEmail($n->getStringValue()),
            'emailVerified' => fn(ParseNode $n) => $o->setEmailVerified($n->getBooleanValue()),
            'faxNumber' => fn(ParseNode $n) => $o->setFaxNumber($n->getStringValue()),
            'firstName' => fn(ParseNode $n) => $o->setFirstName($n->getStringValue()),
            'homeOrganization' => fn(ParseNode $n) => $o->setHomeOrganization($n->getObjectValue([UserHomeOrganization::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invites' => fn(ParseNode $n) => $o->setInvites($n->getCollectionOfObjectValues([InviteDelivery::class, 'createFromDiscriminatorValue'])),
            'isPrimaryAdmin' => fn(ParseNode $n) => $o->setIsPrimaryAdmin($n->getBooleanValue()),
            'jobTitle' => fn(ParseNode $n) => $o->setJobTitle($n->getStringValue()),
            'language' => fn(ParseNode $n) => $o->setLanguage($n->getStringValue()),
            'lastName' => fn(ParseNode $n) => $o->setLastName($n->getStringValue()),
            'middleName' => fn(ParseNode $n) => $o->setMiddleName($n->getStringValue()),
            'mobile' => fn(ParseNode $n) => $o->setMobile($n->getStringValue()),
            'mobileVerified' => fn(ParseNode $n) => $o->setMobileVerified($n->getBooleanValue()),
            'officeId' => fn(ParseNode $n) => $o->setOfficeId($n->getStringValue()),
            'onboardingStatus' => fn(ParseNode $n) => $o->setOnboardingStatus($n->getEnumValue(User_onboardingStatus::class)),
            'organization' => fn(ParseNode $n) => $o->setOrganization($n->getObjectValue([UserOrganizationContext::class, 'createFromDiscriminatorValue'])),
            'outboundCallerId' => fn(ParseNode $n) => $o->setOutboundCallerId($n->getObjectValue([OutboundCallerId::class, 'createFromDiscriminatorValue'])),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getStringValue()),
            'phoneNumberId' => fn(ParseNode $n) => $o->setPhoneNumberId($n->getStringValue()),
            'roleId' => fn(ParseNode $n) => $o->setRoleId($n->getStringValue()),
            'settings' => fn(ParseNode $n) => $o->setSettings($n->getObjectValue([UserSettings::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(User_status::class)),
            'timezone' => fn(ParseNode $n) => $o->setTimezone($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'voicemail' => fn(ParseNode $n) => $o->setVoicemail($n->getObjectValue([UserVoicemail::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the firstName property value. First name
     * @return string|null
    */
    public function getFirstName(): ?string {
        return $this->firstName;
    }

    /**
     * Gets the homeOrganization property value. The person's home organization, which owns their identity (ADR 0373 decision 15). When it is not the acting organization, identity fields, account status, password reset and email or mobile changes are refused with 403; the role, membership and voice settings stay writable.
     * @return UserHomeOrganization|null
    */
    public function getHomeOrganization(): ?UserHomeOrganization {
        return $this->homeOrganization;
    }

    /**
     * Gets the id property value. User ID
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the invites property value. Only in the answer to `POST /users` with `inviteChannels`: whether each invite went out.
     * @return array<InviteDelivery>|null
    */
    public function getInvites(): ?array {
        return $this->invites;
    }

    /**
     * Gets the isPrimaryAdmin property value. Whether this user is the primary administrator of the active organization.
     * @return bool|null
    */
    public function getIsPrimaryAdmin(): ?bool {
        return $this->isPrimaryAdmin;
    }

    /**
     * Gets the jobTitle property value. Job title shown after the name in outbound emails
     * @return string|null
    */
    public function getJobTitle(): ?string {
        return $this->jobTitle;
    }

    /**
     * Gets the language property value. The language this person reads and speaks (ISO 639-1). Calls they answer and manage translate into it; unset means English.
     * @return string|null
    */
    public function getLanguage(): ?string {
        return $this->language;
    }

    /**
     * Gets the lastName property value. Last name
     * @return string|null
    */
    public function getLastName(): ?string {
        return $this->lastName;
    }

    /**
     * Gets the middleName property value. Middle name
     * @return string|null
    */
    public function getMiddleName(): ?string {
        return $this->middleName;
    }

    /**
     * Gets the mobile property value. Mobile number
     * @return string|null
    */
    public function getMobile(): ?string {
        return $this->mobile;
    }

    /**
     * Gets the mobileVerified property value. Whether the mobile number has been verified
     * @return bool|null
    */
    public function getMobileVerified(): ?bool {
        return $this->mobileVerified;
    }

    /**
     * Gets the officeId property value. Office this user belongs to (ref: Office)
     * @return string|null
    */
    public function getOfficeId(): ?string {
        return $this->officeId;
    }

    /**
     * Gets the onboardingStatus property value. ADR 0300 decision 3: a projection of the derived onboarding step plan, never a stored fact. `pending_profile` while an identity step (email, mobile, factor) is pending; `pending_org` while only organization steps are, or while the organization runs a profile it has not completed; `complete` otherwise. On `/users/me` it is derived for the ACTIVE organization; on other user surfaces it reflects the identity steps only.
     * @return User_onboardingStatus|null
    */
    public function getOnboardingStatus(): ?User_onboardingStatus {
        return $this->onboardingStatus;
    }

    /**
     * Gets the organization property value. User's organization context (id, name, defaults)
     * @return UserOrganizationContext|null
    */
    public function getOrganization(): ?UserOrganizationContext {
        return $this->organization;
    }

    /**
     * Gets the outboundCallerId property value. Outbound caller ID presented for this user in this response's organization, in the shared outbound caller-ID shape (#1737). Read from their membership there (ADR 0373 decision 8). An organization control, set by an admin. `verifiedAt` unset on an `external_number` means it is ignored during caller-ID resolution.
     * @return OutboundCallerId|null
    */
    public function getOutboundCallerId(): ?OutboundCallerId {
        return $this->outboundCallerId;
    }

    /**
     * Gets the phone property value. Phone number
     * @return string|null
    */
    public function getPhone(): ?string {
        return $this->phone;
    }

    /**
     * Gets the phoneNumberId property value. The user's work number in this response's organization (ref: PhoneNumber) — the number they place and receive calls on there, and the default outbound caller ID. Read from their membership in that organization (ADR 0373 decision 8). Managed through PUT/DELETE /v1/users/:id/phone-number, not this DTO.
     * @return string|null
    */
    public function getPhoneNumberId(): ?string {
        return $this->phoneNumberId;
    }

    /**
     * Gets the roleId property value. Role ID
     * @return string|null
    */
    public function getRoleId(): ?string {
        return $this->roleId;
    }

    /**
     * Gets the settings property value. User's settings
     * @return UserSettings|null
    */
    public function getSettings(): ?UserSettings {
        return $this->settings;
    }

    /**
     * Gets the status property value. User status
     * @return User_status|null
    */
    public function getStatus(): ?User_status {
        return $this->status;
    }

    /**
     * Gets the timezone property value. Timezone
     * @return string|null
    */
    public function getTimezone(): ?string {
        return $this->timezone;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the voicemail property value. User's voicemail configuration in this response's organization (ADR 0177), read from their membership there (ADR 0373 decision 8). Reachability is derived from the voip.voicemail entitlement, not stored here.
     * @return UserVoicemail|null
    */
    public function getVoicemail(): ?UserVoicemail {
        return $this->voicemail;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('availability', $this->getAvailability());
        $writer->writeStringValue('avatar', $this->getAvatar());
        $writer->writeStringValue('avatarUrl', $this->getAvatarUrl());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('email', $this->getEmail());
        $writer->writeBooleanValue('emailVerified', $this->getEmailVerified());
        $writer->writeStringValue('faxNumber', $this->getFaxNumber());
        $writer->writeStringValue('firstName', $this->getFirstName());
        $writer->writeObjectValue('homeOrganization', $this->getHomeOrganization());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeCollectionOfObjectValues('invites', $this->getInvites());
        $writer->writeBooleanValue('isPrimaryAdmin', $this->getIsPrimaryAdmin());
        $writer->writeStringValue('jobTitle', $this->getJobTitle());
        $writer->writeStringValue('language', $this->getLanguage());
        $writer->writeStringValue('lastName', $this->getLastName());
        $writer->writeStringValue('middleName', $this->getMiddleName());
        $writer->writeStringValue('mobile', $this->getMobile());
        $writer->writeBooleanValue('mobileVerified', $this->getMobileVerified());
        $writer->writeStringValue('officeId', $this->getOfficeId());
        $writer->writeEnumValue('onboardingStatus', $this->getOnboardingStatus());
        $writer->writeObjectValue('organization', $this->getOrganization());
        $writer->writeObjectValue('outboundCallerId', $this->getOutboundCallerId());
        $writer->writeStringValue('phone', $this->getPhone());
        $writer->writeStringValue('phoneNumberId', $this->getPhoneNumberId());
        $writer->writeStringValue('roleId', $this->getRoleId());
        $writer->writeObjectValue('settings', $this->getSettings());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('timezone', $this->getTimezone());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the availability property value. Organization-visible user availability (ADR-0195)
     * @param User_availability|null $value Value to set for the availability property.
    */
    public function setAvailability(?User_availability $value): void {
        $this->availability = $value;
    }

    /**
     * Sets the avatar property value. Avatar file ID (ref: File)
     * @param string|null $value Value to set for the avatar property.
    */
    public function setAvatar(?string $value): void {
        $this->avatar = $value;
    }

    /**
     * Sets the avatarUrl property value. Stable API path for the user's avatar image, empty when the user has no avatar or its file is missing. Fetch it as an image; the endpoint redirects to short-lived storage. Do not treat it as a direct storage URL.
     * @param string|null $value Value to set for the avatarUrl property.
    */
    public function setAvatarUrl(?string $value): void {
        $this->avatarUrl = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the email property value. Email address
     * @param string|null $value Value to set for the email property.
    */
    public function setEmail(?string $value): void {
        $this->email = $value;
    }

    /**
     * Sets the emailVerified property value. Whether the email address has been verified
     * @param bool|null $value Value to set for the emailVerified property.
    */
    public function setEmailVerified(?bool $value): void {
        $this->emailVerified = $value;
    }

    /**
     * Sets the faxNumber property value. Fax number
     * @param string|null $value Value to set for the faxNumber property.
    */
    public function setFaxNumber(?string $value): void {
        $this->faxNumber = $value;
    }

    /**
     * Sets the firstName property value. First name
     * @param string|null $value Value to set for the firstName property.
    */
    public function setFirstName(?string $value): void {
        $this->firstName = $value;
    }

    /**
     * Sets the homeOrganization property value. The person's home organization, which owns their identity (ADR 0373 decision 15). When it is not the acting organization, identity fields, account status, password reset and email or mobile changes are refused with 403; the role, membership and voice settings stay writable.
     * @param UserHomeOrganization|null $value Value to set for the homeOrganization property.
    */
    public function setHomeOrganization(?UserHomeOrganization $value): void {
        $this->homeOrganization = $value;
    }

    /**
     * Sets the id property value. User ID
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the invites property value. Only in the answer to `POST /users` with `inviteChannels`: whether each invite went out.
     * @param array<InviteDelivery>|null $value Value to set for the invites property.
    */
    public function setInvites(?array $value): void {
        $this->invites = $value;
    }

    /**
     * Sets the isPrimaryAdmin property value. Whether this user is the primary administrator of the active organization.
     * @param bool|null $value Value to set for the isPrimaryAdmin property.
    */
    public function setIsPrimaryAdmin(?bool $value): void {
        $this->isPrimaryAdmin = $value;
    }

    /**
     * Sets the jobTitle property value. Job title shown after the name in outbound emails
     * @param string|null $value Value to set for the jobTitle property.
    */
    public function setJobTitle(?string $value): void {
        $this->jobTitle = $value;
    }

    /**
     * Sets the language property value. The language this person reads and speaks (ISO 639-1). Calls they answer and manage translate into it; unset means English.
     * @param string|null $value Value to set for the language property.
    */
    public function setLanguage(?string $value): void {
        $this->language = $value;
    }

    /**
     * Sets the lastName property value. Last name
     * @param string|null $value Value to set for the lastName property.
    */
    public function setLastName(?string $value): void {
        $this->lastName = $value;
    }

    /**
     * Sets the middleName property value. Middle name
     * @param string|null $value Value to set for the middleName property.
    */
    public function setMiddleName(?string $value): void {
        $this->middleName = $value;
    }

    /**
     * Sets the mobile property value. Mobile number
     * @param string|null $value Value to set for the mobile property.
    */
    public function setMobile(?string $value): void {
        $this->mobile = $value;
    }

    /**
     * Sets the mobileVerified property value. Whether the mobile number has been verified
     * @param bool|null $value Value to set for the mobileVerified property.
    */
    public function setMobileVerified(?bool $value): void {
        $this->mobileVerified = $value;
    }

    /**
     * Sets the officeId property value. Office this user belongs to (ref: Office)
     * @param string|null $value Value to set for the officeId property.
    */
    public function setOfficeId(?string $value): void {
        $this->officeId = $value;
    }

    /**
     * Sets the onboardingStatus property value. ADR 0300 decision 3: a projection of the derived onboarding step plan, never a stored fact. `pending_profile` while an identity step (email, mobile, factor) is pending; `pending_org` while only organization steps are, or while the organization runs a profile it has not completed; `complete` otherwise. On `/users/me` it is derived for the ACTIVE organization; on other user surfaces it reflects the identity steps only.
     * @param User_onboardingStatus|null $value Value to set for the onboardingStatus property.
    */
    public function setOnboardingStatus(?User_onboardingStatus $value): void {
        $this->onboardingStatus = $value;
    }

    /**
     * Sets the organization property value. User's organization context (id, name, defaults)
     * @param UserOrganizationContext|null $value Value to set for the organization property.
    */
    public function setOrganization(?UserOrganizationContext $value): void {
        $this->organization = $value;
    }

    /**
     * Sets the outboundCallerId property value. Outbound caller ID presented for this user in this response's organization, in the shared outbound caller-ID shape (#1737). Read from their membership there (ADR 0373 decision 8). An organization control, set by an admin. `verifiedAt` unset on an `external_number` means it is ignored during caller-ID resolution.
     * @param OutboundCallerId|null $value Value to set for the outboundCallerId property.
    */
    public function setOutboundCallerId(?OutboundCallerId $value): void {
        $this->outboundCallerId = $value;
    }

    /**
     * Sets the phone property value. Phone number
     * @param string|null $value Value to set for the phone property.
    */
    public function setPhone(?string $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the phoneNumberId property value. The user's work number in this response's organization (ref: PhoneNumber) — the number they place and receive calls on there, and the default outbound caller ID. Read from their membership in that organization (ADR 0373 decision 8). Managed through PUT/DELETE /v1/users/:id/phone-number, not this DTO.
     * @param string|null $value Value to set for the phoneNumberId property.
    */
    public function setPhoneNumberId(?string $value): void {
        $this->phoneNumberId = $value;
    }

    /**
     * Sets the roleId property value. Role ID
     * @param string|null $value Value to set for the roleId property.
    */
    public function setRoleId(?string $value): void {
        $this->roleId = $value;
    }

    /**
     * Sets the settings property value. User's settings
     * @param UserSettings|null $value Value to set for the settings property.
    */
    public function setSettings(?UserSettings $value): void {
        $this->settings = $value;
    }

    /**
     * Sets the status property value. User status
     * @param User_status|null $value Value to set for the status property.
    */
    public function setStatus(?User_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the timezone property value. Timezone
     * @param string|null $value Value to set for the timezone property.
    */
    public function setTimezone(?string $value): void {
        $this->timezone = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the voicemail property value. User's voicemail configuration in this response's organization (ADR 0177), read from their membership there (ADR 0373 decision 8). Reachability is derived from the voip.voicemail entitlement, not stored here.
     * @param UserVoicemail|null $value Value to set for the voicemail property.
    */
    public function setVoicemail(?UserVoicemail $value): void {
        $this->voicemail = $value;
    }

}
