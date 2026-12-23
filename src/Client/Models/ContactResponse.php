<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ContactResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PostalAddress|null $address The address property
    */
    private ?PostalAddress $address = null;
    
    /**
     * @var string|null $avatarFileId The avatarFileId property
    */
    private ?string $avatarFileId = null;
    
    /**
     * @var string|null $avatarUrl Stable API path for the contact's avatar image. Absent when the contact has no avatar. Fetch it as an image; the endpoint redirects to short-lived storage. Do not treat it as a direct storage URL.
    */
    private ?string $avatarUrl = null;
    
    /**
     * @var bool|null $blocked True when a firewall rule names this contact.
    */
    private ?bool $blocked = null;
    
    /**
     * @var bool|null $chatFollowupOptOut The chatFollowupOptOut property
    */
    private ?bool $chatFollowupOptOut = null;
    
    /**
     * @var string|null $companyName The companyName property
    */
    private ?string $companyName = null;
    
    /**
     * @var string|null $createdAt The createdAt property
    */
    private ?string $createdAt = null;
    
    /**
     * @var string|null $createdBy The createdBy property
    */
    private ?string $createdBy = null;
    
    /**
     * @var string|null $displayName The displayName property
    */
    private ?string $displayName = null;
    
    /**
     * @var string|null $externalId The externalId property
    */
    private ?string $externalId = null;
    
    /**
     * @var string|null $faxPhoneE164 Fax number (E.164)
    */
    private ?string $faxPhoneE164 = null;
    
    /**
     * @var string|null $firstName The firstName property
    */
    private ?string $firstName = null;
    
    /**
     * @var DateTime|null $firstSeenAt The firstSeenAt property
    */
    private ?DateTime $firstSeenAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $lastContactedAt Last inbound or outbound interaction (ADR 0693)
    */
    private ?DateTime $lastContactedAt = null;
    
    /**
     * @var DateTime|null $lastInboundAt Last interaction the contact started (ADR 0693)
    */
    private ?DateTime $lastInboundAt = null;
    
    /**
     * @var string|null $lastName The lastName property
    */
    private ?string $lastName = null;
    
    /**
     * @var DateTime|null $lastSeenAt The lastSeenAt property
    */
    private ?DateTime $lastSeenAt = null;
    
    /**
     * @var ContactLinksResponse|null $links The links property
    */
    private ?ContactLinksResponse $links = null;
    
    /**
     * @var string|null $mergedIntoId The mergedIntoId property
    */
    private ?string $mergedIntoId = null;
    
    /**
     * @var string|null $middleName The middleName property
    */
    private ?string $middleName = null;
    
    /**
     * @var string|null $organizationId The organizationId property
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $ownerUserId Owner (ADR 0694 decision 1); absent when the contact has no owner or its owner is no longer a member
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
     * @var ContactScore|null $score How likely the person is to buy, from 0 to 100, with the reasons (ADR 0736). Absent while a new contact is being scored and for a blocked one. It says who to contact first; it is never an input to a price, a quote or eligibility.
    */
    private ?ContactScore $score = null;
    
    /**
     * @var DateTime|null $scoringStoppedAt When the person was taken off scoring and follow-ups because they asked; absent for everyone else
    */
    private ?DateTime $scoringStoppedAt = null;
    
    /**
     * @var array<ContactTagResponse>|null $tags The contact tags, sorted by name; set on the list only
    */
    private ?array $tags = null;
    
    /**
     * @var string|null $updatedAt The updatedAt property
    */
    private ?string $updatedAt = null;
    
    /**
     * Instantiates a new ContactResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactResponse {
        return new ContactResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the address property value. The address property
     * @return PostalAddress|null
    */
    public function getAddress(): ?PostalAddress {
        return $this->address;
    }

    /**
     * Gets the avatarFileId property value. The avatarFileId property
     * @return string|null
    */
    public function getAvatarFileId(): ?string {
        return $this->avatarFileId;
    }

    /**
     * Gets the avatarUrl property value. Stable API path for the contact's avatar image. Absent when the contact has no avatar. Fetch it as an image; the endpoint redirects to short-lived storage. Do not treat it as a direct storage URL.
     * @return string|null
    */
    public function getAvatarUrl(): ?string {
        return $this->avatarUrl;
    }

    /**
     * Gets the blocked property value. True when a firewall rule names this contact.
     * @return bool|null
    */
    public function getBlocked(): ?bool {
        return $this->blocked;
    }

    /**
     * Gets the chatFollowupOptOut property value. The chatFollowupOptOut property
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
     * Gets the createdAt property value. The createdAt property
     * @return string|null
    */
    public function getCreatedAt(): ?string {
        return $this->createdAt;
    }

    /**
     * Gets the createdBy property value. The createdBy property
     * @return string|null
    */
    public function getCreatedBy(): ?string {
        return $this->createdBy;
    }

    /**
     * Gets the displayName property value. The displayName property
     * @return string|null
    */
    public function getDisplayName(): ?string {
        return $this->displayName;
    }

    /**
     * Gets the externalId property value. The externalId property
     * @return string|null
    */
    public function getExternalId(): ?string {
        return $this->externalId;
    }

    /**
     * Gets the faxPhoneE164 property value. Fax number (E.164)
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
            'address' => fn(ParseNode $n) => $o->setAddress($n->getObjectValue([PostalAddress::class, 'createFromDiscriminatorValue'])),
            'avatarFileId' => fn(ParseNode $n) => $o->setAvatarFileId($n->getStringValue()),
            'avatarUrl' => fn(ParseNode $n) => $o->setAvatarUrl($n->getStringValue()),
            'blocked' => fn(ParseNode $n) => $o->setBlocked($n->getBooleanValue()),
            'chatFollowupOptOut' => fn(ParseNode $n) => $o->setChatFollowupOptOut($n->getBooleanValue()),
            'companyName' => fn(ParseNode $n) => $o->setCompanyName($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getStringValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'displayName' => fn(ParseNode $n) => $o->setDisplayName($n->getStringValue()),
            'externalId' => fn(ParseNode $n) => $o->setExternalId($n->getStringValue()),
            'faxPhoneE164' => fn(ParseNode $n) => $o->setFaxPhoneE164($n->getStringValue()),
            'firstName' => fn(ParseNode $n) => $o->setFirstName($n->getStringValue()),
            'firstSeenAt' => fn(ParseNode $n) => $o->setFirstSeenAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastContactedAt' => fn(ParseNode $n) => $o->setLastContactedAt($n->getDateTimeValue()),
            'lastInboundAt' => fn(ParseNode $n) => $o->setLastInboundAt($n->getDateTimeValue()),
            'lastName' => fn(ParseNode $n) => $o->setLastName($n->getStringValue()),
            'lastSeenAt' => fn(ParseNode $n) => $o->setLastSeenAt($n->getDateTimeValue()),
            'links' => fn(ParseNode $n) => $o->setLinks($n->getObjectValue([ContactLinksResponse::class, 'createFromDiscriminatorValue'])),
            'mergedIntoId' => fn(ParseNode $n) => $o->setMergedIntoId($n->getStringValue()),
            'middleName' => fn(ParseNode $n) => $o->setMiddleName($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'ownerUserId' => fn(ParseNode $n) => $o->setOwnerUserId($n->getStringValue()),
            'primaryEmail' => fn(ParseNode $n) => $o->setPrimaryEmail($n->getStringValue()),
            'primaryPhoneE164' => fn(ParseNode $n) => $o->setPrimaryPhoneE164($n->getStringValue()),
            'score' => fn(ParseNode $n) => $o->setScore($n->getObjectValue([ContactScore::class, 'createFromDiscriminatorValue'])),
            'scoringStoppedAt' => fn(ParseNode $n) => $o->setScoringStoppedAt($n->getDateTimeValue()),
            'tags' => fn(ParseNode $n) => $o->setTags($n->getCollectionOfObjectValues([ContactTagResponse::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getStringValue()),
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
     * Gets the firstSeenAt property value. The firstSeenAt property
     * @return DateTime|null
    */
    public function getFirstSeenAt(): ?DateTime {
        return $this->firstSeenAt;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastContactedAt property value. Last inbound or outbound interaction (ADR 0693)
     * @return DateTime|null
    */
    public function getLastContactedAt(): ?DateTime {
        return $this->lastContactedAt;
    }

    /**
     * Gets the lastInboundAt property value. Last interaction the contact started (ADR 0693)
     * @return DateTime|null
    */
    public function getLastInboundAt(): ?DateTime {
        return $this->lastInboundAt;
    }

    /**
     * Gets the lastName property value. The lastName property
     * @return string|null
    */
    public function getLastName(): ?string {
        return $this->lastName;
    }

    /**
     * Gets the lastSeenAt property value. The lastSeenAt property
     * @return DateTime|null
    */
    public function getLastSeenAt(): ?DateTime {
        return $this->lastSeenAt;
    }

    /**
     * Gets the links property value. The links property
     * @return ContactLinksResponse|null
    */
    public function getLinks(): ?ContactLinksResponse {
        return $this->links;
    }

    /**
     * Gets the mergedIntoId property value. The mergedIntoId property
     * @return string|null
    */
    public function getMergedIntoId(): ?string {
        return $this->mergedIntoId;
    }

    /**
     * Gets the middleName property value. The middleName property
     * @return string|null
    */
    public function getMiddleName(): ?string {
        return $this->middleName;
    }

    /**
     * Gets the organizationId property value. The organizationId property
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the ownerUserId property value. Owner (ADR 0694 decision 1); absent when the contact has no owner or its owner is no longer a member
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
     * Gets the score property value. How likely the person is to buy, from 0 to 100, with the reasons (ADR 0736). Absent while a new contact is being scored and for a blocked one. It says who to contact first; it is never an input to a price, a quote or eligibility.
     * @return ContactScore|null
    */
    public function getScore(): ?ContactScore {
        return $this->score;
    }

    /**
     * Gets the scoringStoppedAt property value. When the person was taken off scoring and follow-ups because they asked; absent for everyone else
     * @return DateTime|null
    */
    public function getScoringStoppedAt(): ?DateTime {
        return $this->scoringStoppedAt;
    }

    /**
     * Gets the tags property value. The contact tags, sorted by name; set on the list only
     * @return array<ContactTagResponse>|null
    */
    public function getTags(): ?array {
        return $this->tags;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return string|null
    */
    public function getUpdatedAt(): ?string {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('address', $this->getAddress());
        $writer->writeStringValue('avatarFileId', $this->getAvatarFileId());
        $writer->writeStringValue('avatarUrl', $this->getAvatarUrl());
        $writer->writeBooleanValue('blocked', $this->getBlocked());
        $writer->writeBooleanValue('chatFollowupOptOut', $this->getChatFollowupOptOut());
        $writer->writeStringValue('companyName', $this->getCompanyName());
        $writer->writeStringValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('displayName', $this->getDisplayName());
        $writer->writeStringValue('externalId', $this->getExternalId());
        $writer->writeStringValue('faxPhoneE164', $this->getFaxPhoneE164());
        $writer->writeStringValue('firstName', $this->getFirstName());
        $writer->writeDateTimeValue('firstSeenAt', $this->getFirstSeenAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('lastContactedAt', $this->getLastContactedAt());
        $writer->writeDateTimeValue('lastInboundAt', $this->getLastInboundAt());
        $writer->writeStringValue('lastName', $this->getLastName());
        $writer->writeDateTimeValue('lastSeenAt', $this->getLastSeenAt());
        $writer->writeObjectValue('links', $this->getLinks());
        $writer->writeStringValue('mergedIntoId', $this->getMergedIntoId());
        $writer->writeStringValue('middleName', $this->getMiddleName());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('ownerUserId', $this->getOwnerUserId());
        $writer->writeStringValue('primaryEmail', $this->getPrimaryEmail());
        $writer->writeStringValue('primaryPhoneE164', $this->getPrimaryPhoneE164());
        $writer->writeObjectValue('score', $this->getScore());
        $writer->writeDateTimeValue('scoringStoppedAt', $this->getScoringStoppedAt());
        $writer->writeCollectionOfObjectValues('tags', $this->getTags());
        $writer->writeStringValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the address property value. The address property
     * @param PostalAddress|null $value Value to set for the address property.
    */
    public function setAddress(?PostalAddress $value): void {
        $this->address = $value;
    }

    /**
     * Sets the avatarFileId property value. The avatarFileId property
     * @param string|null $value Value to set for the avatarFileId property.
    */
    public function setAvatarFileId(?string $value): void {
        $this->avatarFileId = $value;
    }

    /**
     * Sets the avatarUrl property value. Stable API path for the contact's avatar image. Absent when the contact has no avatar. Fetch it as an image; the endpoint redirects to short-lived storage. Do not treat it as a direct storage URL.
     * @param string|null $value Value to set for the avatarUrl property.
    */
    public function setAvatarUrl(?string $value): void {
        $this->avatarUrl = $value;
    }

    /**
     * Sets the blocked property value. True when a firewall rule names this contact.
     * @param bool|null $value Value to set for the blocked property.
    */
    public function setBlocked(?bool $value): void {
        $this->blocked = $value;
    }

    /**
     * Sets the chatFollowupOptOut property value. The chatFollowupOptOut property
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
     * Sets the createdAt property value. The createdAt property
     * @param string|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?string $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdBy property value. The createdBy property
     * @param string|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?string $value): void {
        $this->createdBy = $value;
    }

    /**
     * Sets the displayName property value. The displayName property
     * @param string|null $value Value to set for the displayName property.
    */
    public function setDisplayName(?string $value): void {
        $this->displayName = $value;
    }

    /**
     * Sets the externalId property value. The externalId property
     * @param string|null $value Value to set for the externalId property.
    */
    public function setExternalId(?string $value): void {
        $this->externalId = $value;
    }

    /**
     * Sets the faxPhoneE164 property value. Fax number (E.164)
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
     * Sets the firstSeenAt property value. The firstSeenAt property
     * @param DateTime|null $value Value to set for the firstSeenAt property.
    */
    public function setFirstSeenAt(?DateTime $value): void {
        $this->firstSeenAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastContactedAt property value. Last inbound or outbound interaction (ADR 0693)
     * @param DateTime|null $value Value to set for the lastContactedAt property.
    */
    public function setLastContactedAt(?DateTime $value): void {
        $this->lastContactedAt = $value;
    }

    /**
     * Sets the lastInboundAt property value. Last interaction the contact started (ADR 0693)
     * @param DateTime|null $value Value to set for the lastInboundAt property.
    */
    public function setLastInboundAt(?DateTime $value): void {
        $this->lastInboundAt = $value;
    }

    /**
     * Sets the lastName property value. The lastName property
     * @param string|null $value Value to set for the lastName property.
    */
    public function setLastName(?string $value): void {
        $this->lastName = $value;
    }

    /**
     * Sets the lastSeenAt property value. The lastSeenAt property
     * @param DateTime|null $value Value to set for the lastSeenAt property.
    */
    public function setLastSeenAt(?DateTime $value): void {
        $this->lastSeenAt = $value;
    }

    /**
     * Sets the links property value. The links property
     * @param ContactLinksResponse|null $value Value to set for the links property.
    */
    public function setLinks(?ContactLinksResponse $value): void {
        $this->links = $value;
    }

    /**
     * Sets the mergedIntoId property value. The mergedIntoId property
     * @param string|null $value Value to set for the mergedIntoId property.
    */
    public function setMergedIntoId(?string $value): void {
        $this->mergedIntoId = $value;
    }

    /**
     * Sets the middleName property value. The middleName property
     * @param string|null $value Value to set for the middleName property.
    */
    public function setMiddleName(?string $value): void {
        $this->middleName = $value;
    }

    /**
     * Sets the organizationId property value. The organizationId property
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the ownerUserId property value. Owner (ADR 0694 decision 1); absent when the contact has no owner or its owner is no longer a member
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

    /**
     * Sets the score property value. How likely the person is to buy, from 0 to 100, with the reasons (ADR 0736). Absent while a new contact is being scored and for a blocked one. It says who to contact first; it is never an input to a price, a quote or eligibility.
     * @param ContactScore|null $value Value to set for the score property.
    */
    public function setScore(?ContactScore $value): void {
        $this->score = $value;
    }

    /**
     * Sets the scoringStoppedAt property value. When the person was taken off scoring and follow-ups because they asked; absent for everyone else
     * @param DateTime|null $value Value to set for the scoringStoppedAt property.
    */
    public function setScoringStoppedAt(?DateTime $value): void {
        $this->scoringStoppedAt = $value;
    }

    /**
     * Sets the tags property value. The contact tags, sorted by name; set on the list only
     * @param array<ContactTagResponse>|null $value Value to set for the tags property.
    */
    public function setTags(?array $value): void {
        $this->tags = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param string|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?string $value): void {
        $this->updatedAt = $value;
    }

}
