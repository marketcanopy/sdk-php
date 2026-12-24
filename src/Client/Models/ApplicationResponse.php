<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ApplicationResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ApplicationResponse_address|null $address Structured address from Google Places
    */
    private ?ApplicationResponse_address $address = null;
    
    /**
     * @var ApplicationResponse_answers|null $answers Field-set-based answers (plain JSON)
    */
    private ?ApplicationResponse_answers $answers = null;
    
    /**
     * @var string|null $assignedUserId The assignedUserId property
    */
    private ?string $assignedUserId = null;
    
    /**
     * @var ApplicationResponse_contact|null $contact Applicant contact info
    */
    private ?ApplicationResponse_contact $contact = null;
    
    /**
     * @var string|null $contactId Canonical Contact ID (ADR-0089, required per KAN-23). Inline `contact` is still the read-source during the transition.
    */
    private ?string $contactId = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdByIp Request IP at create time (only when the viewer has audit.ips.get).
    */
    private ?string $createdByIp = null;
    
    /**
     * @var string|null $customerOrganizationId Customer organization ID (denormalized pointer). Resolved from the linked customer/contact at creation when available and reconciled again during quote acceptance.
    */
    private ?string $customerOrganizationId = null;
    
    /**
     * @var DateTime|null $expiresAt The expiresAt property
    */
    private ?DateTime $expiresAt = null;
    
    /**
     * @var string|null $fieldSetId FieldSet ID current at creation (audit only; not the render source — see ADR-0109). Present only when the referenced Product or its ProductTemplate defined a FieldSet at create time.
    */
    private ?string $fieldSetId = null;
    
    /**
     * @var string|null $fieldSetIdFrozen FieldSet ID frozen at first submit / carrier submission / explicit pin (ADR-0109). Unset while the draft resolves its FieldSet dynamically.
    */
    private ?string $fieldSetIdFrozen = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $lastSectionKey The lastSectionKey property
    */
    private ?string $lastSectionKey = null;
    
    /**
     * @var string|null $leadId The leadId property
    */
    private ?string $leadId = null;
    
    /**
     * @var ApplicationNextStep|null $nextStep Why an open application needs someone, and what to do. Absent when it is bought or closed, or the person is not scored. Sort by `nextStep` for who to contact first.
    */
    private ?ApplicationNextStep $nextStep = null;
    
    /**
     * @var string|null $organizationId The organizationId property
    */
    private ?string $organizationId = null;
    
    /**
     * @var PaymentPlanSummary|null $paymentPlan Summary of the most recent PaymentPlan for this application (latest by createdAt). Present only when at least one PaymentPlan exists. Use the `subscription` subdoc to detect renewal subscriptions and render subscription badges.
    */
    private ?PaymentPlanSummary $paymentPlan = null;
    
    /**
     * @var InsuranceProduct|null $product Populated Product (present only when requested via ?populate=productId)
    */
    private ?InsuranceProduct $product = null;
    
    /**
     * @var string|null $productId The productId property
    */
    private ?string $productId = null;
    
    /**
     * @var DateTime|null $publicEditUnlockedAt ISO 8601 timestamp of an admin unlock that reopens a submitted application for public editing. Null while the normal post-submission lock applies.
    */
    private ?DateTime $publicEditUnlockedAt = null;
    
    /**
     * @var SiteResponse|null $site Populated Site (present only when requested via ?populate=siteId on GET by id)
    */
    private ?SiteResponse $site = null;
    
    /**
     * @var string|null $siteId Site used for public apply / resume URLs (from request, lead, or org default).
    */
    private ?string $siteId = null;
    
    /**
     * @var ApplicationResponse_source|null $source Source attribution (if not derived from lead)
    */
    private ?ApplicationResponse_source $source = null;
    
    /**
     * @var Stage|null $stageId Stage for this application. Always populated with the full Stage object.
    */
    private ?Stage $stageId = null;
    
    /**
     * @var ApplicationResponse_state|null $state The state property
    */
    private ?ApplicationResponse_state $state = null;
    
    /**
     * @var DateTime|null $submittedAt ISO 8601 timestamp when the applicant first completed the public intake (complete=true). Null until then.
    */
    private ?DateTime $submittedAt = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedByIp Request IP at last update (only when the viewer has audit.ips.get).
    */
    private ?string $updatedByIp = null;
    
    /**
     * Instantiates a new ApplicationResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ApplicationResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ApplicationResponse {
        return new ApplicationResponse();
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
     * @return ApplicationResponse_address|null
    */
    public function getAddress(): ?ApplicationResponse_address {
        return $this->address;
    }

    /**
     * Gets the answers property value. Field-set-based answers (plain JSON)
     * @return ApplicationResponse_answers|null
    */
    public function getAnswers(): ?ApplicationResponse_answers {
        return $this->answers;
    }

    /**
     * Gets the assignedUserId property value. The assignedUserId property
     * @return string|null
    */
    public function getAssignedUserId(): ?string {
        return $this->assignedUserId;
    }

    /**
     * Gets the contact property value. Applicant contact info
     * @return ApplicationResponse_contact|null
    */
    public function getContact(): ?ApplicationResponse_contact {
        return $this->contact;
    }

    /**
     * Gets the contactId property value. Canonical Contact ID (ADR-0089, required per KAN-23). Inline `contact` is still the read-source during the transition.
     * @return string|null
    */
    public function getContactId(): ?string {
        return $this->contactId;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdByIp property value. Request IP at create time (only when the viewer has audit.ips.get).
     * @return string|null
    */
    public function getCreatedByIp(): ?string {
        return $this->createdByIp;
    }

    /**
     * Gets the customerOrganizationId property value. Customer organization ID (denormalized pointer). Resolved from the linked customer/contact at creation when available and reconciled again during quote acceptance.
     * @return string|null
    */
    public function getCustomerOrganizationId(): ?string {
        return $this->customerOrganizationId;
    }

    /**
     * Gets the expiresAt property value. The expiresAt property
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
            'address' => fn(ParseNode $n) => $o->setAddress($n->getObjectValue([ApplicationResponse_address::class, 'createFromDiscriminatorValue'])),
            'answers' => fn(ParseNode $n) => $o->setAnswers($n->getObjectValue([ApplicationResponse_answers::class, 'createFromDiscriminatorValue'])),
            'assignedUserId' => fn(ParseNode $n) => $o->setAssignedUserId($n->getStringValue()),
            'contact' => fn(ParseNode $n) => $o->setContact($n->getObjectValue([ApplicationResponse_contact::class, 'createFromDiscriminatorValue'])),
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdByIp' => fn(ParseNode $n) => $o->setCreatedByIp($n->getStringValue()),
            'customerOrganizationId' => fn(ParseNode $n) => $o->setCustomerOrganizationId($n->getStringValue()),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getDateTimeValue()),
            'fieldSetId' => fn(ParseNode $n) => $o->setFieldSetId($n->getStringValue()),
            'fieldSetIdFrozen' => fn(ParseNode $n) => $o->setFieldSetIdFrozen($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastSectionKey' => fn(ParseNode $n) => $o->setLastSectionKey($n->getStringValue()),
            'leadId' => fn(ParseNode $n) => $o->setLeadId($n->getStringValue()),
            'nextStep' => fn(ParseNode $n) => $o->setNextStep($n->getObjectValue([ApplicationNextStep::class, 'createFromDiscriminatorValue'])),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'paymentPlan' => fn(ParseNode $n) => $o->setPaymentPlan($n->getObjectValue([PaymentPlanSummary::class, 'createFromDiscriminatorValue'])),
            'product' => fn(ParseNode $n) => $o->setProduct($n->getObjectValue([InsuranceProduct::class, 'createFromDiscriminatorValue'])),
            'productId' => fn(ParseNode $n) => $o->setProductId($n->getStringValue()),
            'publicEditUnlockedAt' => fn(ParseNode $n) => $o->setPublicEditUnlockedAt($n->getDateTimeValue()),
            'site' => fn(ParseNode $n) => $o->setSite($n->getObjectValue([SiteResponse::class, 'createFromDiscriminatorValue'])),
            'siteId' => fn(ParseNode $n) => $o->setSiteId($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getObjectValue([ApplicationResponse_source::class, 'createFromDiscriminatorValue'])),
            'stageId' => fn(ParseNode $n) => $o->setStageId($n->getObjectValue([Stage::class, 'createFromDiscriminatorValue'])),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(ApplicationResponse_state::class)),
            'submittedAt' => fn(ParseNode $n) => $o->setSubmittedAt($n->getDateTimeValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedByIp' => fn(ParseNode $n) => $o->setUpdatedByIp($n->getStringValue()),
        ];
    }

    /**
     * Gets the fieldSetId property value. FieldSet ID current at creation (audit only; not the render source — see ADR-0109). Present only when the referenced Product or its ProductTemplate defined a FieldSet at create time.
     * @return string|null
    */
    public function getFieldSetId(): ?string {
        return $this->fieldSetId;
    }

    /**
     * Gets the fieldSetIdFrozen property value. FieldSet ID frozen at first submit / carrier submission / explicit pin (ADR-0109). Unset while the draft resolves its FieldSet dynamically.
     * @return string|null
    */
    public function getFieldSetIdFrozen(): ?string {
        return $this->fieldSetIdFrozen;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastSectionKey property value. The lastSectionKey property
     * @return string|null
    */
    public function getLastSectionKey(): ?string {
        return $this->lastSectionKey;
    }

    /**
     * Gets the leadId property value. The leadId property
     * @return string|null
    */
    public function getLeadId(): ?string {
        return $this->leadId;
    }

    /**
     * Gets the nextStep property value. Why an open application needs someone, and what to do. Absent when it is bought or closed, or the person is not scored. Sort by `nextStep` for who to contact first.
     * @return ApplicationNextStep|null
    */
    public function getNextStep(): ?ApplicationNextStep {
        return $this->nextStep;
    }

    /**
     * Gets the organizationId property value. The organizationId property
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the paymentPlan property value. Summary of the most recent PaymentPlan for this application (latest by createdAt). Present only when at least one PaymentPlan exists. Use the `subscription` subdoc to detect renewal subscriptions and render subscription badges.
     * @return PaymentPlanSummary|null
    */
    public function getPaymentPlan(): ?PaymentPlanSummary {
        return $this->paymentPlan;
    }

    /**
     * Gets the product property value. Populated Product (present only when requested via ?populate=productId)
     * @return InsuranceProduct|null
    */
    public function getProduct(): ?InsuranceProduct {
        return $this->product;
    }

    /**
     * Gets the productId property value. The productId property
     * @return string|null
    */
    public function getProductId(): ?string {
        return $this->productId;
    }

    /**
     * Gets the publicEditUnlockedAt property value. ISO 8601 timestamp of an admin unlock that reopens a submitted application for public editing. Null while the normal post-submission lock applies.
     * @return DateTime|null
    */
    public function getPublicEditUnlockedAt(): ?DateTime {
        return $this->publicEditUnlockedAt;
    }

    /**
     * Gets the site property value. Populated Site (present only when requested via ?populate=siteId on GET by id)
     * @return SiteResponse|null
    */
    public function getSite(): ?SiteResponse {
        return $this->site;
    }

    /**
     * Gets the siteId property value. Site used for public apply / resume URLs (from request, lead, or org default).
     * @return string|null
    */
    public function getSiteId(): ?string {
        return $this->siteId;
    }

    /**
     * Gets the source property value. Source attribution (if not derived from lead)
     * @return ApplicationResponse_source|null
    */
    public function getSource(): ?ApplicationResponse_source {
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
     * @return ApplicationResponse_state|null
    */
    public function getState(): ?ApplicationResponse_state {
        return $this->state;
    }

    /**
     * Gets the submittedAt property value. ISO 8601 timestamp when the applicant first completed the public intake (complete=true). Null until then.
     * @return DateTime|null
    */
    public function getSubmittedAt(): ?DateTime {
        return $this->submittedAt;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the updatedByIp property value. Request IP at last update (only when the viewer has audit.ips.get).
     * @return string|null
    */
    public function getUpdatedByIp(): ?string {
        return $this->updatedByIp;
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
        $writer->writeStringValue('createdByIp', $this->getCreatedByIp());
        $writer->writeStringValue('customerOrganizationId', $this->getCustomerOrganizationId());
        $writer->writeDateTimeValue('expiresAt', $this->getExpiresAt());
        $writer->writeStringValue('fieldSetId', $this->getFieldSetId());
        $writer->writeStringValue('fieldSetIdFrozen', $this->getFieldSetIdFrozen());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('lastSectionKey', $this->getLastSectionKey());
        $writer->writeStringValue('leadId', $this->getLeadId());
        $writer->writeObjectValue('nextStep', $this->getNextStep());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeObjectValue('paymentPlan', $this->getPaymentPlan());
        $writer->writeObjectValue('product', $this->getProduct());
        $writer->writeStringValue('productId', $this->getProductId());
        $writer->writeDateTimeValue('publicEditUnlockedAt', $this->getPublicEditUnlockedAt());
        $writer->writeObjectValue('site', $this->getSite());
        $writer->writeStringValue('siteId', $this->getSiteId());
        $writer->writeObjectValue('source', $this->getSource());
        $writer->writeObjectValue('stageId', $this->getStageId());
        $writer->writeEnumValue('state', $this->getState());
        $writer->writeDateTimeValue('submittedAt', $this->getSubmittedAt());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('updatedByIp', $this->getUpdatedByIp());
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
     * @param ApplicationResponse_address|null $value Value to set for the address property.
    */
    public function setAddress(?ApplicationResponse_address $value): void {
        $this->address = $value;
    }

    /**
     * Sets the answers property value. Field-set-based answers (plain JSON)
     * @param ApplicationResponse_answers|null $value Value to set for the answers property.
    */
    public function setAnswers(?ApplicationResponse_answers $value): void {
        $this->answers = $value;
    }

    /**
     * Sets the assignedUserId property value. The assignedUserId property
     * @param string|null $value Value to set for the assignedUserId property.
    */
    public function setAssignedUserId(?string $value): void {
        $this->assignedUserId = $value;
    }

    /**
     * Sets the contact property value. Applicant contact info
     * @param ApplicationResponse_contact|null $value Value to set for the contact property.
    */
    public function setContact(?ApplicationResponse_contact $value): void {
        $this->contact = $value;
    }

    /**
     * Sets the contactId property value. Canonical Contact ID (ADR-0089, required per KAN-23). Inline `contact` is still the read-source during the transition.
     * @param string|null $value Value to set for the contactId property.
    */
    public function setContactId(?string $value): void {
        $this->contactId = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdByIp property value. Request IP at create time (only when the viewer has audit.ips.get).
     * @param string|null $value Value to set for the createdByIp property.
    */
    public function setCreatedByIp(?string $value): void {
        $this->createdByIp = $value;
    }

    /**
     * Sets the customerOrganizationId property value. Customer organization ID (denormalized pointer). Resolved from the linked customer/contact at creation when available and reconciled again during quote acceptance.
     * @param string|null $value Value to set for the customerOrganizationId property.
    */
    public function setCustomerOrganizationId(?string $value): void {
        $this->customerOrganizationId = $value;
    }

    /**
     * Sets the expiresAt property value. The expiresAt property
     * @param DateTime|null $value Value to set for the expiresAt property.
    */
    public function setExpiresAt(?DateTime $value): void {
        $this->expiresAt = $value;
    }

    /**
     * Sets the fieldSetId property value. FieldSet ID current at creation (audit only; not the render source — see ADR-0109). Present only when the referenced Product or its ProductTemplate defined a FieldSet at create time.
     * @param string|null $value Value to set for the fieldSetId property.
    */
    public function setFieldSetId(?string $value): void {
        $this->fieldSetId = $value;
    }

    /**
     * Sets the fieldSetIdFrozen property value. FieldSet ID frozen at first submit / carrier submission / explicit pin (ADR-0109). Unset while the draft resolves its FieldSet dynamically.
     * @param string|null $value Value to set for the fieldSetIdFrozen property.
    */
    public function setFieldSetIdFrozen(?string $value): void {
        $this->fieldSetIdFrozen = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastSectionKey property value. The lastSectionKey property
     * @param string|null $value Value to set for the lastSectionKey property.
    */
    public function setLastSectionKey(?string $value): void {
        $this->lastSectionKey = $value;
    }

    /**
     * Sets the leadId property value. The leadId property
     * @param string|null $value Value to set for the leadId property.
    */
    public function setLeadId(?string $value): void {
        $this->leadId = $value;
    }

    /**
     * Sets the nextStep property value. Why an open application needs someone, and what to do. Absent when it is bought or closed, or the person is not scored. Sort by `nextStep` for who to contact first.
     * @param ApplicationNextStep|null $value Value to set for the nextStep property.
    */
    public function setNextStep(?ApplicationNextStep $value): void {
        $this->nextStep = $value;
    }

    /**
     * Sets the organizationId property value. The organizationId property
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the paymentPlan property value. Summary of the most recent PaymentPlan for this application (latest by createdAt). Present only when at least one PaymentPlan exists. Use the `subscription` subdoc to detect renewal subscriptions and render subscription badges.
     * @param PaymentPlanSummary|null $value Value to set for the paymentPlan property.
    */
    public function setPaymentPlan(?PaymentPlanSummary $value): void {
        $this->paymentPlan = $value;
    }

    /**
     * Sets the product property value. Populated Product (present only when requested via ?populate=productId)
     * @param InsuranceProduct|null $value Value to set for the product property.
    */
    public function setProduct(?InsuranceProduct $value): void {
        $this->product = $value;
    }

    /**
     * Sets the productId property value. The productId property
     * @param string|null $value Value to set for the productId property.
    */
    public function setProductId(?string $value): void {
        $this->productId = $value;
    }

    /**
     * Sets the publicEditUnlockedAt property value. ISO 8601 timestamp of an admin unlock that reopens a submitted application for public editing. Null while the normal post-submission lock applies.
     * @param DateTime|null $value Value to set for the publicEditUnlockedAt property.
    */
    public function setPublicEditUnlockedAt(?DateTime $value): void {
        $this->publicEditUnlockedAt = $value;
    }

    /**
     * Sets the site property value. Populated Site (present only when requested via ?populate=siteId on GET by id)
     * @param SiteResponse|null $value Value to set for the site property.
    */
    public function setSite(?SiteResponse $value): void {
        $this->site = $value;
    }

    /**
     * Sets the siteId property value. Site used for public apply / resume URLs (from request, lead, or org default).
     * @param string|null $value Value to set for the siteId property.
    */
    public function setSiteId(?string $value): void {
        $this->siteId = $value;
    }

    /**
     * Sets the source property value. Source attribution (if not derived from lead)
     * @param ApplicationResponse_source|null $value Value to set for the source property.
    */
    public function setSource(?ApplicationResponse_source $value): void {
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
     * @param ApplicationResponse_state|null $value Value to set for the state property.
    */
    public function setState(?ApplicationResponse_state $value): void {
        $this->state = $value;
    }

    /**
     * Sets the submittedAt property value. ISO 8601 timestamp when the applicant first completed the public intake (complete=true). Null until then.
     * @param DateTime|null $value Value to set for the submittedAt property.
    */
    public function setSubmittedAt(?DateTime $value): void {
        $this->submittedAt = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the updatedByIp property value. Request IP at last update (only when the viewer has audit.ips.get).
     * @param string|null $value Value to set for the updatedByIp property.
    */
    public function setUpdatedByIp(?string $value): void {
        $this->updatedByIp = $value;
    }

}
