<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UserPublicRef implements AdditionalDataHolder, Parsable 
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
     * @var string|null $avatarUrl Stable API path for the user's avatar image. Absent when the user has no avatar. Fetch it as an image; the endpoint redirects to short-lived storage. Do not treat it as a direct storage URL.
    */
    private ?string $avatarUrl = null;
    
    /**
     * @var string|null $email Email address
    */
    private ?string $email = null;
    
    /**
     * @var bool|null $emailVerified Whether the email address has been verified
    */
    private ?bool $emailVerified = null;
    
    /**
     * @var string|null $firstName First name
    */
    private ?string $firstName = null;
    
    /**
     * @var string|null $id User ID
    */
    private ?string $id = null;
    
    /**
     * @var string|null $lastName Last name
    */
    private ?string $lastName = null;
    
    /**
     * @var string|null $middleName Middle name
    */
    private ?string $middleName = null;
    
    /**
     * @var bool|null $mobileVerified Whether the mobile number has been verified
    */
    private ?bool $mobileVerified = null;
    
    /**
     * @var UserPublicRef_status|null $status User status
    */
    private ?UserPublicRef_status $status = null;
    
    /**
     * @var string|null $timezone Timezone
    */
    private ?string $timezone = null;
    
    /**
     * Instantiates a new UserPublicRef and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UserPublicRef
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UserPublicRef {
        return new UserPublicRef();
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
     * Gets the avatarUrl property value. Stable API path for the user's avatar image. Absent when the user has no avatar. Fetch it as an image; the endpoint redirects to short-lived storage. Do not treat it as a direct storage URL.
     * @return string|null
    */
    public function getAvatarUrl(): ?string {
        return $this->avatarUrl;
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'avatar' => fn(ParseNode $n) => $o->setAvatar($n->getStringValue()),
            'avatarUrl' => fn(ParseNode $n) => $o->setAvatarUrl($n->getStringValue()),
            'email' => fn(ParseNode $n) => $o->setEmail($n->getStringValue()),
            'emailVerified' => fn(ParseNode $n) => $o->setEmailVerified($n->getBooleanValue()),
            'firstName' => fn(ParseNode $n) => $o->setFirstName($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastName' => fn(ParseNode $n) => $o->setLastName($n->getStringValue()),
            'middleName' => fn(ParseNode $n) => $o->setMiddleName($n->getStringValue()),
            'mobileVerified' => fn(ParseNode $n) => $o->setMobileVerified($n->getBooleanValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(UserPublicRef_status::class)),
            'timezone' => fn(ParseNode $n) => $o->setTimezone($n->getStringValue()),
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
     * Gets the id property value. User ID
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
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
     * Gets the mobileVerified property value. Whether the mobile number has been verified
     * @return bool|null
    */
    public function getMobileVerified(): ?bool {
        return $this->mobileVerified;
    }

    /**
     * Gets the status property value. User status
     * @return UserPublicRef_status|null
    */
    public function getStatus(): ?UserPublicRef_status {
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('avatar', $this->getAvatar());
        $writer->writeStringValue('avatarUrl', $this->getAvatarUrl());
        $writer->writeStringValue('email', $this->getEmail());
        $writer->writeBooleanValue('emailVerified', $this->getEmailVerified());
        $writer->writeStringValue('firstName', $this->getFirstName());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('lastName', $this->getLastName());
        $writer->writeStringValue('middleName', $this->getMiddleName());
        $writer->writeBooleanValue('mobileVerified', $this->getMobileVerified());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('timezone', $this->getTimezone());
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
     * Sets the avatarUrl property value. Stable API path for the user's avatar image. Absent when the user has no avatar. Fetch it as an image; the endpoint redirects to short-lived storage. Do not treat it as a direct storage URL.
     * @param string|null $value Value to set for the avatarUrl property.
    */
    public function setAvatarUrl(?string $value): void {
        $this->avatarUrl = $value;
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
     * Sets the firstName property value. First name
     * @param string|null $value Value to set for the firstName property.
    */
    public function setFirstName(?string $value): void {
        $this->firstName = $value;
    }

    /**
     * Sets the id property value. User ID
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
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
     * Sets the mobileVerified property value. Whether the mobile number has been verified
     * @param bool|null $value Value to set for the mobileVerified property.
    */
    public function setMobileVerified(?bool $value): void {
        $this->mobileVerified = $value;
    }

    /**
     * Sets the status property value. User status
     * @param UserPublicRef_status|null $value Value to set for the status property.
    */
    public function setStatus(?UserPublicRef_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the timezone property value. Timezone
     * @param string|null $value Value to set for the timezone property.
    */
    public function setTimezone(?string $value): void {
        $this->timezone = $value;
    }

}
