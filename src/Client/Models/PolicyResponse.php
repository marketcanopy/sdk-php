<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PolicyResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ApplicationResponse|null $application Populated Application (present only when requested via ?populate=applicationId).
    */
    private ?ApplicationResponse $application = null;
    
    /**
     * @var string|null $applicationId The applicationId property
    */
    private ?string $applicationId = null;
    
    /**
     * @var DateTime|null $boundAt The boundAt property
    */
    private ?DateTime $boundAt = null;
    
    /**
     * @var PolicyCancellationDto|null $cancellation The cancellation property
    */
    private ?PolicyCancellationDto $cancellation = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $customerOrganizationId The customerOrganizationId property
    */
    private ?string $customerOrganizationId = null;
    
    /**
     * @var DateTime|null $effectiveDate The effectiveDate property
    */
    private ?DateTime $effectiveDate = null;
    
    /**
     * @var DateTime|null $expirationDate The expirationDate property
    */
    private ?DateTime $expirationDate = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $organizationId The organizationId property
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $parentPolicyId The parentPolicyId property
    */
    private ?string $parentPolicyId = null;
    
    /**
     * @var PaymentPlanSummary|null $paymentPlan Summary of the PaymentPlan that produced this Policy. Present only when `paymentPlanId` is set and the underlying PaymentPlan exists. Use the `subscription` subdoc to detect renewal subscriptions and render cancel-renewal affordances.
    */
    private ?PaymentPlanSummary $paymentPlan = null;
    
    /**
     * @var string|null $paymentPlanId The paymentPlanId property
    */
    private ?string $paymentPlanId = null;
    
    /**
     * @var string|null $policyNumber The policyNumber property
    */
    private ?string $policyNumber = null;
    
    /**
     * @var PolicyPricingSnapshotDto|null $pricingSnapshot The pricingSnapshot property
    */
    private ?PolicyPricingSnapshotDto $pricingSnapshot = null;
    
    /**
     * @var Quote|null $quote Populated Quote (present only when requested via ?populate=quoteId).
    */
    private ?Quote $quote = null;
    
    /**
     * @var string|null $quoteId The quoteId property
    */
    private ?string $quoteId = null;
    
    /**
     * @var PolicyReinstatementDto|null $reinstatement The reinstatement property
    */
    private ?PolicyReinstatementDto $reinstatement = null;
    
    /**
     * @var PolicyRenewalEligibility|null $renewalEligibility Renewal eligibility (bind-time snapshot + optional admin override).
    */
    private ?PolicyRenewalEligibility $renewalEligibility = null;
    
    /**
     * @var PolicyRenewalStateDto|null $renewalState Renewal engine state (engine-managed). Present when renewal automation has run or defaulted.
    */
    private ?PolicyRenewalStateDto $renewalState = null;
    
    /**
     * @var PolicyRenewalWork|null $renewalWork Renewal work tracked by staff: stage, owner and follow-up. Stage is not_started until someone sets it.
    */
    private ?PolicyRenewalWork $renewalWork = null;
    
    /**
     * @var DateTime|null $scheduledCancellationDate Set while the policy is active with a cancellation recorded for a later date: the day it is canceled.
    */
    private ?DateTime $scheduledCancellationDate = null;
    
    /**
     * @var PolicyStatus|null $status The status property
    */
    private ?PolicyStatus $status = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new PolicyResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PolicyResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PolicyResponse {
        return new PolicyResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the application property value. Populated Application (present only when requested via ?populate=applicationId).
     * @return ApplicationResponse|null
    */
    public function getApplication(): ?ApplicationResponse {
        return $this->application;
    }

    /**
     * Gets the applicationId property value. The applicationId property
     * @return string|null
    */
    public function getApplicationId(): ?string {
        return $this->applicationId;
    }

    /**
     * Gets the boundAt property value. The boundAt property
     * @return DateTime|null
    */
    public function getBoundAt(): ?DateTime {
        return $this->boundAt;
    }

    /**
     * Gets the cancellation property value. The cancellation property
     * @return PolicyCancellationDto|null
    */
    public function getCancellation(): ?PolicyCancellationDto {
        return $this->cancellation;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the customerOrganizationId property value. The customerOrganizationId property
     * @return string|null
    */
    public function getCustomerOrganizationId(): ?string {
        return $this->customerOrganizationId;
    }

    /**
     * Gets the effectiveDate property value. The effectiveDate property
     * @return DateTime|null
    */
    public function getEffectiveDate(): ?DateTime {
        return $this->effectiveDate;
    }

    /**
     * Gets the expirationDate property value. The expirationDate property
     * @return DateTime|null
    */
    public function getExpirationDate(): ?DateTime {
        return $this->expirationDate;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'application' => fn(ParseNode $n) => $o->setApplication($n->getObjectValue([ApplicationResponse::class, 'createFromDiscriminatorValue'])),
            'applicationId' => fn(ParseNode $n) => $o->setApplicationId($n->getStringValue()),
            'boundAt' => fn(ParseNode $n) => $o->setBoundAt($n->getDateTimeValue()),
            'cancellation' => fn(ParseNode $n) => $o->setCancellation($n->getObjectValue([PolicyCancellationDto::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'customerOrganizationId' => fn(ParseNode $n) => $o->setCustomerOrganizationId($n->getStringValue()),
            'effectiveDate' => fn(ParseNode $n) => $o->setEffectiveDate($n->getDateTimeValue()),
            'expirationDate' => fn(ParseNode $n) => $o->setExpirationDate($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'parentPolicyId' => fn(ParseNode $n) => $o->setParentPolicyId($n->getStringValue()),
            'paymentPlan' => fn(ParseNode $n) => $o->setPaymentPlan($n->getObjectValue([PaymentPlanSummary::class, 'createFromDiscriminatorValue'])),
            'paymentPlanId' => fn(ParseNode $n) => $o->setPaymentPlanId($n->getStringValue()),
            'policyNumber' => fn(ParseNode $n) => $o->setPolicyNumber($n->getStringValue()),
            'pricingSnapshot' => fn(ParseNode $n) => $o->setPricingSnapshot($n->getObjectValue([PolicyPricingSnapshotDto::class, 'createFromDiscriminatorValue'])),
            'quote' => fn(ParseNode $n) => $o->setQuote($n->getObjectValue([Quote::class, 'createFromDiscriminatorValue'])),
            'quoteId' => fn(ParseNode $n) => $o->setQuoteId($n->getStringValue()),
            'reinstatement' => fn(ParseNode $n) => $o->setReinstatement($n->getObjectValue([PolicyReinstatementDto::class, 'createFromDiscriminatorValue'])),
            'renewalEligibility' => fn(ParseNode $n) => $o->setRenewalEligibility($n->getObjectValue([PolicyRenewalEligibility::class, 'createFromDiscriminatorValue'])),
            'renewalState' => fn(ParseNode $n) => $o->setRenewalState($n->getObjectValue([PolicyRenewalStateDto::class, 'createFromDiscriminatorValue'])),
            'renewalWork' => fn(ParseNode $n) => $o->setRenewalWork($n->getObjectValue([PolicyRenewalWork::class, 'createFromDiscriminatorValue'])),
            'scheduledCancellationDate' => fn(ParseNode $n) => $o->setScheduledCancellationDate($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PolicyStatus::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the organizationId property value. The organizationId property
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the parentPolicyId property value. The parentPolicyId property
     * @return string|null
    */
    public function getParentPolicyId(): ?string {
        return $this->parentPolicyId;
    }

    /**
     * Gets the paymentPlan property value. Summary of the PaymentPlan that produced this Policy. Present only when `paymentPlanId` is set and the underlying PaymentPlan exists. Use the `subscription` subdoc to detect renewal subscriptions and render cancel-renewal affordances.
     * @return PaymentPlanSummary|null
    */
    public function getPaymentPlan(): ?PaymentPlanSummary {
        return $this->paymentPlan;
    }

    /**
     * Gets the paymentPlanId property value. The paymentPlanId property
     * @return string|null
    */
    public function getPaymentPlanId(): ?string {
        return $this->paymentPlanId;
    }

    /**
     * Gets the policyNumber property value. The policyNumber property
     * @return string|null
    */
    public function getPolicyNumber(): ?string {
        return $this->policyNumber;
    }

    /**
     * Gets the pricingSnapshot property value. The pricingSnapshot property
     * @return PolicyPricingSnapshotDto|null
    */
    public function getPricingSnapshot(): ?PolicyPricingSnapshotDto {
        return $this->pricingSnapshot;
    }

    /**
     * Gets the quote property value. Populated Quote (present only when requested via ?populate=quoteId).
     * @return Quote|null
    */
    public function getQuote(): ?Quote {
        return $this->quote;
    }

    /**
     * Gets the quoteId property value. The quoteId property
     * @return string|null
    */
    public function getQuoteId(): ?string {
        return $this->quoteId;
    }

    /**
     * Gets the reinstatement property value. The reinstatement property
     * @return PolicyReinstatementDto|null
    */
    public function getReinstatement(): ?PolicyReinstatementDto {
        return $this->reinstatement;
    }

    /**
     * Gets the renewalEligibility property value. Renewal eligibility (bind-time snapshot + optional admin override).
     * @return PolicyRenewalEligibility|null
    */
    public function getRenewalEligibility(): ?PolicyRenewalEligibility {
        return $this->renewalEligibility;
    }

    /**
     * Gets the renewalState property value. Renewal engine state (engine-managed). Present when renewal automation has run or defaulted.
     * @return PolicyRenewalStateDto|null
    */
    public function getRenewalState(): ?PolicyRenewalStateDto {
        return $this->renewalState;
    }

    /**
     * Gets the renewalWork property value. Renewal work tracked by staff: stage, owner and follow-up. Stage is not_started until someone sets it.
     * @return PolicyRenewalWork|null
    */
    public function getRenewalWork(): ?PolicyRenewalWork {
        return $this->renewalWork;
    }

    /**
     * Gets the scheduledCancellationDate property value. Set while the policy is active with a cancellation recorded for a later date: the day it is canceled.
     * @return DateTime|null
    */
    public function getScheduledCancellationDate(): ?DateTime {
        return $this->scheduledCancellationDate;
    }

    /**
     * Gets the status property value. The status property
     * @return PolicyStatus|null
    */
    public function getStatus(): ?PolicyStatus {
        return $this->status;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('application', $this->getApplication());
        $writer->writeStringValue('applicationId', $this->getApplicationId());
        $writer->writeDateTimeValue('boundAt', $this->getBoundAt());
        $writer->writeObjectValue('cancellation', $this->getCancellation());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('customerOrganizationId', $this->getCustomerOrganizationId());
        $writer->writeDateTimeValue('effectiveDate', $this->getEffectiveDate());
        $writer->writeDateTimeValue('expirationDate', $this->getExpirationDate());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('parentPolicyId', $this->getParentPolicyId());
        $writer->writeObjectValue('paymentPlan', $this->getPaymentPlan());
        $writer->writeStringValue('paymentPlanId', $this->getPaymentPlanId());
        $writer->writeStringValue('policyNumber', $this->getPolicyNumber());
        $writer->writeObjectValue('pricingSnapshot', $this->getPricingSnapshot());
        $writer->writeObjectValue('quote', $this->getQuote());
        $writer->writeStringValue('quoteId', $this->getQuoteId());
        $writer->writeObjectValue('reinstatement', $this->getReinstatement());
        $writer->writeObjectValue('renewalEligibility', $this->getRenewalEligibility());
        $writer->writeObjectValue('renewalState', $this->getRenewalState());
        $writer->writeObjectValue('renewalWork', $this->getRenewalWork());
        $writer->writeDateTimeValue('scheduledCancellationDate', $this->getScheduledCancellationDate());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the application property value. Populated Application (present only when requested via ?populate=applicationId).
     * @param ApplicationResponse|null $value Value to set for the application property.
    */
    public function setApplication(?ApplicationResponse $value): void {
        $this->application = $value;
    }

    /**
     * Sets the applicationId property value. The applicationId property
     * @param string|null $value Value to set for the applicationId property.
    */
    public function setApplicationId(?string $value): void {
        $this->applicationId = $value;
    }

    /**
     * Sets the boundAt property value. The boundAt property
     * @param DateTime|null $value Value to set for the boundAt property.
    */
    public function setBoundAt(?DateTime $value): void {
        $this->boundAt = $value;
    }

    /**
     * Sets the cancellation property value. The cancellation property
     * @param PolicyCancellationDto|null $value Value to set for the cancellation property.
    */
    public function setCancellation(?PolicyCancellationDto $value): void {
        $this->cancellation = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the customerOrganizationId property value. The customerOrganizationId property
     * @param string|null $value Value to set for the customerOrganizationId property.
    */
    public function setCustomerOrganizationId(?string $value): void {
        $this->customerOrganizationId = $value;
    }

    /**
     * Sets the effectiveDate property value. The effectiveDate property
     * @param DateTime|null $value Value to set for the effectiveDate property.
    */
    public function setEffectiveDate(?DateTime $value): void {
        $this->effectiveDate = $value;
    }

    /**
     * Sets the expirationDate property value. The expirationDate property
     * @param DateTime|null $value Value to set for the expirationDate property.
    */
    public function setExpirationDate(?DateTime $value): void {
        $this->expirationDate = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the organizationId property value. The organizationId property
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the parentPolicyId property value. The parentPolicyId property
     * @param string|null $value Value to set for the parentPolicyId property.
    */
    public function setParentPolicyId(?string $value): void {
        $this->parentPolicyId = $value;
    }

    /**
     * Sets the paymentPlan property value. Summary of the PaymentPlan that produced this Policy. Present only when `paymentPlanId` is set and the underlying PaymentPlan exists. Use the `subscription` subdoc to detect renewal subscriptions and render cancel-renewal affordances.
     * @param PaymentPlanSummary|null $value Value to set for the paymentPlan property.
    */
    public function setPaymentPlan(?PaymentPlanSummary $value): void {
        $this->paymentPlan = $value;
    }

    /**
     * Sets the paymentPlanId property value. The paymentPlanId property
     * @param string|null $value Value to set for the paymentPlanId property.
    */
    public function setPaymentPlanId(?string $value): void {
        $this->paymentPlanId = $value;
    }

    /**
     * Sets the policyNumber property value. The policyNumber property
     * @param string|null $value Value to set for the policyNumber property.
    */
    public function setPolicyNumber(?string $value): void {
        $this->policyNumber = $value;
    }

    /**
     * Sets the pricingSnapshot property value. The pricingSnapshot property
     * @param PolicyPricingSnapshotDto|null $value Value to set for the pricingSnapshot property.
    */
    public function setPricingSnapshot(?PolicyPricingSnapshotDto $value): void {
        $this->pricingSnapshot = $value;
    }

    /**
     * Sets the quote property value. Populated Quote (present only when requested via ?populate=quoteId).
     * @param Quote|null $value Value to set for the quote property.
    */
    public function setQuote(?Quote $value): void {
        $this->quote = $value;
    }

    /**
     * Sets the quoteId property value. The quoteId property
     * @param string|null $value Value to set for the quoteId property.
    */
    public function setQuoteId(?string $value): void {
        $this->quoteId = $value;
    }

    /**
     * Sets the reinstatement property value. The reinstatement property
     * @param PolicyReinstatementDto|null $value Value to set for the reinstatement property.
    */
    public function setReinstatement(?PolicyReinstatementDto $value): void {
        $this->reinstatement = $value;
    }

    /**
     * Sets the renewalEligibility property value. Renewal eligibility (bind-time snapshot + optional admin override).
     * @param PolicyRenewalEligibility|null $value Value to set for the renewalEligibility property.
    */
    public function setRenewalEligibility(?PolicyRenewalEligibility $value): void {
        $this->renewalEligibility = $value;
    }

    /**
     * Sets the renewalState property value. Renewal engine state (engine-managed). Present when renewal automation has run or defaulted.
     * @param PolicyRenewalStateDto|null $value Value to set for the renewalState property.
    */
    public function setRenewalState(?PolicyRenewalStateDto $value): void {
        $this->renewalState = $value;
    }

    /**
     * Sets the renewalWork property value. Renewal work tracked by staff: stage, owner and follow-up. Stage is not_started until someone sets it.
     * @param PolicyRenewalWork|null $value Value to set for the renewalWork property.
    */
    public function setRenewalWork(?PolicyRenewalWork $value): void {
        $this->renewalWork = $value;
    }

    /**
     * Sets the scheduledCancellationDate property value. Set while the policy is active with a cancellation recorded for a later date: the day it is canceled.
     * @param DateTime|null $value Value to set for the scheduledCancellationDate property.
    */
    public function setScheduledCancellationDate(?DateTime $value): void {
        $this->scheduledCancellationDate = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param PolicyStatus|null $value Value to set for the status property.
    */
    public function setStatus(?PolicyStatus $value): void {
        $this->status = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
