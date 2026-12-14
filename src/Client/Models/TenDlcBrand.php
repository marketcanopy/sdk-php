<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TenDlcBrand implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $adminMessage The adminMessage property
    */
    private ?string $adminMessage = null;
    
    /**
     * @var string|null $city The city property
    */
    private ?string $city = null;
    
    /**
     * @var string|null $createdAt The createdAt property
    */
    private ?string $createdAt = null;
    
    /**
     * @var string|null $createdByEmail The createdByEmail property
    */
    private ?string $createdByEmail = null;
    
    /**
     * @var string|null $createdByName The createdByName property
    */
    private ?string $createdByName = null;
    
    /**
     * @var string|null $createdByUserId The user who created the brand (its contact)
    */
    private ?string $createdByUserId = null;
    
    /**
     * @var string|null $displayName The displayName property
    */
    private ?string $displayName = null;
    
    /**
     * @var string|null $ein The ein property
    */
    private ?string $ein = null;
    
    /**
     * @var TenDlcBrand_flags|null $flags Field key -> reviewer reason. A key present here is unlocked for the customer while the status is `changes`.
    */
    private ?TenDlcBrand_flags $flags = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var TenDlcBrand_identityStatus|null $identityStatus The identityStatus property
    */
    private ?TenDlcBrand_identityStatus $identityStatus = null;
    
    /**
     * @var TenDlcBrand_legalForm|null $legalForm The legalForm property
    */
    private ?TenDlcBrand_legalForm $legalForm = null;
    
    /**
     * @var string|null $legalName The legalName property
    */
    private ?string $legalName = null;
    
    /**
     * @var bool|null $mock Mock brands skip the fee and cannot send live traffic
    */
    private ?bool $mock = null;
    
    /**
     * @var string|null $organizationId The organizationId property
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $organizationName The organizationName property
    */
    private ?string $organizationName = null;
    
    /**
     * @var TenDlcBrand_payment|null $payment The payment property
    */
    private ?TenDlcBrand_payment $payment = null;
    
    /**
     * @var string|null $phone The phone property
    */
    private ?string $phone = null;
    
    /**
     * @var TenDlcBrand_registration|null $registration Where the record stands with the messaging provider (ADR 0695). Reviewers only: absent for customers.
    */
    private ?TenDlcBrand_registration $registration = null;
    
    /**
     * @var TenDlcBrand_rejection|null $rejection The rejection property
    */
    private ?TenDlcBrand_rejection $rejection = null;
    
    /**
     * @var string|null $state The state property
    */
    private ?string $state = null;
    
    /**
     * @var TenDlcBrand_status|null $status The status property
    */
    private ?TenDlcBrand_status $status = null;
    
    /**
     * @var string|null $stockExchange The stockExchange property
    */
    private ?string $stockExchange = null;
    
    /**
     * @var string|null $stockSymbol The stockSymbol property
    */
    private ?string $stockSymbol = null;
    
    /**
     * @var string|null $street The street property
    */
    private ?string $street = null;
    
    /**
     * @var string|null $submittedAt The submittedAt property
    */
    private ?string $submittedAt = null;
    
    /**
     * @var string|null $updatedAt The updatedAt property
    */
    private ?string $updatedAt = null;
    
    /**
     * @var string|null $vertical The vertical property
    */
    private ?string $vertical = null;
    
    /**
     * @var TenDlcBrand_vettingStatus|null $vettingStatus The vettingStatus property
    */
    private ?TenDlcBrand_vettingStatus $vettingStatus = null;
    
    /**
     * @var TenDlcBrand_vettingTier|null $vettingTier The vettingTier property
    */
    private ?TenDlcBrand_vettingTier $vettingTier = null;
    
    /**
     * @var string|null $website The website property
    */
    private ?string $website = null;
    
    /**
     * @var string|null $zip The zip property
    */
    private ?string $zip = null;
    
    /**
     * Instantiates a new TenDlcBrand and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TenDlcBrand
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TenDlcBrand {
        return new TenDlcBrand();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the adminMessage property value. The adminMessage property
     * @return string|null
    */
    public function getAdminMessage(): ?string {
        return $this->adminMessage;
    }

    /**
     * Gets the city property value. The city property
     * @return string|null
    */
    public function getCity(): ?string {
        return $this->city;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return string|null
    */
    public function getCreatedAt(): ?string {
        return $this->createdAt;
    }

    /**
     * Gets the createdByEmail property value. The createdByEmail property
     * @return string|null
    */
    public function getCreatedByEmail(): ?string {
        return $this->createdByEmail;
    }

    /**
     * Gets the createdByName property value. The createdByName property
     * @return string|null
    */
    public function getCreatedByName(): ?string {
        return $this->createdByName;
    }

    /**
     * Gets the createdByUserId property value. The user who created the brand (its contact)
     * @return string|null
    */
    public function getCreatedByUserId(): ?string {
        return $this->createdByUserId;
    }

    /**
     * Gets the displayName property value. The displayName property
     * @return string|null
    */
    public function getDisplayName(): ?string {
        return $this->displayName;
    }

    /**
     * Gets the ein property value. The ein property
     * @return string|null
    */
    public function getEin(): ?string {
        return $this->ein;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'adminMessage' => fn(ParseNode $n) => $o->setAdminMessage($n->getStringValue()),
            'city' => fn(ParseNode $n) => $o->setCity($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getStringValue()),
            'createdByEmail' => fn(ParseNode $n) => $o->setCreatedByEmail($n->getStringValue()),
            'createdByName' => fn(ParseNode $n) => $o->setCreatedByName($n->getStringValue()),
            'createdByUserId' => fn(ParseNode $n) => $o->setCreatedByUserId($n->getStringValue()),
            'displayName' => fn(ParseNode $n) => $o->setDisplayName($n->getStringValue()),
            'ein' => fn(ParseNode $n) => $o->setEin($n->getStringValue()),
            'flags' => fn(ParseNode $n) => $o->setFlags($n->getObjectValue([TenDlcBrand_flags::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'identityStatus' => fn(ParseNode $n) => $o->setIdentityStatus($n->getEnumValue(TenDlcBrand_identityStatus::class)),
            'legalForm' => fn(ParseNode $n) => $o->setLegalForm($n->getEnumValue(TenDlcBrand_legalForm::class)),
            'legalName' => fn(ParseNode $n) => $o->setLegalName($n->getStringValue()),
            'mock' => fn(ParseNode $n) => $o->setMock($n->getBooleanValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'organizationName' => fn(ParseNode $n) => $o->setOrganizationName($n->getStringValue()),
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([TenDlcBrand_payment::class, 'createFromDiscriminatorValue'])),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getStringValue()),
            'registration' => fn(ParseNode $n) => $o->setRegistration($n->getObjectValue([TenDlcBrand_registration::class, 'createFromDiscriminatorValue'])),
            'rejection' => fn(ParseNode $n) => $o->setRejection($n->getObjectValue([TenDlcBrand_rejection::class, 'createFromDiscriminatorValue'])),
            'state' => fn(ParseNode $n) => $o->setState($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(TenDlcBrand_status::class)),
            'stockExchange' => fn(ParseNode $n) => $o->setStockExchange($n->getStringValue()),
            'stockSymbol' => fn(ParseNode $n) => $o->setStockSymbol($n->getStringValue()),
            'street' => fn(ParseNode $n) => $o->setStreet($n->getStringValue()),
            'submittedAt' => fn(ParseNode $n) => $o->setSubmittedAt($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getStringValue()),
            'vertical' => fn(ParseNode $n) => $o->setVertical($n->getStringValue()),
            'vettingStatus' => fn(ParseNode $n) => $o->setVettingStatus($n->getEnumValue(TenDlcBrand_vettingStatus::class)),
            'vettingTier' => fn(ParseNode $n) => $o->setVettingTier($n->getEnumValue(TenDlcBrand_vettingTier::class)),
            'website' => fn(ParseNode $n) => $o->setWebsite($n->getStringValue()),
            'zip' => fn(ParseNode $n) => $o->setZip($n->getStringValue()),
        ];
    }

    /**
     * Gets the flags property value. Field key -> reviewer reason. A key present here is unlocked for the customer while the status is `changes`.
     * @return TenDlcBrand_flags|null
    */
    public function getFlags(): ?TenDlcBrand_flags {
        return $this->flags;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the identityStatus property value. The identityStatus property
     * @return TenDlcBrand_identityStatus|null
    */
    public function getIdentityStatus(): ?TenDlcBrand_identityStatus {
        return $this->identityStatus;
    }

    /**
     * Gets the legalForm property value. The legalForm property
     * @return TenDlcBrand_legalForm|null
    */
    public function getLegalForm(): ?TenDlcBrand_legalForm {
        return $this->legalForm;
    }

    /**
     * Gets the legalName property value. The legalName property
     * @return string|null
    */
    public function getLegalName(): ?string {
        return $this->legalName;
    }

    /**
     * Gets the mock property value. Mock brands skip the fee and cannot send live traffic
     * @return bool|null
    */
    public function getMock(): ?bool {
        return $this->mock;
    }

    /**
     * Gets the organizationId property value. The organizationId property
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the organizationName property value. The organizationName property
     * @return string|null
    */
    public function getOrganizationName(): ?string {
        return $this->organizationName;
    }

    /**
     * Gets the payment property value. The payment property
     * @return TenDlcBrand_payment|null
    */
    public function getPayment(): ?TenDlcBrand_payment {
        return $this->payment;
    }

    /**
     * Gets the phone property value. The phone property
     * @return string|null
    */
    public function getPhone(): ?string {
        return $this->phone;
    }

    /**
     * Gets the registration property value. Where the record stands with the messaging provider (ADR 0695). Reviewers only: absent for customers.
     * @return TenDlcBrand_registration|null
    */
    public function getRegistration(): ?TenDlcBrand_registration {
        return $this->registration;
    }

    /**
     * Gets the rejection property value. The rejection property
     * @return TenDlcBrand_rejection|null
    */
    public function getRejection(): ?TenDlcBrand_rejection {
        return $this->rejection;
    }

    /**
     * Gets the state property value. The state property
     * @return string|null
    */
    public function getState(): ?string {
        return $this->state;
    }

    /**
     * Gets the status property value. The status property
     * @return TenDlcBrand_status|null
    */
    public function getStatus(): ?TenDlcBrand_status {
        return $this->status;
    }

    /**
     * Gets the stockExchange property value. The stockExchange property
     * @return string|null
    */
    public function getStockExchange(): ?string {
        return $this->stockExchange;
    }

    /**
     * Gets the stockSymbol property value. The stockSymbol property
     * @return string|null
    */
    public function getStockSymbol(): ?string {
        return $this->stockSymbol;
    }

    /**
     * Gets the street property value. The street property
     * @return string|null
    */
    public function getStreet(): ?string {
        return $this->street;
    }

    /**
     * Gets the submittedAt property value. The submittedAt property
     * @return string|null
    */
    public function getSubmittedAt(): ?string {
        return $this->submittedAt;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return string|null
    */
    public function getUpdatedAt(): ?string {
        return $this->updatedAt;
    }

    /**
     * Gets the vertical property value. The vertical property
     * @return string|null
    */
    public function getVertical(): ?string {
        return $this->vertical;
    }

    /**
     * Gets the vettingStatus property value. The vettingStatus property
     * @return TenDlcBrand_vettingStatus|null
    */
    public function getVettingStatus(): ?TenDlcBrand_vettingStatus {
        return $this->vettingStatus;
    }

    /**
     * Gets the vettingTier property value. The vettingTier property
     * @return TenDlcBrand_vettingTier|null
    */
    public function getVettingTier(): ?TenDlcBrand_vettingTier {
        return $this->vettingTier;
    }

    /**
     * Gets the website property value. The website property
     * @return string|null
    */
    public function getWebsite(): ?string {
        return $this->website;
    }

    /**
     * Gets the zip property value. The zip property
     * @return string|null
    */
    public function getZip(): ?string {
        return $this->zip;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('adminMessage', $this->getAdminMessage());
        $writer->writeStringValue('city', $this->getCity());
        $writer->writeStringValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdByEmail', $this->getCreatedByEmail());
        $writer->writeStringValue('createdByName', $this->getCreatedByName());
        $writer->writeStringValue('createdByUserId', $this->getCreatedByUserId());
        $writer->writeStringValue('displayName', $this->getDisplayName());
        $writer->writeStringValue('ein', $this->getEin());
        $writer->writeObjectValue('flags', $this->getFlags());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('identityStatus', $this->getIdentityStatus());
        $writer->writeEnumValue('legalForm', $this->getLegalForm());
        $writer->writeStringValue('legalName', $this->getLegalName());
        $writer->writeBooleanValue('mock', $this->getMock());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('organizationName', $this->getOrganizationName());
        $writer->writeObjectValue('payment', $this->getPayment());
        $writer->writeStringValue('phone', $this->getPhone());
        $writer->writeObjectValue('registration', $this->getRegistration());
        $writer->writeObjectValue('rejection', $this->getRejection());
        $writer->writeStringValue('state', $this->getState());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('stockExchange', $this->getStockExchange());
        $writer->writeStringValue('stockSymbol', $this->getStockSymbol());
        $writer->writeStringValue('street', $this->getStreet());
        $writer->writeStringValue('submittedAt', $this->getSubmittedAt());
        $writer->writeStringValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('vertical', $this->getVertical());
        $writer->writeEnumValue('vettingStatus', $this->getVettingStatus());
        $writer->writeEnumValue('vettingTier', $this->getVettingTier());
        $writer->writeStringValue('website', $this->getWebsite());
        $writer->writeStringValue('zip', $this->getZip());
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
     * Sets the adminMessage property value. The adminMessage property
     * @param string|null $value Value to set for the adminMessage property.
    */
    public function setAdminMessage(?string $value): void {
        $this->adminMessage = $value;
    }

    /**
     * Sets the city property value. The city property
     * @param string|null $value Value to set for the city property.
    */
    public function setCity(?string $value): void {
        $this->city = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param string|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?string $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdByEmail property value. The createdByEmail property
     * @param string|null $value Value to set for the createdByEmail property.
    */
    public function setCreatedByEmail(?string $value): void {
        $this->createdByEmail = $value;
    }

    /**
     * Sets the createdByName property value. The createdByName property
     * @param string|null $value Value to set for the createdByName property.
    */
    public function setCreatedByName(?string $value): void {
        $this->createdByName = $value;
    }

    /**
     * Sets the createdByUserId property value. The user who created the brand (its contact)
     * @param string|null $value Value to set for the createdByUserId property.
    */
    public function setCreatedByUserId(?string $value): void {
        $this->createdByUserId = $value;
    }

    /**
     * Sets the displayName property value. The displayName property
     * @param string|null $value Value to set for the displayName property.
    */
    public function setDisplayName(?string $value): void {
        $this->displayName = $value;
    }

    /**
     * Sets the ein property value. The ein property
     * @param string|null $value Value to set for the ein property.
    */
    public function setEin(?string $value): void {
        $this->ein = $value;
    }

    /**
     * Sets the flags property value. Field key -> reviewer reason. A key present here is unlocked for the customer while the status is `changes`.
     * @param TenDlcBrand_flags|null $value Value to set for the flags property.
    */
    public function setFlags(?TenDlcBrand_flags $value): void {
        $this->flags = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the identityStatus property value. The identityStatus property
     * @param TenDlcBrand_identityStatus|null $value Value to set for the identityStatus property.
    */
    public function setIdentityStatus(?TenDlcBrand_identityStatus $value): void {
        $this->identityStatus = $value;
    }

    /**
     * Sets the legalForm property value. The legalForm property
     * @param TenDlcBrand_legalForm|null $value Value to set for the legalForm property.
    */
    public function setLegalForm(?TenDlcBrand_legalForm $value): void {
        $this->legalForm = $value;
    }

    /**
     * Sets the legalName property value. The legalName property
     * @param string|null $value Value to set for the legalName property.
    */
    public function setLegalName(?string $value): void {
        $this->legalName = $value;
    }

    /**
     * Sets the mock property value. Mock brands skip the fee and cannot send live traffic
     * @param bool|null $value Value to set for the mock property.
    */
    public function setMock(?bool $value): void {
        $this->mock = $value;
    }

    /**
     * Sets the organizationId property value. The organizationId property
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the organizationName property value. The organizationName property
     * @param string|null $value Value to set for the organizationName property.
    */
    public function setOrganizationName(?string $value): void {
        $this->organizationName = $value;
    }

    /**
     * Sets the payment property value. The payment property
     * @param TenDlcBrand_payment|null $value Value to set for the payment property.
    */
    public function setPayment(?TenDlcBrand_payment $value): void {
        $this->payment = $value;
    }

    /**
     * Sets the phone property value. The phone property
     * @param string|null $value Value to set for the phone property.
    */
    public function setPhone(?string $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the registration property value. Where the record stands with the messaging provider (ADR 0695). Reviewers only: absent for customers.
     * @param TenDlcBrand_registration|null $value Value to set for the registration property.
    */
    public function setRegistration(?TenDlcBrand_registration $value): void {
        $this->registration = $value;
    }

    /**
     * Sets the rejection property value. The rejection property
     * @param TenDlcBrand_rejection|null $value Value to set for the rejection property.
    */
    public function setRejection(?TenDlcBrand_rejection $value): void {
        $this->rejection = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param string|null $value Value to set for the state property.
    */
    public function setState(?string $value): void {
        $this->state = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param TenDlcBrand_status|null $value Value to set for the status property.
    */
    public function setStatus(?TenDlcBrand_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the stockExchange property value. The stockExchange property
     * @param string|null $value Value to set for the stockExchange property.
    */
    public function setStockExchange(?string $value): void {
        $this->stockExchange = $value;
    }

    /**
     * Sets the stockSymbol property value. The stockSymbol property
     * @param string|null $value Value to set for the stockSymbol property.
    */
    public function setStockSymbol(?string $value): void {
        $this->stockSymbol = $value;
    }

    /**
     * Sets the street property value. The street property
     * @param string|null $value Value to set for the street property.
    */
    public function setStreet(?string $value): void {
        $this->street = $value;
    }

    /**
     * Sets the submittedAt property value. The submittedAt property
     * @param string|null $value Value to set for the submittedAt property.
    */
    public function setSubmittedAt(?string $value): void {
        $this->submittedAt = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param string|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?string $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the vertical property value. The vertical property
     * @param string|null $value Value to set for the vertical property.
    */
    public function setVertical(?string $value): void {
        $this->vertical = $value;
    }

    /**
     * Sets the vettingStatus property value. The vettingStatus property
     * @param TenDlcBrand_vettingStatus|null $value Value to set for the vettingStatus property.
    */
    public function setVettingStatus(?TenDlcBrand_vettingStatus $value): void {
        $this->vettingStatus = $value;
    }

    /**
     * Sets the vettingTier property value. The vettingTier property
     * @param TenDlcBrand_vettingTier|null $value Value to set for the vettingTier property.
    */
    public function setVettingTier(?TenDlcBrand_vettingTier $value): void {
        $this->vettingTier = $value;
    }

    /**
     * Sets the website property value. The website property
     * @param string|null $value Value to set for the website property.
    */
    public function setWebsite(?string $value): void {
        $this->website = $value;
    }

    /**
     * Sets the zip property value. The zip property
     * @param string|null $value Value to set for the zip property.
    */
    public function setZip(?string $value): void {
        $this->zip = $value;
    }

}
