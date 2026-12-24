<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Application implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ApplicationAddress|null $address Structured address from Google Places
    */
    private ?ApplicationAddress $address = null;
    
    /**
     * @var Application_answers|null $answers Answers payload shaped according to FieldSet.sections and FieldSet.groups (plain JSON)
    */
    private ?Application_answers $answers = null;
    
    /**
     * @var string|null $assignedUserId Assigned user ID
    */
    private ?string $assignedUserId = null;
    
    /**
     * @var ApplicationContact|null $contact The contact property
    */
    private ?ApplicationContact $contact = null;
    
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
     * @var string|null $customerOrganizationId Customer organization ID (denormalized pointer; resolved at creation when known and also reconciled during quote acceptance)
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
     * @var DateTime|null $expiresAt Application expiration date
    */
    private ?DateTime $expiresAt = null;
    
    /**
     * @var string|null $fieldSetId FieldSet ID current at creation (audit; not used to render)
    */
    private ?string $fieldSetId = null;
    
    /**
     * @var string|null $fieldSetIdFrozen FieldSet ID frozen at first submit / carrier submission / explicit pin. Unset while the draft resolves the FieldSet dynamically.
    */
    private ?string $fieldSetIdFrozen = null;
    
    /**
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $lastDialerAttemptAt When the dialer last attempted this application
    */
    private ?DateTime $lastDialerAttemptAt = null;
    
    /**
     * @var string|null $lastDialerAttemptBy User who last attempted this application via dialer
    */
    private ?string $lastDialerAttemptBy = null;
    
    /**
     * @var string|null $lastDialerAttemptCdrId CDR associated with the last dialer attempt
    */
    private ?string $lastDialerAttemptCdrId = null;
    
    /**
     * @var Application_lastDialerOutcome|null $lastDialerOutcome The lastDialerOutcome property
    */
    private ?Application_lastDialerOutcome $lastDialerOutcome = null;
    
    /**
     * @var string|null $lastSectionKey Tracks where user left off in a multi-step form
    */
    private ?string $lastSectionKey = null;
    
    /**
     * @var string|null $leadId Reference to originating Lead
    */
    private ?string $leadId = null;
    
    /**
     * @var ApplicationNextStep|null $nextStep The nextStep property
    */
    private ?ApplicationNextStep $nextStep = null;
    
    /**
     * @var string|null $organizationId Organization ID (tenant boundary)
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $productId Product ID
    */
    private ?string $productId = null;
    
    /**
     * @var Application_publicEditUnlockedAt|null $publicEditUnlockedAt When an admin reopened a submitted application for public editing. Null while the normal post-submission lock applies.
    */
    private ?Application_publicEditUnlockedAt $publicEditUnlockedAt = null;
    
    /**
     * @var string|null $siteId Site used for public apply/resume URLs. Required on create at the service layer; optional in schema for migration.
    */
    private ?string $siteId = null;
    
    /**
     * @var SubmissionSource|null $source Source attribution (if not derived from lead)
    */
    private ?SubmissionSource $source = null;
    
    /**
     * @var Stage|null $stageId Stage for this application. Always populated with the full Stage object.
    */
    private ?Stage $stageId = null;
    
    /**
     * @var Application_state|null $state The state property
    */
    private ?Application_state $state = null;
    
    /**
     * @var Application_submittedAt|null $submittedAt When the applicant first completed the public intake (complete=true). Null until then.
    */
    private ?Application_submittedAt $submittedAt = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * Instantiates a new Application and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setDeleted(false);
        $this->setDialerAttemptCount(0);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Application
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Application {
        return new Application();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the address property value. Structured address from Google Places
     * @return ApplicationAddress|null
    */
    public function getAddress(): ?ApplicationAddress {
        return $this->address;
    }

    /**
     * Gets the answers property value. Answers payload shaped according to FieldSet.sections and FieldSet.groups (plain JSON)
     * @return Application_answers|null
    */
    public function getAnswers(): ?Application_answers {
        return $this->answers;
    }

    /**
     * Gets the assignedUserId property value. Assigned user ID
     * @return string|null
    */
    public function getAssignedUserId(): ?string {
        return $this->assignedUserId;
    }

    /**
     * Gets the contact property value. The contact property
     * @return ApplicationContact|null
    */
    public function getContact(): ?ApplicationContact {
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
     * Gets the customerOrganizationId property value. Customer organization ID (denormalized pointer; resolved at creation when known and also reconciled during quote acceptance)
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
     * Gets the expiresAt property value. Application expiration date
     * @return DateTime|null
    */
    public function getExpiresAt(): ?DateTime {
        return $this->expiresAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'address' => fn(ParseNode $n) => $o->setAddress($n->getObjectValue([ApplicationAddress::class, 'createFromDiscriminatorValue'])),
            'answers' => fn(ParseNode $n) => $o->setAnswers($n->getObjectValue([Application_answers::class, 'createFromDiscriminatorValue'])),
            'assignedUserId' => fn(ParseNode $n) => $o->setAssignedUserId($n->getStringValue()),
            'contact' => fn(ParseNode $n) => $o->setContact($n->getObjectValue([ApplicationContact::class, 'createFromDiscriminatorValue'])),
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'customerOrganizationId' => fn(ParseNode $n) => $o->setCustomerOrganizationId($n->getStringValue()),
            'deleted' => fn(ParseNode $n) => $o->setDeleted($n->getBooleanValue()),
            'deletedAt' => fn(ParseNode $n) => $o->setDeletedAt($n->getDateTimeValue()),
            'deletedBy' => fn(ParseNode $n) => $o->setDeletedBy($n->getStringValue()),
            'dialerAttemptCount' => fn(ParseNode $n) => $o->setDialerAttemptCount($n->getFloatValue()),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getDateTimeValue()),
            'fieldSetId' => fn(ParseNode $n) => $o->setFieldSetId($n->getStringValue()),
            'fieldSetIdFrozen' => fn(ParseNode $n) => $o->setFieldSetIdFrozen($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastDialerAttemptAt' => fn(ParseNode $n) => $o->setLastDialerAttemptAt($n->getDateTimeValue()),
            'lastDialerAttemptBy' => fn(ParseNode $n) => $o->setLastDialerAttemptBy($n->getStringValue()),
            'lastDialerAttemptCdrId' => fn(ParseNode $n) => $o->setLastDialerAttemptCdrId($n->getStringValue()),
            'lastDialerOutcome' => fn(ParseNode $n) => $o->setLastDialerOutcome($n->getEnumValue(Application_lastDialerOutcome::class)),
            'lastSectionKey' => fn(ParseNode $n) => $o->setLastSectionKey($n->getStringValue()),
            'leadId' => fn(ParseNode $n) => $o->setLeadId($n->getStringValue()),
            'nextStep' => fn(ParseNode $n) => $o->setNextStep($n->getObjectValue([ApplicationNextStep::class, 'createFromDiscriminatorValue'])),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'productId' => fn(ParseNode $n) => $o->setProductId($n->getStringValue()),
            'publicEditUnlockedAt' => fn(ParseNode $n) => $o->setPublicEditUnlockedAt($n->getObjectValue([Application_publicEditUnlockedAt::class, 'createFromDiscriminatorValue'])),
            'siteId' => fn(ParseNode $n) => $o->setSiteId($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getObjectValue([SubmissionSource::class, 'createFromDiscriminatorValue'])),
            'stageId' => fn(ParseNode $n) => $o->setStageId($n->getObjectValue([Stage::class, 'createFromDiscriminatorValue'])),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(Application_state::class)),
            'submittedAt' => fn(ParseNode $n) => $o->setSubmittedAt($n->getObjectValue([Application_submittedAt::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedBy' => fn(ParseNode $n) => $o->setUpdatedBy($n->getStringValue()),
        ];
    }

    /**
     * Gets the fieldSetId property value. FieldSet ID current at creation (audit; not used to render)
     * @return string|null
    */
    public function getFieldSetId(): ?string {
        return $this->fieldSetId;
    }

    /**
     * Gets the fieldSetIdFrozen property value. FieldSet ID frozen at first submit / carrier submission / explicit pin. Unset while the draft resolves the FieldSet dynamically.
     * @return string|null
    */
    public function getFieldSetIdFrozen(): ?string {
        return $this->fieldSetIdFrozen;
    }

    /**
     * Gets the id property value. Unique identifier
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastDialerAttemptAt property value. When the dialer last attempted this application
     * @return DateTime|null
    */
    public function getLastDialerAttemptAt(): ?DateTime {
        return $this->lastDialerAttemptAt;
    }

    /**
     * Gets the lastDialerAttemptBy property value. User who last attempted this application via dialer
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
     * @return Application_lastDialerOutcome|null
    */
    public function getLastDialerOutcome(): ?Application_lastDialerOutcome {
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
     * Gets the leadId property value. Reference to originating Lead
     * @return string|null
    */
    public function getLeadId(): ?string {
        return $this->leadId;
    }

    /**
     * Gets the nextStep property value. The nextStep property
     * @return ApplicationNextStep|null
    */
    public function getNextStep(): ?ApplicationNextStep {
        return $this->nextStep;
    }

    /**
     * Gets the organizationId property value. Organization ID (tenant boundary)
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the productId property value. Product ID
     * @return string|null
    */
    public function getProductId(): ?string {
        return $this->productId;
    }

    /**
     * Gets the publicEditUnlockedAt property value. When an admin reopened a submitted application for public editing. Null while the normal post-submission lock applies.
     * @return Application_publicEditUnlockedAt|null
    */
    public function getPublicEditUnlockedAt(): ?Application_publicEditUnlockedAt {
        return $this->publicEditUnlockedAt;
    }

    /**
     * Gets the siteId property value. Site used for public apply/resume URLs. Required on create at the service layer; optional in schema for migration.
     * @return string|null
    */
    public function getSiteId(): ?string {
        return $this->siteId;
    }

    /**
     * Gets the source property value. Source attribution (if not derived from lead)
     * @return SubmissionSource|null
    */
    public function getSource(): ?SubmissionSource {
        return $this->source;
    }

    /**
     * Gets the stageId property value. Stage for this application. Always populated with the full Stage object.
     * @return Stage|null
    */
    public function getStageId(): ?Stage {
        return $this->stageId;
    }

    /**
     * Gets the state property value. The state property
     * @return Application_state|null
    */
    public function getState(): ?Application_state {
        return $this->state;
    }

    /**
     * Gets the submittedAt property value. When the applicant first completed the public intake (complete=true). Null until then.
     * @return Application_submittedAt|null
    */
    public function getSubmittedAt(): ?Application_submittedAt {
        return $this->submittedAt;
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('address', $this->getAddress());
        $writer->writeObjectValue('answers', $this->getAnswers());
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
        $writer->writeDateTimeValue('expiresAt', $this->getExpiresAt());
        $writer->writeStringValue('fieldSetId', $this->getFieldSetId());
        $writer->writeStringValue('fieldSetIdFrozen', $this->getFieldSetIdFrozen());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('lastDialerAttemptAt', $this->getLastDialerAttemptAt());
        $writer->writeStringValue('lastDialerAttemptBy', $this->getLastDialerAttemptBy());
        $writer->writeStringValue('lastDialerAttemptCdrId', $this->getLastDialerAttemptCdrId());
        $writer->writeEnumValue('lastDialerOutcome', $this->getLastDialerOutcome());
        $writer->writeStringValue('lastSectionKey', $this->getLastSectionKey());
        $writer->writeStringValue('leadId', $this->getLeadId());
        $writer->writeObjectValue('nextStep', $this->getNextStep());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('productId', $this->getProductId());
        $writer->writeObjectValue('publicEditUnlockedAt', $this->getPublicEditUnlockedAt());
        $writer->writeStringValue('siteId', $this->getSiteId());
        $writer->writeObjectValue('source', $this->getSource());
        $writer->writeObjectValue('stageId', $this->getStageId());
        $writer->writeEnumValue('state', $this->getState());
        $writer->writeObjectValue('submittedAt', $this->getSubmittedAt());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('updatedBy', $this->getUpdatedBy());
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
     * Sets the address property value. Structured address from Google Places
     * @param ApplicationAddress|null $value Value to set for the address property.
    */
    public function setAddress(?ApplicationAddress $value): void {
        $this->address = $value;
    }

    /**
     * Sets the answers property value. Answers payload shaped according to FieldSet.sections and FieldSet.groups (plain JSON)
     * @param Application_answers|null $value Value to set for the answers property.
    */
    public function setAnswers(?Application_answers $value): void {
        $this->answers = $value;
    }

    /**
     * Sets the assignedUserId property value. Assigned user ID
     * @param string|null $value Value to set for the assignedUserId property.
    */
    public function setAssignedUserId(?string $value): void {
        $this->assignedUserId = $value;
    }

    /**
     * Sets the contact property value. The contact property
     * @param ApplicationContact|null $value Value to set for the contact property.
    */
    public function setContact(?ApplicationContact $value): void {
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
     * Sets the customerOrganizationId property value. Customer organization ID (denormalized pointer; resolved at creation when known and also reconciled during quote acceptance)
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
     * Sets the expiresAt property value. Application expiration date
     * @param DateTime|null $value Value to set for the expiresAt property.
    */
    public function setExpiresAt(?DateTime $value): void {
        $this->expiresAt = $value;
    }

    /**
     * Sets the fieldSetId property value. FieldSet ID current at creation (audit; not used to render)
     * @param string|null $value Value to set for the fieldSetId property.
    */
    public function setFieldSetId(?string $value): void {
        $this->fieldSetId = $value;
    }

    /**
     * Sets the fieldSetIdFrozen property value. FieldSet ID frozen at first submit / carrier submission / explicit pin. Unset while the draft resolves the FieldSet dynamically.
     * @param string|null $value Value to set for the fieldSetIdFrozen property.
    */
    public function setFieldSetIdFrozen(?string $value): void {
        $this->fieldSetIdFrozen = $value;
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastDialerAttemptAt property value. When the dialer last attempted this application
     * @param DateTime|null $value Value to set for the lastDialerAttemptAt property.
    */
    public function setLastDialerAttemptAt(?DateTime $value): void {
        $this->lastDialerAttemptAt = $value;
    }

    /**
     * Sets the lastDialerAttemptBy property value. User who last attempted this application via dialer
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
     * @param Application_lastDialerOutcome|null $value Value to set for the lastDialerOutcome property.
    */
    public function setLastDialerOutcome(?Application_lastDialerOutcome $value): void {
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
     * Sets the leadId property value. Reference to originating Lead
     * @param string|null $value Value to set for the leadId property.
    */
    public function setLeadId(?string $value): void {
        $this->leadId = $value;
    }

    /**
     * Sets the nextStep property value. The nextStep property
     * @param ApplicationNextStep|null $value Value to set for the nextStep property.
    */
    public function setNextStep(?ApplicationNextStep $value): void {
        $this->nextStep = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID (tenant boundary)
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the productId property value. Product ID
     * @param string|null $value Value to set for the productId property.
    */
    public function setProductId(?string $value): void {
        $this->productId = $value;
    }

    /**
     * Sets the publicEditUnlockedAt property value. When an admin reopened a submitted application for public editing. Null while the normal post-submission lock applies.
     * @param Application_publicEditUnlockedAt|null $value Value to set for the publicEditUnlockedAt property.
    */
    public function setPublicEditUnlockedAt(?Application_publicEditUnlockedAt $value): void {
        $this->publicEditUnlockedAt = $value;
    }

    /**
     * Sets the siteId property value. Site used for public apply/resume URLs. Required on create at the service layer; optional in schema for migration.
     * @param string|null $value Value to set for the siteId property.
    */
    public function setSiteId(?string $value): void {
        $this->siteId = $value;
    }

    /**
     * Sets the source property value. Source attribution (if not derived from lead)
     * @param SubmissionSource|null $value Value to set for the source property.
    */
    public function setSource(?SubmissionSource $value): void {
        $this->source = $value;
    }

    /**
     * Sets the stageId property value. Stage for this application. Always populated with the full Stage object.
     * @param Stage|null $value Value to set for the stageId property.
    */
    public function setStageId(?Stage $value): void {
        $this->stageId = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param Application_state|null $value Value to set for the state property.
    */
    public function setState(?Application_state $value): void {
        $this->state = $value;
    }

    /**
     * Sets the submittedAt property value. When the applicant first completed the public intake (complete=true). Null until then.
     * @param Application_submittedAt|null $value Value to set for the submittedAt property.
    */
    public function setSubmittedAt(?Application_submittedAt $value): void {
        $this->submittedAt = $value;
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

}
