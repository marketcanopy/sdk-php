<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UpdateContact implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PostalAddressDto|null $address The contact's address of record
    */
    private ?PostalAddressDto $address = null;
    
    /**
     * @var string|null $avatarFileId Avatar File id (ref: File), or null to remove the contact's avatar. Upload the image first with refType `Contact` and refId set to this contact.
    */
    private ?string $avatarFileId = null;
    
    /**
     * @var bool|null $chatFollowupOptOut Opt the contact out of chat follow-up messages
    */
    private ?bool $chatFollowupOptOut = null;
    
    /**
     * @var string|null $companyName The companyName property
    */
    private ?string $companyName = null;
    
    /**
     * @var string|null $displayName The displayName property
    */
    private ?string $displayName = null;
    
    /**
     * @var string|null $externalId The org's own CRM id for this person
    */
    private ?string $externalId = null;
    
    /**
     * @var string|null $faxPhoneE164 Fax number (E.164); a fax sent to it is linked to the contact. null removes it (ADR 0406 decision 11).
    */
    private ?string $faxPhoneE164 = null;
    
    /**
     * @var string|null $firstName The firstName property
    */
    private ?string $firstName = null;
    
    /**
     * @var string|null $lastName The lastName property
    */
    private ?string $lastName = null;
    
    /**
     * @var string|null $middleName The middleName property
    */
    private ?string $middleName = null;
    
    /**
     * @var string|null $ownerUserId Owner: an active member of the organization, or null for no owner (ADR 0694 decision 1).
    */
    private ?string $ownerUserId = null;
    
    /**
     * @var string|null $primaryEmail The primaryEmail property
    */
    private ?string $primaryEmail = null;
    
    /**
     * @var string|null $primaryPhoneE164 The primaryPhoneE164 property
    */
    private ?string $primaryPhoneE164 = null;
    
    /**
     * Instantiates a new UpdateContact and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateContact
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateContact {
        return new UpdateContact();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the address property value. The contact's address of record
     * @return PostalAddressDto|null
    */
    public function getAddress(): ?PostalAddressDto {
        return $this->address;
    }

    /**
     * Gets the avatarFileId property value. Avatar File id (ref: File), or null to remove the contact's avatar. Upload the image first with refType `Contact` and refId set to this contact.
     * @return string|null
    */
    public function getAvatarFileId(): ?string {
        return $this->avatarFileId;
    }

    /**
     * Gets the chatFollowupOptOut property value. Opt the contact out of chat follow-up messages
     * @return bool|null
    */
    public function getChatFollowupOptOut(): ?bool {
        return $this->chatFollowupOptOut;
    }

    /**
     * Gets the companyName property value. The companyName property
     * @return string|null
    */
    public function getCompanyName(): ?string {
        return $this->companyName;
    }

    /**
     * Gets the displayName property value. The displayName property
     * @return string|null
    */
    public function getDisplayName(): ?string {
        return $this->displayName;
    }

    /**
     * Gets the externalId property value. The org's own CRM id for this person
     * @return string|null
    */
    public function getExternalId(): ?string {
        return $this->externalId;
    }

    /**
     * Gets the faxPhoneE164 property value. Fax number (E.164); a fax sent to it is linked to the contact. null removes it (ADR 0406 decision 11).
     * @return string|null
    */
    public function getFaxPhoneE164(): ?string {
        return $this->faxPhoneE164;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'address' => fn(ParseNode $n) => $o->setAddress($n->getObjectValue([PostalAddressDto::class, 'createFromDiscriminatorValue'])),
            'avatarFileId' => fn(ParseNode $n) => $o->setAvatarFileId($n->getStringValue()),
            'chatFollowupOptOut' => fn(ParseNode $n) => $o->setChatFollowupOptOut($n->getBooleanValue()),
            'companyName' => fn(ParseNode $n) => $o->setCompanyName($n->getStringValue()),
            'displayName' => fn(ParseNode $n) => $o->setDisplayName($n->getStringValue()),
            'externalId' => fn(ParseNode $n) => $o->setExternalId($n->getStringValue()),
            'faxPhoneE164' => fn(ParseNode $n) => $o->setFaxPhoneE164($n->getStringValue()),
            'firstName' => fn(ParseNode $n) => $o->setFirstName($n->getStringValue()),
            'lastName' => fn(ParseNode $n) => $o->setLastName($n->getStringValue()),
            'middleName' => fn(ParseNode $n) => $o->setMiddleName($n->getStringValue()),
            'ownerUserId' => fn(ParseNode $n) => $o->setOwnerUserId($n->getStringValue()),
            'primaryEmail' => fn(ParseNode $n) => $o->setPrimaryEmail($n->getStringValue()),
            'primaryPhoneE164' => fn(ParseNode $n) => $o->setPrimaryPhoneE164($n->getStringValue()),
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
     * Gets the ownerUserId property value. Owner: an active member of the organization, or null for no owner (ADR 0694 decision 1).
     * @return string|null
    */
    public function getOwnerUserId(): ?string {
        return $this->ownerUserId;
    }

    /**
     * Gets the primaryEmail property value. The primaryEmail property
     * @return string|null
    */
    public function getPrimaryEmail(): ?string {
        return $this->primaryEmail;
    }

    /**
     * Gets the primaryPhoneE164 property value. The primaryPhoneE164 property
     * @return string|null
    */
    public function getPrimaryPhoneE164(): ?string {
        return $this->primaryPhoneE164;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('address', $this->getAddress());
        $writer->writeStringValue('avatarFileId', $this->getAvatarFileId());
        $writer->writeBooleanValue('chatFollowupOptOut', $this->getChatFollowupOptOut());
        $writer->writeStringValue('companyName', $this->getCompanyName());
        $writer->writeStringValue('displayName', $this->getDisplayName());
        $writer->writeStringValue('externalId', $this->getExternalId());
        $writer->writeStringValue('faxPhoneE164', $this->getFaxPhoneE164());
        $writer->writeStringValue('firstName', $this->getFirstName());
        $writer->writeStringValue('lastName', $this->getLastName());
        $writer->writeStringValue('middleName', $this->getMiddleName());
        $writer->writeStringValue('ownerUserId', $this->getOwnerUserId());
        $writer->writeStringValue('primaryEmail', $this->getPrimaryEmail());
        $writer->writeStringValue('primaryPhoneE164', $this->getPrimaryPhoneE164());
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
     * Sets the address property value. The contact's address of record
     * @param PostalAddressDto|null $value Value to set for the address property.
    */
    public function setAddress(?PostalAddressDto $value): void {
        $this->address = $value;
    }

    /**
     * Sets the avatarFileId property value. Avatar File id (ref: File), or null to remove the contact's avatar. Upload the image first with refType `Contact` and refId set to this contact.
     * @param string|null $value Value to set for the avatarFileId property.
    */
    public function setAvatarFileId(?string $value): void {
        $this->avatarFileId = $value;
    }

    /**
     * Sets the chatFollowupOptOut property value. Opt the contact out of chat follow-up messages
     * @param bool|null $value Value to set for the chatFollowupOptOut property.
    */
    public function setChatFollowupOptOut(?bool $value): void {
        $this->chatFollowupOptOut = $value;
    }

    /**
     * Sets the companyName property value. The companyName property
     * @param string|null $value Value to set for the companyName property.
    */
    public function setCompanyName(?string $value): void {
        $this->companyName = $value;
    }

    /**
     * Sets the displayName property value. The displayName property
     * @param string|null $value Value to set for the displayName property.
    */
    public function setDisplayName(?string $value): void {
        $this->displayName = $value;
    }

    /**
     * Sets the externalId property value. The org's own CRM id for this person
     * @param string|null $value Value to set for the externalId property.
    */
    public function setExternalId(?string $value): void {
        $this->externalId = $value;
    }

    /**
     * Sets the faxPhoneE164 property value. Fax number (E.164); a fax sent to it is linked to the contact. null removes it (ADR 0406 decision 11).
     * @param string|null $value Value to set for the faxPhoneE164 property.
    */
    public function setFaxPhoneE164(?string $value): void {
        $this->faxPhoneE164 = $value;
    }

    /**
     * Sets the firstName property value. The firstName property
     * @param string|null $value Value to set for the firstName property.
    */
    public function setFirstName(?string $value): void {
        $this->firstName = $value;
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
     * Sets the ownerUserId property value. Owner: an active member of the organization, or null for no owner (ADR 0694 decision 1).
     * @param string|null $value Value to set for the ownerUserId property.
    */
    public function setOwnerUserId(?string $value): void {
        $this->ownerUserId = $value;
    }

    /**
     * Sets the primaryEmail property value. The primaryEmail property
     * @param string|null $value Value to set for the primaryEmail property.
    */
    public function setPrimaryEmail(?string $value): void {
        $this->primaryEmail = $value;
    }

    /**
     * Sets the primaryPhoneE164 property value. The primaryPhoneE164 property
     * @param string|null $value Value to set for the primaryPhoneE164 property.
    */
    public function setPrimaryPhoneE164(?string $value): void {
        $this->primaryPhoneE164 = $value;
    }

}
