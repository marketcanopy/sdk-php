<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Quote implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var Quote_applicationId|null $applicationId Reference to an Application. When populated (via `populate=applicationId`), contains the full Application object including its populated stage.
    */
    private ?Quote_applicationId $applicationId = null;
    
    /**
     * @var bool|null $autoRenewOptIn Indicates whether the customer opted into auto-renewal at checkout. When true, the platform saves the card via Stripe `setup_future_usage = off_session` so renewal charges can run off-session against embedded policy renewal state.
    */
    private ?bool $autoRenewOptIn = null;
    
    /**
     * @var Quote_carrierAppointmentId|null $carrierAppointmentId Carrier appointment reference. When populated (e.g. policy ?populate=quoteId or quotes list ?populate=carrierAppointmentId), this field is the full CarrierAppointment; otherwise the id serializes as a string.
    */
    private ?Quote_carrierAppointmentId $carrierAppointmentId = null;
    
    /**
     * @var ObjectId|null $carrierBrowserQuoteOperationId ADR 0390 decision 5: the carrier browser quote operation that obtained this quote from the carrier portal. Absent for every other quote, so a workflow condition can tell browser quotes apart.
    */
    private ?ObjectId $carrierBrowserQuoteOperationId = null;
    
    /**
     * @var QuoteCarrierException|null $carrierException Provider-side quote exception currently attached to this quote (carrierStatus `exception_pending` until the provider approves it)
    */
    private ?QuoteCarrierException $carrierException = null;
    
    /**
     * @var float|null $carrierHttpStatus HTTP status code returned by the carrier quote API
    */
    private ?float $carrierHttpStatus = null;
    
    /**
     * @var Quote_carrierRequest|null $carrierRequest Outbound carrier request payload for debugging and inspection (credentials are never stored)
    */
    private ?Quote_carrierRequest $carrierRequest = null;
    
    /**
     * @var Quote_carrierResponse|null $carrierResponse Carrier API response for debugging and inspection (API docs may differ from actual response shape)
    */
    private ?Quote_carrierResponse $carrierResponse = null;
    
    /**
     * @var string|null $carrierStatus Carrier-reported status for this quote response (for example approved, referred, validation_error, declined)
    */
    private ?string $carrierStatus = null;
    
    /**
     * @var DateTime|null $createdAt Creation timestamp
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdBy User who created this record
    */
    private ?string $createdBy = null;
    
    /**
     * @var string|null $customerOrganizationId Customer organization ID (denormalized pointer; populated at acceptQuote)
    */
    private ?string $customerOrganizationId = null;
    
    /**
     * @var DateTime|null $declinedAt When this quote transitioned to the declined status
    */
    private ?DateTime $declinedAt = null;
    
    /**
     * @var string|null $declineReason Carrier decline or error reason captured for debugging
    */
    private ?string $declineReason = null;
    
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
     * @var DateTime|null $effectiveDate Policy effective date
    */
    private ?DateTime $effectiveDate = null;
    
    /**
     * @var DateTime|null $expirationDate Policy expiration date
    */
    private ?DateTime $expirationDate = null;
    
    /**
     * @var string|null $externalQuoteId Carrier's external quote reference
    */
    private ?string $externalQuoteId = null;
    
    /**
     * @var Quote_followUpOptOutAt|null $followUpOptOutAt When the customer opted out of follow-up communications
    */
    private ?Quote_followUpOptOutAt $followUpOptOutAt = null;
    
    /**
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var string|null $organizationId Organization ID (tenant boundary)
    */
    private ?string $organizationId = null;
    
    /**
     * @var ObjectId|null $parentQuoteId Predecessor Quote in a renewal chain. Set on quotes generated by the renewal engine; null on first-cycle quotes.
    */
    private ?ObjectId $parentQuoteId = null;
    
    /**
     * @var string|null $policyId Policy ID (set when bound)
    */
    private ?string $policyId = null;
    
    /**
     * @var Quote_productId|null $productId Reference to a Product. When populated (via `populate=productId`), contains the full Product object.
    */
    private ?Quote_productId $productId = null;
    
    /**
     * @var string|null $quoteNumber Quote number (human-friendly identifier)
    */
    private ?string $quoteNumber = null;
    
    /**
     * @var DateTime|null $respondedAt When carrier responded
    */
    private ?DateTime $respondedAt = null;
    
    /**
     * @var string|null $selectedFulfillmentOptionId Customer-selected fulfillment option id (the FulfillmentOption subdocument _id, as a string) resolved from the product fulfillment profile; null until selected or when no profile applies.
    */
    private ?string $selectedFulfillmentOptionId = null;
    
    /**
     * @var string|null $selectedTerm Selected term name (must match one termOptions.name); null until selected
    */
    private ?string $selectedTerm = null;
    
    /**
     * @var Quote_sentAt|null $sentAt When the quote was first delivered to the customer
    */
    private ?Quote_sentAt $sentAt = null;
    
    /**
     * @var QuoteStatus|null $status Quote workflow status
    */
    private ?QuoteStatus $status = null;
    
    /**
     * @var Quote_submissionId|null $submissionId Reference to a Submission. When populated (via `populate=submissionId`), contains the full Submission object.
    */
    private ?Quote_submissionId $submissionId = null;
    
    /**
     * @var DateTime|null $submittedAt When quote was submitted to carrier
    */
    private ?DateTime $submittedAt = null;
    
    /**
     * @var DateTime|null $supersededAt When this quote was superseded by a newer quote
    */
    private ?DateTime $supersededAt = null;
    
    /**
     * @var array<QuoteTermOption>|null $termOptions All available term/pricing options returned or configured for this quote
    */
    private ?array $termOptions = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * @var DateTime|null $validUntil Quote expiration date
    */
    private ?DateTime $validUntil = null;
    
    /**
     * @var DateTime|null $voidedAt When this quote was voided by an admin
    */
    private ?DateTime $voidedAt = null;
    
    /**
     * @var string|null $voidedBy User who voided this quote
    */
    private ?string $voidedBy = null;
    
    /**
     * @var string|null $voidReason Optional admin-provided reason for voiding the quote
    */
    private ?string $voidReason = null;
    
    /**
     * Instantiates a new Quote and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setAutoRenewOptIn(false);
        $this->setDeleted(false);
        $this->setStatus(new QuoteStatus('pending'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Quote
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Quote {
        return new Quote();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the applicationId property value. Reference to an Application. When populated (via `populate=applicationId`), contains the full Application object including its populated stage.
     * @return Quote_applicationId|null
    */
    public function getApplicationId(): ?Quote_applicationId {
        return $this->applicationId;
    }

    /**
     * Gets the autoRenewOptIn property value. Indicates whether the customer opted into auto-renewal at checkout. When true, the platform saves the card via Stripe `setup_future_usage = off_session` so renewal charges can run off-session against embedded policy renewal state.
     * @return bool|null
    */
    public function getAutoRenewOptIn(): ?bool {
        return $this->autoRenewOptIn;
    }

    /**
     * Gets the carrierAppointmentId property value. Carrier appointment reference. When populated (e.g. policy ?populate=quoteId or quotes list ?populate=carrierAppointmentId), this field is the full CarrierAppointment; otherwise the id serializes as a string.
     * @return Quote_carrierAppointmentId|null
    */
    public function getCarrierAppointmentId(): ?Quote_carrierAppointmentId {
        return $this->carrierAppointmentId;
    }

    /**
     * Gets the carrierBrowserQuoteOperationId property value. ADR 0390 decision 5: the carrier browser quote operation that obtained this quote from the carrier portal. Absent for every other quote, so a workflow condition can tell browser quotes apart.
     * @return ObjectId|null
    */
    public function getCarrierBrowserQuoteOperationId(): ?ObjectId {
        return $this->carrierBrowserQuoteOperationId;
    }

    /**
     * Gets the carrierException property value. Provider-side quote exception currently attached to this quote (carrierStatus `exception_pending` until the provider approves it)
     * @return QuoteCarrierException|null
    */
    public function getCarrierException(): ?QuoteCarrierException {
        return $this->carrierException;
    }

    /**
     * Gets the carrierHttpStatus property value. HTTP status code returned by the carrier quote API
     * @return float|null
    */
    public function getCarrierHttpStatus(): ?float {
        return $this->carrierHttpStatus;
    }

    /**
     * Gets the carrierRequest property value. Outbound carrier request payload for debugging and inspection (credentials are never stored)
     * @return Quote_carrierRequest|null
    */
    public function getCarrierRequest(): ?Quote_carrierRequest {
        return $this->carrierRequest;
    }

    /**
     * Gets the carrierResponse property value. Carrier API response for debugging and inspection (API docs may differ from actual response shape)
     * @return Quote_carrierResponse|null
    */
    public function getCarrierResponse(): ?Quote_carrierResponse {
        return $this->carrierResponse;
    }

    /**
     * Gets the carrierStatus property value. Carrier-reported status for this quote response (for example approved, referred, validation_error, declined)
     * @return string|null
    */
    public function getCarrierStatus(): ?string {
        return $this->carrierStatus;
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
     * Gets the customerOrganizationId property value. Customer organization ID (denormalized pointer; populated at acceptQuote)
     * @return string|null
    */
    public function getCustomerOrganizationId(): ?string {
        return $this->customerOrganizationId;
    }

    /**
     * Gets the declinedAt property value. When this quote transitioned to the declined status
     * @return DateTime|null
    */
    public function getDeclinedAt(): ?DateTime {
        return $this->declinedAt;
    }

    /**
     * Gets the declineReason property value. Carrier decline or error reason captured for debugging
     * @return string|null
    */
    public function getDeclineReason(): ?string {
        return $this->declineReason;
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
     * Gets the effectiveDate property value. Policy effective date
     * @return DateTime|null
    */
    public function getEffectiveDate(): ?DateTime {
        return $this->effectiveDate;
    }

    /**
     * Gets the expirationDate property value. Policy expiration date
     * @return DateTime|null
    */
    public function getExpirationDate(): ?DateTime {
        return $this->expirationDate;
    }

    /**
     * Gets the externalQuoteId property value. Carrier's external quote reference
     * @return string|null
    */
    public function getExternalQuoteId(): ?string {
        return $this->externalQuoteId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'applicationId' => fn(ParseNode $n) => $o->setApplicationId($n->getObjectValue([Quote_applicationId::class, 'createFromDiscriminatorValue'])),
            'autoRenewOptIn' => fn(ParseNode $n) => $o->setAutoRenewOptIn($n->getBooleanValue()),
            'carrierAppointmentId' => fn(ParseNode $n) => $o->setCarrierAppointmentId($n->getObjectValue([Quote_carrierAppointmentId::class, 'createFromDiscriminatorValue'])),
            'carrierBrowserQuoteOperationId' => fn(ParseNode $n) => $o->setCarrierBrowserQuoteOperationId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'carrierException' => fn(ParseNode $n) => $o->setCarrierException($n->getObjectValue([QuoteCarrierException::class, 'createFromDiscriminatorValue'])),
            'carrierHttpStatus' => fn(ParseNode $n) => $o->setCarrierHttpStatus($n->getFloatValue()),
            'carrierRequest' => fn(ParseNode $n) => $o->setCarrierRequest($n->getObjectValue([Quote_carrierRequest::class, 'createFromDiscriminatorValue'])),
            'carrierResponse' => fn(ParseNode $n) => $o->setCarrierResponse($n->getObjectValue([Quote_carrierResponse::class, 'createFromDiscriminatorValue'])),
            'carrierStatus' => fn(ParseNode $n) => $o->setCarrierStatus($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'customerOrganizationId' => fn(ParseNode $n) => $o->setCustomerOrganizationId($n->getStringValue()),
            'declinedAt' => fn(ParseNode $n) => $o->setDeclinedAt($n->getDateTimeValue()),
            'declineReason' => fn(ParseNode $n) => $o->setDeclineReason($n->getStringValue()),
            'deleted' => fn(ParseNode $n) => $o->setDeleted($n->getBooleanValue()),
            'deletedAt' => fn(ParseNode $n) => $o->setDeletedAt($n->getDateTimeValue()),
            'deletedBy' => fn(ParseNode $n) => $o->setDeletedBy($n->getStringValue()),
            'effectiveDate' => fn(ParseNode $n) => $o->setEffectiveDate($n->getDateTimeValue()),
            'expirationDate' => fn(ParseNode $n) => $o->setExpirationDate($n->getDateTimeValue()),
            'externalQuoteId' => fn(ParseNode $n) => $o->setExternalQuoteId($n->getStringValue()),
            'followUpOptOutAt' => fn(ParseNode $n) => $o->setFollowUpOptOutAt($n->getObjectValue([Quote_followUpOptOutAt::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'parentQuoteId' => fn(ParseNode $n) => $o->setParentQuoteId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'policyId' => fn(ParseNode $n) => $o->setPolicyId($n->getStringValue()),
            'productId' => fn(ParseNode $n) => $o->setProductId($n->getObjectValue([Quote_productId::class, 'createFromDiscriminatorValue'])),
            'quoteNumber' => fn(ParseNode $n) => $o->setQuoteNumber($n->getStringValue()),
            'respondedAt' => fn(ParseNode $n) => $o->setRespondedAt($n->getDateTimeValue()),
            'selectedFulfillmentOptionId' => fn(ParseNode $n) => $o->setSelectedFulfillmentOptionId($n->getStringValue()),
            'selectedTerm' => fn(ParseNode $n) => $o->setSelectedTerm($n->getStringValue()),
            'sentAt' => fn(ParseNode $n) => $o->setSentAt($n->getObjectValue([Quote_sentAt::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(QuoteStatus::class)),
            'submissionId' => fn(ParseNode $n) => $o->setSubmissionId($n->getObjectValue([Quote_submissionId::class, 'createFromDiscriminatorValue'])),
            'submittedAt' => fn(ParseNode $n) => $o->setSubmittedAt($n->getDateTimeValue()),
            'supersededAt' => fn(ParseNode $n) => $o->setSupersededAt($n->getDateTimeValue()),
            'termOptions' => fn(ParseNode $n) => $o->setTermOptions($n->getCollectionOfObjectValues([QuoteTermOption::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedBy' => fn(ParseNode $n) => $o->setUpdatedBy($n->getStringValue()),
            'validUntil' => fn(ParseNode $n) => $o->setValidUntil($n->getDateTimeValue()),
            'voidedAt' => fn(ParseNode $n) => $o->setVoidedAt($n->getDateTimeValue()),
            'voidedBy' => fn(ParseNode $n) => $o->setVoidedBy($n->getStringValue()),
            'voidReason' => fn(ParseNode $n) => $o->setVoidReason($n->getStringValue()),
        ];
    }

    /**
     * Gets the followUpOptOutAt property value. When the customer opted out of follow-up communications
     * @return Quote_followUpOptOutAt|null
    */
    public function getFollowUpOptOutAt(): ?Quote_followUpOptOutAt {
        return $this->followUpOptOutAt;
    }

    /**
     * Gets the id property value. Unique identifier
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the organizationId property value. Organization ID (tenant boundary)
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the parentQuoteId property value. Predecessor Quote in a renewal chain. Set on quotes generated by the renewal engine; null on first-cycle quotes.
     * @return ObjectId|null
    */
    public function getParentQuoteId(): ?ObjectId {
        return $this->parentQuoteId;
    }

    /**
     * Gets the policyId property value. Policy ID (set when bound)
     * @return string|null
    */
    public function getPolicyId(): ?string {
        return $this->policyId;
    }

    /**
     * Gets the productId property value. Reference to a Product. When populated (via `populate=productId`), contains the full Product object.
     * @return Quote_productId|null
    */
    public function getProductId(): ?Quote_productId {
        return $this->productId;
    }

    /**
     * Gets the quoteNumber property value. Quote number (human-friendly identifier)
     * @return string|null
    */
    public function getQuoteNumber(): ?string {
        return $this->quoteNumber;
    }

    /**
     * Gets the respondedAt property value. When carrier responded
     * @return DateTime|null
    */
    public function getRespondedAt(): ?DateTime {
        return $this->respondedAt;
    }

    /**
     * Gets the selectedFulfillmentOptionId property value. Customer-selected fulfillment option id (the FulfillmentOption subdocument _id, as a string) resolved from the product fulfillment profile; null until selected or when no profile applies.
     * @return string|null
    */
    public function getSelectedFulfillmentOptionId(): ?string {
        return $this->selectedFulfillmentOptionId;
    }

    /**
     * Gets the selectedTerm property value. Selected term name (must match one termOptions.name); null until selected
     * @return string|null
    */
    public function getSelectedTerm(): ?string {
        return $this->selectedTerm;
    }

    /**
     * Gets the sentAt property value. When the quote was first delivered to the customer
     * @return Quote_sentAt|null
    */
    public function getSentAt(): ?Quote_sentAt {
        return $this->sentAt;
    }

    /**
     * Gets the status property value. Quote workflow status
     * @return QuoteStatus|null
    */
    public function getStatus(): ?QuoteStatus {
        return $this->status;
    }

    /**
     * Gets the submissionId property value. Reference to a Submission. When populated (via `populate=submissionId`), contains the full Submission object.
     * @return Quote_submissionId|null
    */
    public function getSubmissionId(): ?Quote_submissionId {
        return $this->submissionId;
    }

    /**
     * Gets the submittedAt property value. When quote was submitted to carrier
     * @return DateTime|null
    */
    public function getSubmittedAt(): ?DateTime {
        return $this->submittedAt;
    }

    /**
     * Gets the supersededAt property value. When this quote was superseded by a newer quote
     * @return DateTime|null
    */
    public function getSupersededAt(): ?DateTime {
        return $this->supersededAt;
    }

    /**
     * Gets the termOptions property value. All available term/pricing options returned or configured for this quote
     * @return array<QuoteTermOption>|null
    */
    public function getTermOptions(): ?array {
        return $this->termOptions;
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
     * Gets the validUntil property value. Quote expiration date
     * @return DateTime|null
    */
    public function getValidUntil(): ?DateTime {
        return $this->validUntil;
    }

    /**
     * Gets the voidedAt property value. When this quote was voided by an admin
     * @return DateTime|null
    */
    public function getVoidedAt(): ?DateTime {
        return $this->voidedAt;
    }

    /**
     * Gets the voidedBy property value. User who voided this quote
     * @return string|null
    */
    public function getVoidedBy(): ?string {
        return $this->voidedBy;
    }

    /**
     * Gets the voidReason property value. Optional admin-provided reason for voiding the quote
     * @return string|null
    */
    public function getVoidReason(): ?string {
        return $this->voidReason;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('applicationId', $this->getApplicationId());
        $writer->writeBooleanValue('autoRenewOptIn', $this->getAutoRenewOptIn());
        $writer->writeObjectValue('carrierAppointmentId', $this->getCarrierAppointmentId());
        $writer->writeObjectValue('carrierBrowserQuoteOperationId', $this->getCarrierBrowserQuoteOperationId());
        $writer->writeObjectValue('carrierException', $this->getCarrierException());
        $writer->writeFloatValue('carrierHttpStatus', $this->getCarrierHttpStatus());
        $writer->writeObjectValue('carrierRequest', $this->getCarrierRequest());
        $writer->writeObjectValue('carrierResponse', $this->getCarrierResponse());
        $writer->writeStringValue('carrierStatus', $this->getCarrierStatus());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('customerOrganizationId', $this->getCustomerOrganizationId());
        $writer->writeDateTimeValue('declinedAt', $this->getDeclinedAt());
        $writer->writeStringValue('declineReason', $this->getDeclineReason());
        $writer->writeBooleanValue('deleted', $this->getDeleted());
        $writer->writeDateTimeValue('deletedAt', $this->getDeletedAt());
        $writer->writeStringValue('deletedBy', $this->getDeletedBy());
        $writer->writeDateTimeValue('effectiveDate', $this->getEffectiveDate());
        $writer->writeDateTimeValue('expirationDate', $this->getExpirationDate());
        $writer->writeStringValue('externalQuoteId', $this->getExternalQuoteId());
        $writer->writeObjectValue('followUpOptOutAt', $this->getFollowUpOptOutAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeObjectValue('parentQuoteId', $this->getParentQuoteId());
        $writer->writeStringValue('policyId', $this->getPolicyId());
        $writer->writeObjectValue('productId', $this->getProductId());
        $writer->writeStringValue('quoteNumber', $this->getQuoteNumber());
        $writer->writeDateTimeValue('respondedAt', $this->getRespondedAt());
        $writer->writeStringValue('selectedFulfillmentOptionId', $this->getSelectedFulfillmentOptionId());
        $writer->writeStringValue('selectedTerm', $this->getSelectedTerm());
        $writer->writeObjectValue('sentAt', $this->getSentAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeObjectValue('submissionId', $this->getSubmissionId());
        $writer->writeDateTimeValue('submittedAt', $this->getSubmittedAt());
        $writer->writeDateTimeValue('supersededAt', $this->getSupersededAt());
        $writer->writeCollectionOfObjectValues('termOptions', $this->getTermOptions());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('updatedBy', $this->getUpdatedBy());
        $writer->writeDateTimeValue('validUntil', $this->getValidUntil());
        $writer->writeDateTimeValue('voidedAt', $this->getVoidedAt());
        $writer->writeStringValue('voidedBy', $this->getVoidedBy());
        $writer->writeStringValue('voidReason', $this->getVoidReason());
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
     * Sets the applicationId property value. Reference to an Application. When populated (via `populate=applicationId`), contains the full Application object including its populated stage.
     * @param Quote_applicationId|null $value Value to set for the applicationId property.
    */
    public function setApplicationId(?Quote_applicationId $value): void {
        $this->applicationId = $value;
    }

    /**
     * Sets the autoRenewOptIn property value. Indicates whether the customer opted into auto-renewal at checkout. When true, the platform saves the card via Stripe `setup_future_usage = off_session` so renewal charges can run off-session against embedded policy renewal state.
     * @param bool|null $value Value to set for the autoRenewOptIn property.
    */
    public function setAutoRenewOptIn(?bool $value): void {
        $this->autoRenewOptIn = $value;
    }

    /**
     * Sets the carrierAppointmentId property value. Carrier appointment reference. When populated (e.g. policy ?populate=quoteId or quotes list ?populate=carrierAppointmentId), this field is the full CarrierAppointment; otherwise the id serializes as a string.
     * @param Quote_carrierAppointmentId|null $value Value to set for the carrierAppointmentId property.
    */
    public function setCarrierAppointmentId(?Quote_carrierAppointmentId $value): void {
        $this->carrierAppointmentId = $value;
    }

    /**
     * Sets the carrierBrowserQuoteOperationId property value. ADR 0390 decision 5: the carrier browser quote operation that obtained this quote from the carrier portal. Absent for every other quote, so a workflow condition can tell browser quotes apart.
     * @param ObjectId|null $value Value to set for the carrierBrowserQuoteOperationId property.
    */
    public function setCarrierBrowserQuoteOperationId(?ObjectId $value): void {
        $this->carrierBrowserQuoteOperationId = $value;
    }

    /**
     * Sets the carrierException property value. Provider-side quote exception currently attached to this quote (carrierStatus `exception_pending` until the provider approves it)
     * @param QuoteCarrierException|null $value Value to set for the carrierException property.
    */
    public function setCarrierException(?QuoteCarrierException $value): void {
        $this->carrierException = $value;
    }

    /**
     * Sets the carrierHttpStatus property value. HTTP status code returned by the carrier quote API
     * @param float|null $value Value to set for the carrierHttpStatus property.
    */
    public function setCarrierHttpStatus(?float $value): void {
        $this->carrierHttpStatus = $value;
    }

    /**
     * Sets the carrierRequest property value. Outbound carrier request payload for debugging and inspection (credentials are never stored)
     * @param Quote_carrierRequest|null $value Value to set for the carrierRequest property.
    */
    public function setCarrierRequest(?Quote_carrierRequest $value): void {
        $this->carrierRequest = $value;
    }

    /**
     * Sets the carrierResponse property value. Carrier API response for debugging and inspection (API docs may differ from actual response shape)
     * @param Quote_carrierResponse|null $value Value to set for the carrierResponse property.
    */
    public function setCarrierResponse(?Quote_carrierResponse $value): void {
        $this->carrierResponse = $value;
    }

    /**
     * Sets the carrierStatus property value. Carrier-reported status for this quote response (for example approved, referred, validation_error, declined)
     * @param string|null $value Value to set for the carrierStatus property.
    */
    public function setCarrierStatus(?string $value): void {
        $this->carrierStatus = $value;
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
     * Sets the customerOrganizationId property value. Customer organization ID (denormalized pointer; populated at acceptQuote)
     * @param string|null $value Value to set for the customerOrganizationId property.
    */
    public function setCustomerOrganizationId(?string $value): void {
        $this->customerOrganizationId = $value;
    }

    /**
     * Sets the declinedAt property value. When this quote transitioned to the declined status
     * @param DateTime|null $value Value to set for the declinedAt property.
    */
    public function setDeclinedAt(?DateTime $value): void {
        $this->declinedAt = $value;
    }

    /**
     * Sets the declineReason property value. Carrier decline or error reason captured for debugging
     * @param string|null $value Value to set for the declineReason property.
    */
    public function setDeclineReason(?string $value): void {
        $this->declineReason = $value;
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
     * Sets the effectiveDate property value. Policy effective date
     * @param DateTime|null $value Value to set for the effectiveDate property.
    */
    public function setEffectiveDate(?DateTime $value): void {
        $this->effectiveDate = $value;
    }

    /**
     * Sets the expirationDate property value. Policy expiration date
     * @param DateTime|null $value Value to set for the expirationDate property.
    */
    public function setExpirationDate(?DateTime $value): void {
        $this->expirationDate = $value;
    }

    /**
     * Sets the externalQuoteId property value. Carrier's external quote reference
     * @param string|null $value Value to set for the externalQuoteId property.
    */
    public function setExternalQuoteId(?string $value): void {
        $this->externalQuoteId = $value;
    }

    /**
     * Sets the followUpOptOutAt property value. When the customer opted out of follow-up communications
     * @param Quote_followUpOptOutAt|null $value Value to set for the followUpOptOutAt property.
    */
    public function setFollowUpOptOutAt(?Quote_followUpOptOutAt $value): void {
        $this->followUpOptOutAt = $value;
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID (tenant boundary)
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the parentQuoteId property value. Predecessor Quote in a renewal chain. Set on quotes generated by the renewal engine; null on first-cycle quotes.
     * @param ObjectId|null $value Value to set for the parentQuoteId property.
    */
    public function setParentQuoteId(?ObjectId $value): void {
        $this->parentQuoteId = $value;
    }

    /**
     * Sets the policyId property value. Policy ID (set when bound)
     * @param string|null $value Value to set for the policyId property.
    */
    public function setPolicyId(?string $value): void {
        $this->policyId = $value;
    }

    /**
     * Sets the productId property value. Reference to a Product. When populated (via `populate=productId`), contains the full Product object.
     * @param Quote_productId|null $value Value to set for the productId property.
    */
    public function setProductId(?Quote_productId $value): void {
        $this->productId = $value;
    }

    /**
     * Sets the quoteNumber property value. Quote number (human-friendly identifier)
     * @param string|null $value Value to set for the quoteNumber property.
    */
    public function setQuoteNumber(?string $value): void {
        $this->quoteNumber = $value;
    }

    /**
     * Sets the respondedAt property value. When carrier responded
     * @param DateTime|null $value Value to set for the respondedAt property.
    */
    public function setRespondedAt(?DateTime $value): void {
        $this->respondedAt = $value;
    }

    /**
     * Sets the selectedFulfillmentOptionId property value. Customer-selected fulfillment option id (the FulfillmentOption subdocument _id, as a string) resolved from the product fulfillment profile; null until selected or when no profile applies.
     * @param string|null $value Value to set for the selectedFulfillmentOptionId property.
    */
    public function setSelectedFulfillmentOptionId(?string $value): void {
        $this->selectedFulfillmentOptionId = $value;
    }

    /**
     * Sets the selectedTerm property value. Selected term name (must match one termOptions.name); null until selected
     * @param string|null $value Value to set for the selectedTerm property.
    */
    public function setSelectedTerm(?string $value): void {
        $this->selectedTerm = $value;
    }

    /**
     * Sets the sentAt property value. When the quote was first delivered to the customer
     * @param Quote_sentAt|null $value Value to set for the sentAt property.
    */
    public function setSentAt(?Quote_sentAt $value): void {
        $this->sentAt = $value;
    }

    /**
     * Sets the status property value. Quote workflow status
     * @param QuoteStatus|null $value Value to set for the status property.
    */
    public function setStatus(?QuoteStatus $value): void {
        $this->status = $value;
    }

    /**
     * Sets the submissionId property value. Reference to a Submission. When populated (via `populate=submissionId`), contains the full Submission object.
     * @param Quote_submissionId|null $value Value to set for the submissionId property.
    */
    public function setSubmissionId(?Quote_submissionId $value): void {
        $this->submissionId = $value;
    }

    /**
     * Sets the submittedAt property value. When quote was submitted to carrier
     * @param DateTime|null $value Value to set for the submittedAt property.
    */
    public function setSubmittedAt(?DateTime $value): void {
        $this->submittedAt = $value;
    }

    /**
     * Sets the supersededAt property value. When this quote was superseded by a newer quote
     * @param DateTime|null $value Value to set for the supersededAt property.
    */
    public function setSupersededAt(?DateTime $value): void {
        $this->supersededAt = $value;
    }

    /**
     * Sets the termOptions property value. All available term/pricing options returned or configured for this quote
     * @param array<QuoteTermOption>|null $value Value to set for the termOptions property.
    */
    public function setTermOptions(?array $value): void {
        $this->termOptions = $value;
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
     * Sets the validUntil property value. Quote expiration date
     * @param DateTime|null $value Value to set for the validUntil property.
    */
    public function setValidUntil(?DateTime $value): void {
        $this->validUntil = $value;
    }

    /**
     * Sets the voidedAt property value. When this quote was voided by an admin
     * @param DateTime|null $value Value to set for the voidedAt property.
    */
    public function setVoidedAt(?DateTime $value): void {
        $this->voidedAt = $value;
    }

    /**
     * Sets the voidedBy property value. User who voided this quote
     * @param string|null $value Value to set for the voidedBy property.
    */
    public function setVoidedBy(?string $value): void {
        $this->voidedBy = $value;
    }

    /**
     * Sets the voidReason property value. Optional admin-provided reason for voiding the quote
     * @param string|null $value Value to set for the voidReason property.
    */
    public function setVoidReason(?string $value): void {
        $this->voidReason = $value;
    }

}
