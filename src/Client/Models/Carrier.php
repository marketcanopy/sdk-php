<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Carrier implements AdditionalDataHolder, Parsable 
{
    /**
     * @var bool|null $active Whether carrier is available for use
    */
    private ?bool $active = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $agentPortalUrl URL to carrier's agent portal
    */
    private ?string $agentPortalUrl = null;
    
    /**
     * @var string|null $amBestFinancialSize A.M. Best financial size category
    */
    private ?string $amBestFinancialSize = null;
    
    /**
     * @var string|null $amBestRating A.M. Best rating
    */
    private ?string $amBestRating = null;
    
    /**
     * @var array<CarrierSpecialty>|null $carrierSpecialties Lines of business the carrier writes
    */
    private ?array $carrierSpecialties = null;
    
    /**
     * @var Carrier_carrierStructure|null $carrierStructure Carrier's regulatory/legal structure
    */
    private ?Carrier_carrierStructure $carrierStructure = null;
    
    /**
     * @var DateTime|null $createdAt Creation timestamp
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdBy User who created this record
    */
    private ?string $createdBy = null;
    
    /**
     * @var bool|null $deleted Whether this record is deleted
    */
    private ?bool $deleted = null;
    
    /**
     * @var DateTime|null $deletedAt When this record was deleted
    */
    private ?DateTime $deletedAt = null;
    
    /**
     * @var string|null $deletedBy User who deleted this record
    */
    private ?string $deletedBy = null;
    
    /**
     * @var string|null $description Brief description of carrier
    */
    private ?string $description = null;
    
    /**
     * @var Carrier_entityType|null $entityType Entity type for the market participant
    */
    private ?Carrier_entityType $entityType = null;
    
    /**
     * @var string|null $fein Federal Employer Identification Number
    */
    private ?string $fein = null;
    
    /**
     * @var Carrier_headquartersState|null $headquartersState State where carrier is headquartered
    */
    private ?Carrier_headquartersState $headquartersState = null;
    
    /**
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var string|null $legalName Full legal entity name if different from name
    */
    private ?string $legalName = null;
    
    /**
     * @var string|null $logoUrl URL to carrier logo for UI display
    */
    private ?string $logoUrl = null;
    
    /**
     * @var CarrierMailingAddress|null $mailingAddress Mailing address. Required by some downstream providers (e.g. premium-finance quoting); kept optional on the carrier record so existing carriers stay valid.
    */
    private ?CarrierMailingAddress $mailingAddress = null;
    
    /**
     * @var ObjectId|null $naicCodeId NAICS code reference (global)
    */
    private ?ObjectId $naicCodeId = null;
    
    /**
     * @var string|null $name Carrier name
    */
    private ?string $name = null;
    
    /**
     * @var string|null $phone Primary contact phone number
    */
    private ?string $phone = null;
    
    /**
     * @var string|null $providerKey Provider adapter key for carrier integrations (e.g., merchants_bonding).
    */
    private ?string $providerKey = null;
    
    /**
     * @var string|null $slug URL-friendly unique identifier
    */
    private ?string $slug = null;
    
    /**
     * @var Carrier_tenantId|null $tenantId Tenant identifier. Null/undefined indicates a global canonical record.
    */
    private ?Carrier_tenantId $tenantId = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * @var string|null $website Carrier's website URL
    */
    private ?string $website = null;
    
    /**
     * Instantiates a new Carrier and sets the default values.
    */
    public function __construct() {
        $this->setActive(true);
        $this->setAdditionalData([]);
        $this->setDeleted(false);
        $this->setEntityType(new Carrier_entityType('carrier'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Carrier
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Carrier {
        return new Carrier();
    }

    /**
     * Gets the active property value. Whether carrier is available for use
     * @return bool|null
    */
    public function getActive(): ?bool {
        return $this->active;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the agentPortalUrl property value. URL to carrier's agent portal
     * @return string|null
    */
    public function getAgentPortalUrl(): ?string {
        return $this->agentPortalUrl;
    }

    /**
     * Gets the amBestFinancialSize property value. A.M. Best financial size category
     * @return string|null
    */
    public function getAmBestFinancialSize(): ?string {
        return $this->amBestFinancialSize;
    }

    /**
     * Gets the amBestRating property value. A.M. Best rating
     * @return string|null
    */
    public function getAmBestRating(): ?string {
        return $this->amBestRating;
    }

    /**
     * Gets the carrierSpecialties property value. Lines of business the carrier writes
     * @return array<CarrierSpecialty>|null
    */
    public function getCarrierSpecialties(): ?array {
        return $this->carrierSpecialties;
    }

    /**
     * Gets the carrierStructure property value. Carrier's regulatory/legal structure
     * @return Carrier_carrierStructure|null
    */
    public function getCarrierStructure(): ?Carrier_carrierStructure {
        return $this->carrierStructure;
    }

    /**
     * Gets the createdAt property value. Creation timestamp
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdBy property value. User who created this record
     * @return string|null
    */
    public function getCreatedBy(): ?string {
        return $this->createdBy;
    }

    /**
     * Gets the deleted property value. Whether this record is deleted
     * @return bool|null
    */
    public function getDeleted(): ?bool {
        return $this->deleted;
    }

    /**
     * Gets the deletedAt property value. When this record was deleted
     * @return DateTime|null
    */
    public function getDeletedAt(): ?DateTime {
        return $this->deletedAt;
    }

    /**
     * Gets the deletedBy property value. User who deleted this record
     * @return string|null
    */
    public function getDeletedBy(): ?string {
        return $this->deletedBy;
    }

    /**
     * Gets the description property value. Brief description of carrier
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the entityType property value. Entity type for the market participant
     * @return Carrier_entityType|null
    */
    public function getEntityType(): ?Carrier_entityType {
        return $this->entityType;
    }

    /**
     * Gets the fein property value. Federal Employer Identification Number
     * @return string|null
    */
    public function getFein(): ?string {
        return $this->fein;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'active' => fn(ParseNode $n) => $o->setActive($n->getBooleanValue()),
            'agentPortalUrl' => fn(ParseNode $n) => $o->setAgentPortalUrl($n->getStringValue()),
            'amBestFinancialSize' => fn(ParseNode $n) => $o->setAmBestFinancialSize($n->getStringValue()),
            'amBestRating' => fn(ParseNode $n) => $o->setAmBestRating($n->getStringValue()),
            'carrierSpecialties' => fn(ParseNode $n) => $o->setCarrierSpecialties($n->getCollectionOfEnumValues(CarrierSpecialty::class)),
            'carrierStructure' => fn(ParseNode $n) => $o->setCarrierStructure($n->getEnumValue(Carrier_carrierStructure::class)),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'deleted' => fn(ParseNode $n) => $o->setDeleted($n->getBooleanValue()),
            'deletedAt' => fn(ParseNode $n) => $o->setDeletedAt($n->getDateTimeValue()),
            'deletedBy' => fn(ParseNode $n) => $o->setDeletedBy($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'entityType' => fn(ParseNode $n) => $o->setEntityType($n->getEnumValue(Carrier_entityType::class)),
            'fein' => fn(ParseNode $n) => $o->setFein($n->getStringValue()),
            'headquartersState' => fn(ParseNode $n) => $o->setHeadquartersState($n->getEnumValue(Carrier_headquartersState::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'legalName' => fn(ParseNode $n) => $o->setLegalName($n->getStringValue()),
            'logoUrl' => fn(ParseNode $n) => $o->setLogoUrl($n->getStringValue()),
            'mailingAddress' => fn(ParseNode $n) => $o->setMailingAddress($n->getObjectValue([CarrierMailingAddress::class, 'createFromDiscriminatorValue'])),
            'naicCodeId' => fn(ParseNode $n) => $o->setNaicCodeId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getStringValue()),
            'providerKey' => fn(ParseNode $n) => $o->setProviderKey($n->getStringValue()),
            'slug' => fn(ParseNode $n) => $o->setSlug($n->getStringValue()),
            'tenantId' => fn(ParseNode $n) => $o->setTenantId($n->getObjectValue([Carrier_tenantId::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedBy' => fn(ParseNode $n) => $o->setUpdatedBy($n->getStringValue()),
            'website' => fn(ParseNode $n) => $o->setWebsite($n->getStringValue()),
        ];
    }

    /**
     * Gets the headquartersState property value. State where carrier is headquartered
     * @return Carrier_headquartersState|null
    */
    public function getHeadquartersState(): ?Carrier_headquartersState {
        return $this->headquartersState;
    }

    /**
     * Gets the id property value. Unique identifier
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the legalName property value. Full legal entity name if different from name
     * @return string|null
    */
    public function getLegalName(): ?string {
        return $this->legalName;
    }

    /**
     * Gets the logoUrl property value. URL to carrier logo for UI display
     * @return string|null
    */
    public function getLogoUrl(): ?string {
        return $this->logoUrl;
    }

    /**
     * Gets the mailingAddress property value. Mailing address. Required by some downstream providers (e.g. premium-finance quoting); kept optional on the carrier record so existing carriers stay valid.
     * @return CarrierMailingAddress|null
    */
    public function getMailingAddress(): ?CarrierMailingAddress {
        return $this->mailingAddress;
    }

    /**
     * Gets the naicCodeId property value. NAICS code reference (global)
     * @return ObjectId|null
    */
    public function getNaicCodeId(): ?ObjectId {
        return $this->naicCodeId;
    }

    /**
     * Gets the name property value. Carrier name
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the phone property value. Primary contact phone number
     * @return string|null
    */
    public function getPhone(): ?string {
        return $this->phone;
    }

    /**
     * Gets the providerKey property value. Provider adapter key for carrier integrations (e.g., merchants_bonding).
     * @return string|null
    */
    public function getProviderKey(): ?string {
        return $this->providerKey;
    }

    /**
     * Gets the slug property value. URL-friendly unique identifier
     * @return string|null
    */
    public function getSlug(): ?string {
        return $this->slug;
    }

    /**
     * Gets the tenantId property value. Tenant identifier. Null/undefined indicates a global canonical record.
     * @return Carrier_tenantId|null
    */
    public function getTenantId(): ?Carrier_tenantId {
        return $this->tenantId;
    }

    /**
     * Gets the updatedAt property value. Last update timestamp
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the updatedBy property value. User who last updated this record
     * @return string|null
    */
    public function getUpdatedBy(): ?string {
        return $this->updatedBy;
    }

    /**
     * Gets the website property value. Carrier's website URL
     * @return string|null
    */
    public function getWebsite(): ?string {
        return $this->website;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('active', $this->getActive());
        $writer->writeStringValue('agentPortalUrl', $this->getAgentPortalUrl());
        $writer->writeStringValue('amBestFinancialSize', $this->getAmBestFinancialSize());
        $writer->writeStringValue('amBestRating', $this->getAmBestRating());
        $writer->writeCollectionOfEnumValues('carrierSpecialties', $this->getCarrierSpecialties());
        $writer->writeEnumValue('carrierStructure', $this->getCarrierStructure());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeBooleanValue('deleted', $this->getDeleted());
        $writer->writeDateTimeValue('deletedAt', $this->getDeletedAt());
        $writer->writeStringValue('deletedBy', $this->getDeletedBy());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeEnumValue('entityType', $this->getEntityType());
        $writer->writeStringValue('fein', $this->getFein());
        $writer->writeEnumValue('headquartersState', $this->getHeadquartersState());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('legalName', $this->getLegalName());
        $writer->writeStringValue('logoUrl', $this->getLogoUrl());
        $writer->writeObjectValue('mailingAddress', $this->getMailingAddress());
        $writer->writeObjectValue('naicCodeId', $this->getNaicCodeId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('phone', $this->getPhone());
        $writer->writeStringValue('providerKey', $this->getProviderKey());
        $writer->writeStringValue('slug', $this->getSlug());
        $writer->writeObjectValue('tenantId', $this->getTenantId());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('updatedBy', $this->getUpdatedBy());
        $writer->writeStringValue('website', $this->getWebsite());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the active property value. Whether carrier is available for use
     * @param bool|null $value Value to set for the active property.
    */
    public function setActive(?bool $value): void {
        $this->active = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the agentPortalUrl property value. URL to carrier's agent portal
     * @param string|null $value Value to set for the agentPortalUrl property.
    */
    public function setAgentPortalUrl(?string $value): void {
        $this->agentPortalUrl = $value;
    }

    /**
     * Sets the amBestFinancialSize property value. A.M. Best financial size category
     * @param string|null $value Value to set for the amBestFinancialSize property.
    */
    public function setAmBestFinancialSize(?string $value): void {
        $this->amBestFinancialSize = $value;
    }

    /**
     * Sets the amBestRating property value. A.M. Best rating
     * @param string|null $value Value to set for the amBestRating property.
    */
    public function setAmBestRating(?string $value): void {
        $this->amBestRating = $value;
    }

    /**
     * Sets the carrierSpecialties property value. Lines of business the carrier writes
     * @param array<CarrierSpecialty>|null $value Value to set for the carrierSpecialties property.
    */
    public function setCarrierSpecialties(?array $value): void {
        $this->carrierSpecialties = $value;
    }

    /**
     * Sets the carrierStructure property value. Carrier's regulatory/legal structure
     * @param Carrier_carrierStructure|null $value Value to set for the carrierStructure property.
    */
    public function setCarrierStructure(?Carrier_carrierStructure $value): void {
        $this->carrierStructure = $value;
    }

    /**
     * Sets the createdAt property value. Creation timestamp
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdBy property value. User who created this record
     * @param string|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?string $value): void {
        $this->createdBy = $value;
    }

    /**
     * Sets the deleted property value. Whether this record is deleted
     * @param bool|null $value Value to set for the deleted property.
    */
    public function setDeleted(?bool $value): void {
        $this->deleted = $value;
    }

    /**
     * Sets the deletedAt property value. When this record was deleted
     * @param DateTime|null $value Value to set for the deletedAt property.
    */
    public function setDeletedAt(?DateTime $value): void {
        $this->deletedAt = $value;
    }

    /**
     * Sets the deletedBy property value. User who deleted this record
     * @param string|null $value Value to set for the deletedBy property.
    */
    public function setDeletedBy(?string $value): void {
        $this->deletedBy = $value;
    }

    /**
     * Sets the description property value. Brief description of carrier
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the entityType property value. Entity type for the market participant
     * @param Carrier_entityType|null $value Value to set for the entityType property.
    */
    public function setEntityType(?Carrier_entityType $value): void {
        $this->entityType = $value;
    }

    /**
     * Sets the fein property value. Federal Employer Identification Number
     * @param string|null $value Value to set for the fein property.
    */
    public function setFein(?string $value): void {
        $this->fein = $value;
    }

    /**
     * Sets the headquartersState property value. State where carrier is headquartered
     * @param Carrier_headquartersState|null $value Value to set for the headquartersState property.
    */
    public function setHeadquartersState(?Carrier_headquartersState $value): void {
        $this->headquartersState = $value;
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the legalName property value. Full legal entity name if different from name
     * @param string|null $value Value to set for the legalName property.
    */
    public function setLegalName(?string $value): void {
        $this->legalName = $value;
    }

    /**
     * Sets the logoUrl property value. URL to carrier logo for UI display
     * @param string|null $value Value to set for the logoUrl property.
    */
    public function setLogoUrl(?string $value): void {
        $this->logoUrl = $value;
    }

    /**
     * Sets the mailingAddress property value. Mailing address. Required by some downstream providers (e.g. premium-finance quoting); kept optional on the carrier record so existing carriers stay valid.
     * @param CarrierMailingAddress|null $value Value to set for the mailingAddress property.
    */
    public function setMailingAddress(?CarrierMailingAddress $value): void {
        $this->mailingAddress = $value;
    }

    /**
     * Sets the naicCodeId property value. NAICS code reference (global)
     * @param ObjectId|null $value Value to set for the naicCodeId property.
    */
    public function setNaicCodeId(?ObjectId $value): void {
        $this->naicCodeId = $value;
    }

    /**
     * Sets the name property value. Carrier name
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the phone property value. Primary contact phone number
     * @param string|null $value Value to set for the phone property.
    */
    public function setPhone(?string $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the providerKey property value. Provider adapter key for carrier integrations (e.g., merchants_bonding).
     * @param string|null $value Value to set for the providerKey property.
    */
    public function setProviderKey(?string $value): void {
        $this->providerKey = $value;
    }

    /**
     * Sets the slug property value. URL-friendly unique identifier
     * @param string|null $value Value to set for the slug property.
    */
    public function setSlug(?string $value): void {
        $this->slug = $value;
    }

    /**
     * Sets the tenantId property value. Tenant identifier. Null/undefined indicates a global canonical record.
     * @param Carrier_tenantId|null $value Value to set for the tenantId property.
    */
    public function setTenantId(?Carrier_tenantId $value): void {
        $this->tenantId = $value;
    }

    /**
     * Sets the updatedAt property value. Last update timestamp
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the updatedBy property value. User who last updated this record
     * @param string|null $value Value to set for the updatedBy property.
    */
    public function setUpdatedBy(?string $value): void {
        $this->updatedBy = $value;
    }

    /**
     * Sets the website property value. Carrier's website URL
     * @param string|null $value Value to set for the website property.
    */
    public function setWebsite(?string $value): void {
        $this->website = $value;
    }

}
