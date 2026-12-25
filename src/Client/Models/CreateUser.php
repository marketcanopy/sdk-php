<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateUser implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $email The email property
    */
    private ?string $email = null;
    
    /**
     * @var string|null $faxNumber Fax number
    */
    private ?string $faxNumber = null;
    
    /**
     * @var string|null $firstName The firstName property
    */
    private ?string $firstName = null;
    
    /**
     * @var array<CreateUser_inviteChannels>|null $inviteChannels Invite the person to set their own password, by email, by text to `mobile`, or both. Give this or `password`, not both.
    */
    private ?array $inviteChannels = null;
    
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
     * @var string|null $mobile The mobile property
    */
    private ?string $mobile = null;
    
    /**
     * @var string|null $officeId Office ID this user belongs to (ref: Office)
    */
    private ?string $officeId = null;
    
    /**
     * @var string|null $password The password to set now. Min 8 chars, must contain uppercase, lowercase, number, and special char. Give this or `inviteChannels`, not both.
    */
    private ?string $password = null;
    
    /**
     * @var string|null $phone The phone property
    */
    private ?string $phone = null;
    
    /**
     * @var string|null $roleId Role ID (ObjectId) to grant in the active organization.
    */
    private ?string $roleId = null;
    
    /**
     * @var CreateUser_status|null $status The status property
    */
    private ?CreateUser_status $status = null;
    
    /**
     * Instantiates a new CreateUser and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setStatus(new CreateUser_status('active'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateUser
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateUser {
        return new CreateUser();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the email property value. The email property
     * @return string|null
    */
    public function getEmail(): ?string {
        return $this->email;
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
            'email' => fn(ParseNode $n) => $o->setEmail($n->getStringValue()),
            'faxNumber' => fn(ParseNode $n) => $o->setFaxNumber($n->getStringValue()),
            'firstName' => fn(ParseNode $n) => $o->setFirstName($n->getStringValue()),
            'inviteChannels' => fn(ParseNode $n) => $o->setInviteChannels($n->getCollectionOfEnumValues(CreateUser_inviteChannels::class)),
            'jobTitle' => fn(ParseNode $n) => $o->setJobTitle($n->getStringValue()),
            'lastName' => fn(ParseNode $n) => $o->setLastName($n->getStringValue()),
            'middleName' => fn(ParseNode $n) => $o->setMiddleName($n->getStringValue()),
            'mobile' => fn(ParseNode $n) => $o->setMobile($n->getStringValue()),
            'officeId' => fn(ParseNode $n) => $o->setOfficeId($n->getStringValue()),
            'password' => fn(ParseNode $n) => $o->setPassword($n->getStringValue()),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getStringValue()),
            'roleId' => fn(ParseNode $n) => $o->setRoleId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(CreateUser_status::class)),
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
     * Gets the inviteChannels property value. Invite the person to set their own password, by email, by text to `mobile`, or both. Give this or `password`, not both.
     * @return array<CreateUser_inviteChannels>|null
    */
    public function getInviteChannels(): ?array {
        return $this->inviteChannels;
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
     * Gets the mobile property value. The mobile property
     * @return string|null
    */
    public function getMobile(): ?string {
        return $this->mobile;
    }

    /**
     * Gets the officeId property value. Office ID this user belongs to (ref: Office)
     * @return string|null
    */
    public function getOfficeId(): ?string {
        return $this->officeId;
    }

    /**
     * Gets the password property value. The password to set now. Min 8 chars, must contain uppercase, lowercase, number, and special char. Give this or `inviteChannels`, not both.
     * @return string|null
    */
    public function getPassword(): ?string {
        return $this->password;
    }

    /**
     * Gets the phone property value. The phone property
     * @return string|null
    */
    public function getPhone(): ?string {
        return $this->phone;
    }

    /**
     * Gets the roleId property value. Role ID (ObjectId) to grant in the active organization.
     * @return string|null
    */
    public function getRoleId(): ?string {
        return $this->roleId;
    }

    /**
     * Gets the status property value. The status property
     * @return CreateUser_status|null
    */
    public function getStatus(): ?CreateUser_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('email', $this->getEmail());
        $writer->writeStringValue('faxNumber', $this->getFaxNumber());
        $writer->writeStringValue('firstName', $this->getFirstName());
        $writer->writeCollectionOfEnumValues('inviteChannels', $this->getInviteChannels());
        $writer->writeStringValue('jobTitle', $this->getJobTitle());
        $writer->writeStringValue('lastName', $this->getLastName());
        $writer->writeStringValue('middleName', $this->getMiddleName());
        $writer->writeStringValue('mobile', $this->getMobile());
        $writer->writeStringValue('officeId', $this->getOfficeId());
        $writer->writeStringValue('password', $this->getPassword());
        $writer->writeStringValue('phone', $this->getPhone());
        $writer->writeStringValue('roleId', $this->getRoleId());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the email property value. The email property
     * @param string|null $value Value to set for the email property.
    */
    public function setEmail(?string $value): void {
        $this->email = $value;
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
     * Sets the inviteChannels property value. Invite the person to set their own password, by email, by text to `mobile`, or both. Give this or `password`, not both.
     * @param array<CreateUser_inviteChannels>|null $value Value to set for the inviteChannels property.
    */
    public function setInviteChannels(?array $value): void {
        $this->inviteChannels = $value;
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
     * Sets the mobile property value. The mobile property
     * @param string|null $value Value to set for the mobile property.
    */
    public function setMobile(?string $value): void {
        $this->mobile = $value;
    }

    /**
     * Sets the officeId property value. Office ID this user belongs to (ref: Office)
     * @param string|null $value Value to set for the officeId property.
    */
    public function setOfficeId(?string $value): void {
        $this->officeId = $value;
    }

    /**
     * Sets the password property value. The password to set now. Min 8 chars, must contain uppercase, lowercase, number, and special char. Give this or `inviteChannels`, not both.
     * @param string|null $value Value to set for the password property.
    */
    public function setPassword(?string $value): void {
        $this->password = $value;
    }

    /**
     * Sets the phone property value. The phone property
     * @param string|null $value Value to set for the phone property.
    */
    public function setPhone(?string $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the roleId property value. Role ID (ObjectId) to grant in the active organization.
     * @param string|null $value Value to set for the roleId property.
    */
    public function setRoleId(?string $value): void {
        $this->roleId = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param CreateUser_status|null $value Value to set for the status property.
    */
    public function setStatus(?CreateUser_status $value): void {
        $this->status = $value;
    }

}
