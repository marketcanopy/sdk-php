<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Lead implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PostalAddress|null $address Structured address captured for this lead
    */
    private ?PostalAddress $address = null;
    
    /**
     * @var string|null $agentId External agent assigned (may be outside org)
    */
    private ?string $agentId = null;
    
    /**
     * @var Lead_answers|null $answers Answers payload shaped according to FieldSet.sections and FieldSet.groups (plain JSON)
    */
    private ?Lead_answers $answers = null;
    
    /**
     * @var string|null $applicationId Converted Application ID
    */
    private ?string $applicationId = null;
    
    /**
     * @var DateTime|null $appliedAt When applicant began/created application
    */
    private ?DateTime $appliedAt = null;
    
    /**
     * @var string|null $assignedUserId Internal user assigned
    */
    private ?string $assignedUserId = null;
    
    /**
     * @var LeadContact|null $contact The contact property
    */
    private ?LeadContact $contact = null;
    
    /**
     * @var string|null $contactId Canonical Contact ID
    */
    private ?string $contactId = null;
    
    /**
     * @var DateTime|null $createdAt Creation timestamp
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdBy User who created this record
    */
    private ?string $createdBy = null;
    
    /**
     * @var string|null $customerOrganizationId Customer organization this lead links to (lazy match-only; see ADR-0056)
    */
    private ?string $customerOrganizationId = null;
    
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
     * @var float|null $dialerAttemptCount Number of dialer attempts
    */
    private ?float $dialerAttemptCount = null;
    
    /**
     * @var string|null $fieldSetId FieldSet ID
    */
    private ?string $fieldSetId = null;
    
    /**
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $lastActivityAt When the lead was last touched: creation, then every activity whose refType is Lead (maintained with $max, never moved backwards).
    */
    private ?DateTime $lastActivityAt = null;
    
    /**
     * @var DateTime|null $lastDialerAttemptAt When the dialer last attempted this lead
    */
    private ?DateTime $lastDialerAttemptAt = null;
    
    /**
     * @var string|null $lastDialerAttemptBy User who last attempted this lead via dialer
    */
    private ?string $lastDialerAttemptBy = null;
    
    /**
     * @var string|null $lastDialerAttemptCdrId CDR associated with the last dialer attempt
    */
    private ?string $lastDialerAttemptCdrId = null;
    
    /**
     * @var Lead_lastDialerOutcome|null $lastDialerOutcome The lastDialerOutcome property
    */
    private ?Lead_lastDialerOutcome $lastDialerOutcome = null;
    
    /**
     * @var string|null $lastSectionKey Tracks where user left off in a multi-step form
    */
    private ?string $lastSectionKey = null;
    
    /**
     * @var Lead_module|null $module Module that created this lead (provenance only). Leads are org-scoped: this field never gates visibility, but remains filterable through saved views.
    */
    private ?Lead_module $module = null;
    
    /**
     * @var string|null $organizationId Organization ID (tenant boundary)
    */
    private ?string $organizationId = null;
    
    /**
     * @var LeadPayment|null $payment Present on a submission of a form that takes payment
    */
    private ?LeadPayment $payment = null;
    
    /**
     * @var string|null $pipelineId Pipeline this lead belongs to. Denormalised from the stage on purpose: the funnel groups by it, and a lead that has not yet entered a stage still belongs to a pipeline (ADR 0243 decision 6).
    */
    private ?string $pipelineId = null;
    
    /**
     * @var string|null $productCategoryId Optional ProductCategory ID representing what the prospect was looking for
    */
    private ?string $productCategoryId = null;
    
    /**
     * @var string|null $siteId Site context for this lead (string ref). Populated payload, when requested, lives on the response DTO's `site` sibling.
    */
    private ?string $siteId = null;
    
    /**
     * @var SubmissionSource|null $source The source property
    */
    private ?SubmissionSource $source = null;
    
    /**
     * @var Stage|null $stageId Stage for this lead. Always populated with the full Stage object.
    */
    private ?Stage $stageId = null;
    
    /**
     * @var Lead_state|null $state US state/territory abbreviation (used for routing; may be present without an Application)
    */
    private ?Lead_state $state = null;
    
    /**
     * @var LeadStorefrontContext|null $storefrontContext The storefrontContext property
    */
    private ?LeadStorefrontContext $storefrontContext = null;
    
    /**
     * @var string|null $timezone Canonical IANA timezone name for the lead
    */
    private ?string $timezone = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * @var string|null $zip US ZIP code (stored as a string; may be present without an Application)
    */
    private ?string $zip = null;
    
    /**
     * Instantiates a new Lead and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setDeleted(false);
        $this->setDialerAttemptCount(0);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Lead
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Lead {
        return new Lead();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the address property value. Structured address captured for this lead
     * @return PostalAddress|null
    */
    public function getAddress(): ?PostalAddress {
        return $this->address;
    }

    /**
     * Gets the agentId property value. External agent assigned (may be outside org)
     * @return string|null
    */
    public function getAgentId(): ?string {
        return $this->agentId;
    }

    /**
     * Gets the answers property value. Answers payload shaped according to FieldSet.sections and FieldSet.groups (plain JSON)
     * @return Lead_answers|null
    */
    public function getAnswers(): ?Lead_answers {
        return $this->answers;
    }

    /**
     * Gets the applicationId property value. Converted Application ID
     * @return string|null
    */
    public function getApplicationId(): ?string {
        return $this->applicationId;
    }

    /**
     * Gets the appliedAt property value. When applicant began/created application
     * @return DateTime|null
    */
    public function getAppliedAt(): ?DateTime {
        return $this->appliedAt;
    }

    /**
     * Gets the assignedUserId property value. Internal user assigned
     * @return string|null
    */
    public function getAssignedUserId(): ?string {
        return $this->assignedUserId;
    }

    /**
     * Gets the contact property value. The contact property
     * @return LeadContact|null
    */
    public function getContact(): ?LeadContact {
        return $this->contact;
    }

    /**
     * Gets the contactId property value. Canonical Contact ID
     * @return string|null
    */
    public function getContactId(): ?string {
        return $this->contactId;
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
     * Gets the customerOrganizationId property value. Customer organization this lead links to (lazy match-only; see ADR-0056)
     * @return string|null
    */
    public function getCustomerOrganizationId(): ?string {
        return $this->customerOrganizationId;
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
     * Gets the dialerAttemptCount property value. Number of dialer attempts
     * @return float|null
    */
    public function getDialerAttemptCount(): ?float {
        return $this->dialerAttemptCount;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'address' => fn(ParseNode $n) => $o->setAddress($n->getObjectValue([PostalAddress::class, 'createFromDiscriminatorValue'])),
            'agentId' => fn(ParseNode $n) => $o->setAgentId($n->getStringValue()),
            'answers' => fn(ParseNode $n) => $o->setAnswers($n->getObjectValue([Lead_answers::class, 'createFromDiscriminatorValue'])),
            'applicationId' => fn(ParseNode $n) => $o->setApplicationId($n->getStringValue()),
            'appliedAt' => fn(ParseNode $n) => $o->setAppliedAt($n->getDateTimeValue()),
            'assignedUserId' => fn(ParseNode $n) => $o->setAssignedUserId($n->getStringValue()),
            'contact' => fn(ParseNode $n) => $o->setContact($n->getObjectValue([LeadContact::class, 'createFromDiscriminatorValue'])),
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'customerOrganizationId' => fn(ParseNode $n) => $o->setCustomerOrganizationId($n->getStringValue()),
            'deleted' => fn(ParseNode $n) => $o->setDeleted($n->getBooleanValue()),
            'deletedAt' => fn(ParseNode $n) => $o->setDeletedAt($n->getDateTimeValue()),
            'deletedBy' => fn(ParseNode $n) => $o->setDeletedBy($n->getStringValue()),
            'dialerAttemptCount' => fn(ParseNode $n) => $o->setDialerAttemptCount($n->getFloatValue()),
            'fieldSetId' => fn(ParseNode $n) => $o->setFieldSetId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastActivityAt' => fn(ParseNode $n) => $o->setLastActivityAt($n->getDateTimeValue()),
            'lastDialerAttemptAt' => fn(ParseNode $n) => $o->setLastDialerAttemptAt($n->getDateTimeValue()),
            'lastDialerAttemptBy' => fn(ParseNode $n) => $o->setLastDialerAttemptBy($n->getStringValue()),
            'lastDialerAttemptCdrId' => fn(ParseNode $n) => $o->setLastDialerAttemptCdrId($n->getStringValue()),
            'lastDialerOutcome' => fn(ParseNode $n) => $o->setLastDialerOutcome($n->getEnumValue(Lead_lastDialerOutcome::class)),
            'lastSectionKey' => fn(ParseNode $n) => $o->setLastSectionKey($n->getStringValue()),
            'module' => fn(ParseNode $n) => $o->setModule($n->getEnumValue(Lead_module::class)),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([LeadPayment::class, 'createFromDiscriminatorValue'])),
            'pipelineId' => fn(ParseNode $n) => $o->setPipelineId($n->getStringValue()),
            'productCategoryId' => fn(ParseNode $n) => $o->setProductCategoryId($n->getStringValue()),
            'siteId' => fn(ParseNode $n) => $o->setSiteId($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getObjectValue([SubmissionSource::class, 'createFromDiscriminatorValue'])),
            'stageId' => fn(ParseNode $n) => $o->setStageId($n->getObjectValue([Stage::class, 'createFromDiscriminatorValue'])),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(Lead_state::class)),
            'storefrontContext' => fn(ParseNode $n) => $o->setStorefrontContext($n->getObjectValue([LeadStorefrontContext::class, 'createFromDiscriminatorValue'])),
            'timezone' => fn(ParseNode $n) => $o->setTimezone($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedBy' => fn(ParseNode $n) => $o->setUpdatedBy($n->getStringValue()),
            'zip' => fn(ParseNode $n) => $o->setZip($n->getStringValue()),
        ];
    }

    /**
     * Gets the fieldSetId property value. FieldSet ID
     * @return string|null
    */
    public function getFieldSetId(): ?string {
        return $this->fieldSetId;
    }

    /**
     * Gets the id property value. Unique identifier
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastActivityAt property value. When the lead was last touched: creation, then every activity whose refType is Lead (maintained with $max, never moved backwards).
     * @return DateTime|null
    */
    public function getLastActivityAt(): ?DateTime {
        return $this->lastActivityAt;
    }

    /**
     * Gets the lastDialerAttemptAt property value. When the dialer last attempted this lead
     * @return DateTime|null
    */
    public function getLastDialerAttemptAt(): ?DateTime {
        return $this->lastDialerAttemptAt;
    }

    /**
     * Gets the lastDialerAttemptBy property value. User who last attempted this lead via dialer
     * @return string|null
    */
    public function getLastDialerAttemptBy(): ?string {
        return $this->lastDialerAttemptBy;
    }

    /**
     * Gets the lastDialerAttemptCdrId property value. CDR associated with the last dialer attempt
     * @return string|null
    */
    public function getLastDialerAttemptCdrId(): ?string {
        return $this->lastDialerAttemptCdrId;
    }

    /**
     * Gets the lastDialerOutcome property value. The lastDialerOutcome property
     * @return Lead_lastDialerOutcome|null
    */
    public function getLastDialerOutcome(): ?Lead_lastDialerOutcome {
        return $this->lastDialerOutcome;
    }

    /**
     * Gets the lastSectionKey property value. Tracks where user left off in a multi-step form
     * @return string|null
    */
    public function getLastSectionKey(): ?string {
        return $this->lastSectionKey;
    }

    /**
     * Gets the module property value. Module that created this lead (provenance only). Leads are org-scoped: this field never gates visibility, but remains filterable through saved views.
     * @return Lead_module|null
    */
    public function getModule(): ?Lead_module {
        return $this->module;
    }

    /**
     * Gets the organizationId property value. Organization ID (tenant boundary)
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the payment property value. Present on a submission of a form that takes payment
     * @return LeadPayment|null
    */
    public function getPayment(): ?LeadPayment {
        return $this->payment;
    }

    /**
     * Gets the pipelineId property value. Pipeline this lead belongs to. Denormalised from the stage on purpose: the funnel groups by it, and a lead that has not yet entered a stage still belongs to a pipeline (ADR 0243 decision 6).
     * @return string|null
    */
    public function getPipelineId(): ?string {
        return $this->pipelineId;
    }

    /**
     * Gets the productCategoryId property value. Optional ProductCategory ID representing what the prospect was looking for
     * @return string|null
    */
    public function getProductCategoryId(): ?string {
        return $this->productCategoryId;
    }

    /**
     * Gets the siteId property value. Site context for this lead (string ref). Populated payload, when requested, lives on the response DTO's `site` sibling.
     * @return string|null
    */
    public function getSiteId(): ?string {
        return $this->siteId;
    }

    /**
     * Gets the source property value. The source property
     * @return SubmissionSource|null
    */
    public function getSource(): ?SubmissionSource {
        return $this->source;
    }

    /**
     * Gets the stageId property value. Stage for this lead. Always populated with the full Stage object.
     * @return Stage|null
    */
    public function getStageId(): ?Stage {
        return $this->stageId;
    }

    /**
     * Gets the state property value. US state/territory abbreviation (used for routing; may be present without an Application)
     * @return Lead_state|null
    */
    public function getState(): ?Lead_state {
        return $this->state;
    }

    /**
     * Gets the storefrontContext property value. The storefrontContext property
     * @return LeadStorefrontContext|null
    */
    public function getStorefrontContext(): ?LeadStorefrontContext {
        return $this->storefrontContext;
    }

    /**
     * Gets the timezone property value. Canonical IANA timezone name for the lead
     * @return string|null
    */
    public function getTimezone(): ?string {
        return $this->timezone;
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
     * Gets the zip property value. US ZIP code (stored as a string; may be present without an Application)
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
        $writer->writeObjectValue('address', $this->getAddress());
        $writer->writeStringValue('agentId', $this->getAgentId());
        $writer->writeObjectValue('answers', $this->getAnswers());
        $writer->writeStringValue('applicationId', $this->getApplicationId());
        $writer->writeDateTimeValue('appliedAt', $this->getAppliedAt());
        $writer->writeStringValue('assignedUserId', $this->getAssignedUserId());
        $writer->writeObjectValue('contact', $this->getContact());
        $writer->writeStringValue('contactId', $this->getContactId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('customerOrganizationId', $this->getCustomerOrganizationId());
        $writer->writeBooleanValue('deleted', $this->getDeleted());
        $writer->writeDateTimeValue('deletedAt', $this->getDeletedAt());
        $writer->writeStringValue('deletedBy', $this->getDeletedBy());
        $writer->writeFloatValue('dialerAttemptCount', $this->getDialerAttemptCount());
        $writer->writeStringValue('fieldSetId', $this->getFieldSetId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('lastActivityAt', $this->getLastActivityAt());
        $writer->writeDateTimeValue('lastDialerAttemptAt', $this->getLastDialerAttemptAt());
        $writer->writeStringValue('lastDialerAttemptBy', $this->getLastDialerAttemptBy());
        $writer->writeStringValue('lastDialerAttemptCdrId', $this->getLastDialerAttemptCdrId());
        $writer->writeEnumValue('lastDialerOutcome', $this->getLastDialerOutcome());
        $writer->writeStringValue('lastSectionKey', $this->getLastSectionKey());
        $writer->writeEnumValue('module', $this->getModule());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeObjectValue('payment', $this->getPayment());
        $writer->writeStringValue('pipelineId', $this->getPipelineId());
        $writer->writeStringValue('productCategoryId', $this->getProductCategoryId());
        $writer->writeStringValue('siteId', $this->getSiteId());
        $writer->writeObjectValue('source', $this->getSource());
        $writer->writeObjectValue('stageId', $this->getStageId());
        $writer->writeEnumValue('state', $this->getState());
        $writer->writeObjectValue('storefrontContext', $this->getStorefrontContext());
        $writer->writeStringValue('timezone', $this->getTimezone());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('updatedBy', $this->getUpdatedBy());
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
     * Sets the address property value. Structured address captured for this lead
     * @param PostalAddress|null $value Value to set for the address property.
    */
    public function setAddress(?PostalAddress $value): void {
        $this->address = $value;
    }

    /**
     * Sets the agentId property value. External agent assigned (may be outside org)
     * @param string|null $value Value to set for the agentId property.
    */
    public function setAgentId(?string $value): void {
        $this->agentId = $value;
    }

    /**
     * Sets the answers property value. Answers payload shaped according to FieldSet.sections and FieldSet.groups (plain JSON)
     * @param Lead_answers|null $value Value to set for the answers property.
    */
    public function setAnswers(?Lead_answers $value): void {
        $this->answers = $value;
    }

    /**
     * Sets the applicationId property value. Converted Application ID
     * @param string|null $value Value to set for the applicationId property.
    */
    public function setApplicationId(?string $value): void {
        $this->applicationId = $value;
    }

    /**
     * Sets the appliedAt property value. When applicant began/created application
     * @param DateTime|null $value Value to set for the appliedAt property.
    */
    public function setAppliedAt(?DateTime $value): void {
        $this->appliedAt = $value;
    }

    /**
     * Sets the assignedUserId property value. Internal user assigned
     * @param string|null $value Value to set for the assignedUserId property.
    */
    public function setAssignedUserId(?string $value): void {
        $this->assignedUserId = $value;
    }

    /**
     * Sets the contact property value. The contact property
     * @param LeadContact|null $value Value to set for the contact property.
    */
    public function setContact(?LeadContact $value): void {
        $this->contact = $value;
    }

    /**
     * Sets the contactId property value. Canonical Contact ID
     * @param string|null $value Value to set for the contactId property.
    */
    public function setContactId(?string $value): void {
        $this->contactId = $value;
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
     * Sets the customerOrganizationId property value. Customer organization this lead links to (lazy match-only; see ADR-0056)
     * @param string|null $value Value to set for the customerOrganizationId property.
    */
    public function setCustomerOrganizationId(?string $value): void {
        $this->customerOrganizationId = $value;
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
     * Sets the dialerAttemptCount property value. Number of dialer attempts
     * @param float|null $value Value to set for the dialerAttemptCount property.
    */
    public function setDialerAttemptCount(?float $value): void {
        $this->dialerAttemptCount = $value;
    }

    /**
     * Sets the fieldSetId property value. FieldSet ID
     * @param string|null $value Value to set for the fieldSetId property.
    */
    public function setFieldSetId(?string $value): void {
        $this->fieldSetId = $value;
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastActivityAt property value. When the lead was last touched: creation, then every activity whose refType is Lead (maintained with $max, never moved backwards).
     * @param DateTime|null $value Value to set for the lastActivityAt property.
    */
    public function setLastActivityAt(?DateTime $value): void {
        $this->lastActivityAt = $value;
    }

    /**
     * Sets the lastDialerAttemptAt property value. When the dialer last attempted this lead
     * @param DateTime|null $value Value to set for the lastDialerAttemptAt property.
    */
    public function setLastDialerAttemptAt(?DateTime $value): void {
        $this->lastDialerAttemptAt = $value;
    }

    /**
     * Sets the lastDialerAttemptBy property value. User who last attempted this lead via dialer
     * @param string|null $value Value to set for the lastDialerAttemptBy property.
    */
    public function setLastDialerAttemptBy(?string $value): void {
        $this->lastDialerAttemptBy = $value;
    }

    /**
     * Sets the lastDialerAttemptCdrId property value. CDR associated with the last dialer attempt
     * @param string|null $value Value to set for the lastDialerAttemptCdrId property.
    */
    public function setLastDialerAttemptCdrId(?string $value): void {
        $this->lastDialerAttemptCdrId = $value;
    }

    /**
     * Sets the lastDialerOutcome property value. The lastDialerOutcome property
     * @param Lead_lastDialerOutcome|null $value Value to set for the lastDialerOutcome property.
    */
    public function setLastDialerOutcome(?Lead_lastDialerOutcome $value): void {
        $this->lastDialerOutcome = $value;
    }

    /**
     * Sets the lastSectionKey property value. Tracks where user left off in a multi-step form
     * @param string|null $value Value to set for the lastSectionKey property.
    */
    public function setLastSectionKey(?string $value): void {
        $this->lastSectionKey = $value;
    }

    /**
     * Sets the module property value. Module that created this lead (provenance only). Leads are org-scoped: this field never gates visibility, but remains filterable through saved views.
     * @param Lead_module|null $value Value to set for the module property.
    */
    public function setModule(?Lead_module $value): void {
        $this->module = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID (tenant boundary)
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the payment property value. Present on a submission of a form that takes payment
     * @param LeadPayment|null $value Value to set for the payment property.
    */
    public function setPayment(?LeadPayment $value): void {
        $this->payment = $value;
    }

    /**
     * Sets the pipelineId property value. Pipeline this lead belongs to. Denormalised from the stage on purpose: the funnel groups by it, and a lead that has not yet entered a stage still belongs to a pipeline (ADR 0243 decision 6).
     * @param string|null $value Value to set for the pipelineId property.
    */
    public function setPipelineId(?string $value): void {
        $this->pipelineId = $value;
    }

    /**
     * Sets the productCategoryId property value. Optional ProductCategory ID representing what the prospect was looking for
     * @param string|null $value Value to set for the productCategoryId property.
    */
    public function setProductCategoryId(?string $value): void {
        $this->productCategoryId = $value;
    }

    /**
     * Sets the siteId property value. Site context for this lead (string ref). Populated payload, when requested, lives on the response DTO's `site` sibling.
     * @param string|null $value Value to set for the siteId property.
    */
    public function setSiteId(?string $value): void {
        $this->siteId = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param SubmissionSource|null $value Value to set for the source property.
    */
    public function setSource(?SubmissionSource $value): void {
        $this->source = $value;
    }

    /**
     * Sets the stageId property value. Stage for this lead. Always populated with the full Stage object.
     * @param Stage|null $value Value to set for the stageId property.
    */
    public function setStageId(?Stage $value): void {
        $this->stageId = $value;
    }

    /**
     * Sets the state property value. US state/territory abbreviation (used for routing; may be present without an Application)
     * @param Lead_state|null $value Value to set for the state property.
    */
    public function setState(?Lead_state $value): void {
        $this->state = $value;
    }

    /**
     * Sets the storefrontContext property value. The storefrontContext property
     * @param LeadStorefrontContext|null $value Value to set for the storefrontContext property.
    */
    public function setStorefrontContext(?LeadStorefrontContext $value): void {
        $this->storefrontContext = $value;
    }

    /**
     * Sets the timezone property value. Canonical IANA timezone name for the lead
     * @param string|null $value Value to set for the timezone property.
    */
    public function setTimezone(?string $value): void {
        $this->timezone = $value;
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
     * Sets the zip property value. US ZIP code (stored as a string; may be present without an Application)
     * @param string|null $value Value to set for the zip property.
    */
    public function setZip(?string $value): void {
        $this->zip = $value;
    }

}
