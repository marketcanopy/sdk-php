<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class Organization implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<LabeledAddress>|null $additionalAddresses The additionalAddresses property
    */
    private ?array $additionalAddresses = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $archivedAt When this organization was archived
    */
    private ?DateTime $archivedAt = null;
    
    /**
     * @var string|null $archivedBy User who archived this organization
    */
    private ?string $archivedBy = null;
    
    /**
     * @var OrganizationCompliance|null $compliance The compliance property
    */
    private ?OrganizationCompliance $compliance = null;
    
    /**
     * @var OrganizationContact|null $contact The contact property
    */
    private ?OrganizationContact $contact = null;
    
    /**
     * @var DateTime|null $createdAt Creation timestamp
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdBy User who created this record
    */
    private ?string $createdBy = null;
    
    /**
     * @var float|null $creditBalance Prepaid credit balance (currency minor units)
    */
    private ?float $creditBalance = null;
    
    /**
     * @var array<string>|null $dbas Doing Business As names
    */
    private ?array $dbas = null;
    
    /**
     * @var array<OrganizationDeclinedDefault>|null $declinedDefaults Default-installed plugins this organization removed; never reinstalled by default (ADR 0499 decision 3).
    */
    private ?array $declinedDefaults = null;
    
    /**
     * @var OrganizationDefaults|null $defaults Default IDs/settings for this organization
    */
    private ?OrganizationDefaults $defaults = null;
    
    /**
     * @var string|null $ein Federal EIN (encrypted)
    */
    private ?string $ein = null;
    
    /**
     * @var Organization_entityType|null $entityType The entityType property
    */
    private ?Organization_entityType $entityType = null;
    
    /**
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var string|null $insuranceRole Insurance domain role (e.g. mga)
    */
    private ?string $insuranceRole = null;
    
    /**
     * @var OrganizationLegal|null $legal The legal property
    */
    private ?OrganizationLegal $legal = null;
    
    /**
     * @var string|null $legalName Legal entity name
    */
    private ?string $legalName = null;
    
    /**
     * @var string|null $logo Logo file ID (ref: File)
    */
    private ?string $logo = null;
    
    /**
     * @var Address|null $mailingAddress The mailingAddress property
    */
    private ?Address $mailingAddress = null;
    
    /**
     * @var string|null $name Display name
    */
    private ?string $name = null;
    
    /**
     * @var OrganizationNotifications|null $notifications Inbox notification settings (unread digest delay and fallback recipients).
    */
    private ?OrganizationNotifications $notifications = null;
    
    /**
     * @var OrganizationOnboarding|null $onboarding The onboarding property
    */
    private ?OrganizationOnboarding $onboarding = null;
    
    /**
     * @var Organization_ownershipState|null $ownershipState The ownershipState property
    */
    private ?Organization_ownershipState $ownershipState = null;
    
    /**
     * @var string|null $parentOrganizationId Parent organization that funds this one in a one-level brand family. Billing only; it grants no access.
    */
    private ?string $parentOrganizationId = null;
    
    /**
     * @var Address|null $primaryAddress The primaryAddress property
    */
    private ?Address $primaryAddress = null;
    
    /**
     * @var string|null $primaryAdminMembershipId Designated primary administrator membership for this organization.
    */
    private ?string $primaryAdminMembershipId = null;
    
    /**
     * @var OrganizationRenewalAutomation|null $renewalAutomation Renewal engine automation toggles and lead-day windows. Defaults are safe (auto-charge/auto-cancel off, 14-day notice, 60-day billing lead).
    */
    private ?OrganizationRenewalAutomation $renewalAutomation = null;
    
    /**
     * @var OrganizationSettings|null $settings Organization preferences: locale, dialer toggles, email defaults, internal notification contacts, and caller-id override gates.
    */
    private ?OrganizationSettings $settings = null;
    
    /**
     * @var string|null $slug URL-friendly unique identifier
    */
    private ?string $slug = null;
    
    /**
     * @var Organization_stateOfFormation|null $stateOfFormation The stateOfFormation property
    */
    private ?Organization_stateOfFormation $stateOfFormation = null;
    
    /**
     * @var Organization_status|null $status The status property
    */
    private ?Organization_status $status = null;
    
    /**
     * @var Organization_stripeCustomerId|null $stripeCustomerId Stripe Customer ID for this organization (single Customer reused across subscriptions and one-time payments)
    */
    private ?Organization_stripeCustomerId $stripeCustomerId = null;
    
    /**
     * @var Map|null $stripeCustomersBySellingOrgId Stripe Customer IDs keyed by selling organization ObjectId string. Used for buyer+seller scoped Stripe Customers (each seller tenant has its own Stripe account).
    */
    private ?Map $stripeCustomersBySellingOrgId = null;
    
    /**
     * @var Organization_tier|null $tier The tier property
    */
    private ?Organization_tier $tier = null;
    
    /**
     * @var array<Organization_types>|null $types The types property
    */
    private ?array $types = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * @var OrganizationVerification|null $verification The verification property
    */
    private ?OrganizationVerification $verification = null;
    
    /**
     * Instantiates a new Organization and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setCreditBalance(0);
        $this->setOwnershipState(new Organization_ownershipState('claimed'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Organization
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Organization {
        return new Organization();
    }

    /**
     * Gets the additionalAddresses property value. The additionalAddresses property
     * @return array<LabeledAddress>|null
    */
    public function getAdditionalAddresses(): ?array {
        return $this->additionalAddresses;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the archivedAt property value. When this organization was archived
     * @return DateTime|null
    */
    public function getArchivedAt(): ?DateTime {
        return $this->archivedAt;
    }

    /**
     * Gets the archivedBy property value. User who archived this organization
     * @return string|null
    */
    public function getArchivedBy(): ?string {
        return $this->archivedBy;
    }

    /**
     * Gets the compliance property value. The compliance property
     * @return OrganizationCompliance|null
    */
    public function getCompliance(): ?OrganizationCompliance {
        return $this->compliance;
    }

    /**
     * Gets the contact property value. The contact property
     * @return OrganizationContact|null
    */
    public function getContact(): ?OrganizationContact {
        return $this->contact;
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
     * Gets the creditBalance property value. Prepaid credit balance (currency minor units)
     * @return float|null
    */
    public function getCreditBalance(): ?float {
        return $this->creditBalance;
    }

    /**
     * Gets the dbas property value. Doing Business As names
     * @return array<string>|null
    */
    public function getDbas(): ?array {
        return $this->dbas;
    }

    /**
     * Gets the declinedDefaults property value. Default-installed plugins this organization removed; never reinstalled by default (ADR 0499 decision 3).
     * @return array<OrganizationDeclinedDefault>|null
    */
    public function getDeclinedDefaults(): ?array {
        return $this->declinedDefaults;
    }

    /**
     * Gets the defaults property value. Default IDs/settings for this organization
     * @return OrganizationDefaults|null
    */
    public function getDefaults(): ?OrganizationDefaults {
        return $this->defaults;
    }

    /**
     * Gets the ein property value. Federal EIN (encrypted)
     * @return string|null
    */
    public function getEin(): ?string {
        return $this->ein;
    }

    /**
     * Gets the entityType property value. The entityType property
     * @return Organization_entityType|null
    */
    public function getEntityType(): ?Organization_entityType {
        return $this->entityType;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'additionalAddresses' => fn(ParseNode $n) => $o->setAdditionalAddresses($n->getCollectionOfObjectValues([LabeledAddress::class, 'createFromDiscriminatorValue'])),
            'archivedAt' => fn(ParseNode $n) => $o->setArchivedAt($n->getDateTimeValue()),
            'archivedBy' => fn(ParseNode $n) => $o->setArchivedBy($n->getStringValue()),
            'compliance' => fn(ParseNode $n) => $o->setCompliance($n->getObjectValue([OrganizationCompliance::class, 'createFromDiscriminatorValue'])),
            'contact' => fn(ParseNode $n) => $o->setContact($n->getObjectValue([OrganizationContact::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'creditBalance' => fn(ParseNode $n) => $o->setCreditBalance($n->getFloatValue()),
            'dbas' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setDbas($val);
            },
            'declinedDefaults' => fn(ParseNode $n) => $o->setDeclinedDefaults($n->getCollectionOfObjectValues([OrganizationDeclinedDefault::class, 'createFromDiscriminatorValue'])),
            'defaults' => fn(ParseNode $n) => $o->setDefaults($n->getObjectValue([OrganizationDefaults::class, 'createFromDiscriminatorValue'])),
            'ein' => fn(ParseNode $n) => $o->setEin($n->getStringValue()),
            'entityType' => fn(ParseNode $n) => $o->setEntityType($n->getEnumValue(Organization_entityType::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'insuranceRole' => fn(ParseNode $n) => $o->setInsuranceRole($n->getStringValue()),
            'legal' => fn(ParseNode $n) => $o->setLegal($n->getObjectValue([OrganizationLegal::class, 'createFromDiscriminatorValue'])),
            'legalName' => fn(ParseNode $n) => $o->setLegalName($n->getStringValue()),
            'logo' => fn(ParseNode $n) => $o->setLogo($n->getStringValue()),
            'mailingAddress' => fn(ParseNode $n) => $o->setMailingAddress($n->getObjectValue([Address::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'notifications' => fn(ParseNode $n) => $o->setNotifications($n->getObjectValue([OrganizationNotifications::class, 'createFromDiscriminatorValue'])),
            'onboarding' => fn(ParseNode $n) => $o->setOnboarding($n->getObjectValue([OrganizationOnboarding::class, 'createFromDiscriminatorValue'])),
            'ownershipState' => fn(ParseNode $n) => $o->setOwnershipState($n->getEnumValue(Organization_ownershipState::class)),
            'parentOrganizationId' => fn(ParseNode $n) => $o->setParentOrganizationId($n->getStringValue()),
            'primaryAddress' => fn(ParseNode $n) => $o->setPrimaryAddress($n->getObjectValue([Address::class, 'createFromDiscriminatorValue'])),
            'primaryAdminMembershipId' => fn(ParseNode $n) => $o->setPrimaryAdminMembershipId($n->getStringValue()),
            'renewalAutomation' => fn(ParseNode $n) => $o->setRenewalAutomation($n->getObjectValue([OrganizationRenewalAutomation::class, 'createFromDiscriminatorValue'])),
            'settings' => fn(ParseNode $n) => $o->setSettings($n->getObjectValue([OrganizationSettings::class, 'createFromDiscriminatorValue'])),
            'slug' => fn(ParseNode $n) => $o->setSlug($n->getStringValue()),
            'stateOfFormation' => fn(ParseNode $n) => $o->setStateOfFormation($n->getEnumValue(Organization_stateOfFormation::class)),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(Organization_status::class)),
            'stripeCustomerId' => fn(ParseNode $n) => $o->setStripeCustomerId($n->getObjectValue([Organization_stripeCustomerId::class, 'createFromDiscriminatorValue'])),
            'stripeCustomersBySellingOrgId' => fn(ParseNode $n) => $o->setStripeCustomersBySellingOrgId($n->getObjectValue([Map::class, 'createFromDiscriminatorValue'])),
            'tier' => fn(ParseNode $n) => $o->setTier($n->getEnumValue(Organization_tier::class)),
            'types' => fn(ParseNode $n) => $o->setTypes($n->getCollectionOfEnumValues(Organization_types::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedBy' => fn(ParseNode $n) => $o->setUpdatedBy($n->getStringValue()),
            'verification' => fn(ParseNode $n) => $o->setVerification($n->getObjectValue([OrganizationVerification::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the id property value. Unique identifier
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the insuranceRole property value. Insurance domain role (e.g. mga)
     * @return string|null
    */
    public function getInsuranceRole(): ?string {
        return $this->insuranceRole;
    }

    /**
     * Gets the legal property value. The legal property
     * @return OrganizationLegal|null
    */
    public function getLegal(): ?OrganizationLegal {
        return $this->legal;
    }

    /**
     * Gets the legalName property value. Legal entity name
     * @return string|null
    */
    public function getLegalName(): ?string {
        return $this->legalName;
    }

    /**
     * Gets the logo property value. Logo file ID (ref: File)
     * @return string|null
    */
    public function getLogo(): ?string {
        return $this->logo;
    }

    /**
     * Gets the mailingAddress property value. The mailingAddress property
     * @return Address|null
    */
    public function getMailingAddress(): ?Address {
        return $this->mailingAddress;
    }

    /**
     * Gets the name property value. Display name
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the notifications property value. Inbox notification settings (unread digest delay and fallback recipients).
     * @return OrganizationNotifications|null
    */
    public function getNotifications(): ?OrganizationNotifications {
        return $this->notifications;
    }

    /**
     * Gets the onboarding property value. The onboarding property
     * @return OrganizationOnboarding|null
    */
    public function getOnboarding(): ?OrganizationOnboarding {
        return $this->onboarding;
    }

    /**
     * Gets the ownershipState property value. The ownershipState property
     * @return Organization_ownershipState|null
    */
    public function getOwnershipState(): ?Organization_ownershipState {
        return $this->ownershipState;
    }

    /**
     * Gets the parentOrganizationId property value. Parent organization that funds this one in a one-level brand family. Billing only; it grants no access.
     * @return string|null
    */
    public function getParentOrganizationId(): ?string {
        return $this->parentOrganizationId;
    }

    /**
     * Gets the primaryAddress property value. The primaryAddress property
     * @return Address|null
    */
    public function getPrimaryAddress(): ?Address {
        return $this->primaryAddress;
    }

    /**
     * Gets the primaryAdminMembershipId property value. Designated primary administrator membership for this organization.
     * @return string|null
    */
    public function getPrimaryAdminMembershipId(): ?string {
        return $this->primaryAdminMembershipId;
    }

    /**
     * Gets the renewalAutomation property value. Renewal engine automation toggles and lead-day windows. Defaults are safe (auto-charge/auto-cancel off, 14-day notice, 60-day billing lead).
     * @return OrganizationRenewalAutomation|null
    */
    public function getRenewalAutomation(): ?OrganizationRenewalAutomation {
        return $this->renewalAutomation;
    }

    /**
     * Gets the settings property value. Organization preferences: locale, dialer toggles, email defaults, internal notification contacts, and caller-id override gates.
     * @return OrganizationSettings|null
    */
    public function getSettings(): ?OrganizationSettings {
        return $this->settings;
    }

    /**
     * Gets the slug property value. URL-friendly unique identifier
     * @return string|null
    */
    public function getSlug(): ?string {
        return $this->slug;
    }

    /**
     * Gets the stateOfFormation property value. The stateOfFormation property
     * @return Organization_stateOfFormation|null
    */
    public function getStateOfFormation(): ?Organization_stateOfFormation {
        return $this->stateOfFormation;
    }

    /**
     * Gets the status property value. The status property
     * @return Organization_status|null
    */
    public function getStatus(): ?Organization_status {
        return $this->status;
    }

    /**
     * Gets the stripeCustomerId property value. Stripe Customer ID for this organization (single Customer reused across subscriptions and one-time payments)
     * @return Organization_stripeCustomerId|null
    */
    public function getStripeCustomerId(): ?Organization_stripeCustomerId {
        return $this->stripeCustomerId;
    }

    /**
     * Gets the stripeCustomersBySellingOrgId property value. Stripe Customer IDs keyed by selling organization ObjectId string. Used for buyer+seller scoped Stripe Customers (each seller tenant has its own Stripe account).
     * @return Map|null
    */
    public function getStripeCustomersBySellingOrgId(): ?Map {
        return $this->stripeCustomersBySellingOrgId;
    }

    /**
     * Gets the tier property value. The tier property
     * @return Organization_tier|null
    */
    public function getTier(): ?Organization_tier {
        return $this->tier;
    }

    /**
     * Gets the types property value. The types property
     * @return array<Organization_types>|null
    */
    public function getTypes(): ?array {
        return $this->types;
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
     * Gets the verification property value. The verification property
     * @return OrganizationVerification|null
    */
    public function getVerification(): ?OrganizationVerification {
        return $this->verification;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('additionalAddresses', $this->getAdditionalAddresses());
        $writer->writeDateTimeValue('archivedAt', $this->getArchivedAt());
        $writer->writeStringValue('archivedBy', $this->getArchivedBy());
        $writer->writeObjectValue('compliance', $this->getCompliance());
        $writer->writeObjectValue('contact', $this->getContact());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeFloatValue('creditBalance', $this->getCreditBalance());
        $writer->writeCollectionOfPrimitiveValues('dbas', $this->getDbas());
        $writer->writeCollectionOfObjectValues('declinedDefaults', $this->getDeclinedDefaults());
        $writer->writeObjectValue('defaults', $this->getDefaults());
        $writer->writeStringValue('ein', $this->getEin());
        $writer->writeEnumValue('entityType', $this->getEntityType());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('insuranceRole', $this->getInsuranceRole());
        $writer->writeObjectValue('legal', $this->getLegal());
        $writer->writeStringValue('legalName', $this->getLegalName());
        $writer->writeStringValue('logo', $this->getLogo());
        $writer->writeObjectValue('mailingAddress', $this->getMailingAddress());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('notifications', $this->getNotifications());
        $writer->writeObjectValue('onboarding', $this->getOnboarding());
        $writer->writeEnumValue('ownershipState', $this->getOwnershipState());
        $writer->writeStringValue('parentOrganizationId', $this->getParentOrganizationId());
        $writer->writeObjectValue('primaryAddress', $this->getPrimaryAddress());
        $writer->writeStringValue('primaryAdminMembershipId', $this->getPrimaryAdminMembershipId());
        $writer->writeObjectValue('renewalAutomation', $this->getRenewalAutomation());
        $writer->writeObjectValue('settings', $this->getSettings());
        $writer->writeStringValue('slug', $this->getSlug());
        $writer->writeEnumValue('stateOfFormation', $this->getStateOfFormation());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeObjectValue('stripeCustomerId', $this->getStripeCustomerId());
        $writer->writeObjectValue('stripeCustomersBySellingOrgId', $this->getStripeCustomersBySellingOrgId());
        $writer->writeEnumValue('tier', $this->getTier());
        $writer->writeCollectionOfEnumValues('types', $this->getTypes());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('updatedBy', $this->getUpdatedBy());
        $writer->writeObjectValue('verification', $this->getVerification());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the additionalAddresses property value. The additionalAddresses property
     * @param array<LabeledAddress>|null $value Value to set for the additionalAddresses property.
    */
    public function setAdditionalAddresses(?array $value): void {
        $this->additionalAddresses = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the archivedAt property value. When this organization was archived
     * @param DateTime|null $value Value to set for the archivedAt property.
    */
    public function setArchivedAt(?DateTime $value): void {
        $this->archivedAt = $value;
    }

    /**
     * Sets the archivedBy property value. User who archived this organization
     * @param string|null $value Value to set for the archivedBy property.
    */
    public function setArchivedBy(?string $value): void {
        $this->archivedBy = $value;
    }

    /**
     * Sets the compliance property value. The compliance property
     * @param OrganizationCompliance|null $value Value to set for the compliance property.
    */
    public function setCompliance(?OrganizationCompliance $value): void {
        $this->compliance = $value;
    }

    /**
     * Sets the contact property value. The contact property
     * @param OrganizationContact|null $value Value to set for the contact property.
    */
    public function setContact(?OrganizationContact $value): void {
        $this->contact = $value;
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
     * Sets the creditBalance property value. Prepaid credit balance (currency minor units)
     * @param float|null $value Value to set for the creditBalance property.
    */
    public function setCreditBalance(?float $value): void {
        $this->creditBalance = $value;
    }

    /**
     * Sets the dbas property value. Doing Business As names
     * @param array<string>|null $value Value to set for the dbas property.
    */
    public function setDbas(?array $value): void {
        $this->dbas = $value;
    }

    /**
     * Sets the declinedDefaults property value. Default-installed plugins this organization removed; never reinstalled by default (ADR 0499 decision 3).
     * @param array<OrganizationDeclinedDefault>|null $value Value to set for the declinedDefaults property.
    */
    public function setDeclinedDefaults(?array $value): void {
        $this->declinedDefaults = $value;
    }

    /**
     * Sets the defaults property value. Default IDs/settings for this organization
     * @param OrganizationDefaults|null $value Value to set for the defaults property.
    */
    public function setDefaults(?OrganizationDefaults $value): void {
        $this->defaults = $value;
    }

    /**
     * Sets the ein property value. Federal EIN (encrypted)
     * @param string|null $value Value to set for the ein property.
    */
    public function setEin(?string $value): void {
        $this->ein = $value;
    }

    /**
     * Sets the entityType property value. The entityType property
     * @param Organization_entityType|null $value Value to set for the entityType property.
    */
    public function setEntityType(?Organization_entityType $value): void {
        $this->entityType = $value;
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the insuranceRole property value. Insurance domain role (e.g. mga)
     * @param string|null $value Value to set for the insuranceRole property.
    */
    public function setInsuranceRole(?string $value): void {
        $this->insuranceRole = $value;
    }

    /**
     * Sets the legal property value. The legal property
     * @param OrganizationLegal|null $value Value to set for the legal property.
    */
    public function setLegal(?OrganizationLegal $value): void {
        $this->legal = $value;
    }

    /**
     * Sets the legalName property value. Legal entity name
     * @param string|null $value Value to set for the legalName property.
    */
    public function setLegalName(?string $value): void {
        $this->legalName = $value;
    }

    /**
     * Sets the logo property value. Logo file ID (ref: File)
     * @param string|null $value Value to set for the logo property.
    */
    public function setLogo(?string $value): void {
        $this->logo = $value;
    }

    /**
     * Sets the mailingAddress property value. The mailingAddress property
     * @param Address|null $value Value to set for the mailingAddress property.
    */
    public function setMailingAddress(?Address $value): void {
        $this->mailingAddress = $value;
    }

    /**
     * Sets the name property value. Display name
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the notifications property value. Inbox notification settings (unread digest delay and fallback recipients).
     * @param OrganizationNotifications|null $value Value to set for the notifications property.
    */
    public function setNotifications(?OrganizationNotifications $value): void {
        $this->notifications = $value;
    }

    /**
     * Sets the onboarding property value. The onboarding property
     * @param OrganizationOnboarding|null $value Value to set for the onboarding property.
    */
    public function setOnboarding(?OrganizationOnboarding $value): void {
        $this->onboarding = $value;
    }

    /**
     * Sets the ownershipState property value. The ownershipState property
     * @param Organization_ownershipState|null $value Value to set for the ownershipState property.
    */
    public function setOwnershipState(?Organization_ownershipState $value): void {
        $this->ownershipState = $value;
    }

    /**
     * Sets the parentOrganizationId property value. Parent organization that funds this one in a one-level brand family. Billing only; it grants no access.
     * @param string|null $value Value to set for the parentOrganizationId property.
    */
    public function setParentOrganizationId(?string $value): void {
        $this->parentOrganizationId = $value;
    }

    /**
     * Sets the primaryAddress property value. The primaryAddress property
     * @param Address|null $value Value to set for the primaryAddress property.
    */
    public function setPrimaryAddress(?Address $value): void {
        $this->primaryAddress = $value;
    }

    /**
     * Sets the primaryAdminMembershipId property value. Designated primary administrator membership for this organization.
     * @param string|null $value Value to set for the primaryAdminMembershipId property.
    */
    public function setPrimaryAdminMembershipId(?string $value): void {
        $this->primaryAdminMembershipId = $value;
    }

    /**
     * Sets the renewalAutomation property value. Renewal engine automation toggles and lead-day windows. Defaults are safe (auto-charge/auto-cancel off, 14-day notice, 60-day billing lead).
     * @param OrganizationRenewalAutomation|null $value Value to set for the renewalAutomation property.
    */
    public function setRenewalAutomation(?OrganizationRenewalAutomation $value): void {
        $this->renewalAutomation = $value;
    }

    /**
     * Sets the settings property value. Organization preferences: locale, dialer toggles, email defaults, internal notification contacts, and caller-id override gates.
     * @param OrganizationSettings|null $value Value to set for the settings property.
    */
    public function setSettings(?OrganizationSettings $value): void {
        $this->settings = $value;
    }

    /**
     * Sets the slug property value. URL-friendly unique identifier
     * @param string|null $value Value to set for the slug property.
    */
    public function setSlug(?string $value): void {
        $this->slug = $value;
    }

    /**
     * Sets the stateOfFormation property value. The stateOfFormation property
     * @param Organization_stateOfFormation|null $value Value to set for the stateOfFormation property.
    */
    public function setStateOfFormation(?Organization_stateOfFormation $value): void {
        $this->stateOfFormation = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param Organization_status|null $value Value to set for the status property.
    */
    public function setStatus(?Organization_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the stripeCustomerId property value. Stripe Customer ID for this organization (single Customer reused across subscriptions and one-time payments)
     * @param Organization_stripeCustomerId|null $value Value to set for the stripeCustomerId property.
    */
    public function setStripeCustomerId(?Organization_stripeCustomerId $value): void {
        $this->stripeCustomerId = $value;
    }

    /**
     * Sets the stripeCustomersBySellingOrgId property value. Stripe Customer IDs keyed by selling organization ObjectId string. Used for buyer+seller scoped Stripe Customers (each seller tenant has its own Stripe account).
     * @param Map|null $value Value to set for the stripeCustomersBySellingOrgId property.
    */
    public function setStripeCustomersBySellingOrgId(?Map $value): void {
        $this->stripeCustomersBySellingOrgId = $value;
    }

    /**
     * Sets the tier property value. The tier property
     * @param Organization_tier|null $value Value to set for the tier property.
    */
    public function setTier(?Organization_tier $value): void {
        $this->tier = $value;
    }

    /**
     * Sets the types property value. The types property
     * @param array<Organization_types>|null $value Value to set for the types property.
    */
    public function setTypes(?array $value): void {
        $this->types = $value;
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
     * Sets the verification property value. The verification property
     * @param OrganizationVerification|null $value Value to set for the verification property.
    */
    public function setVerification(?OrganizationVerification $value): void {
        $this->verification = $value;
    }

}
