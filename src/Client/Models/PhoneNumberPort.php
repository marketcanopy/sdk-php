<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PhoneNumberPort implements AdditionalDataHolder, Parsable 
{
    /**
     * @var string|null $accountHolderName The accountHolderName property
    */
    private ?string $accountHolderName = null;
    
    /**
     * @var PhoneNumberPort_accountHolderType|null $accountHolderType The accountHolderType property
    */
    private ?PhoneNumberPort_accountHolderType $accountHolderType = null;
    
    /**
     * @var string|null $accountNumber The accountNumber property
    */
    private ?string $accountNumber = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $adminMessage The adminMessage property
    */
    private ?string $adminMessage = null;
    
    /**
     * @var string|null $approvedAt The approvedAt property
    */
    private ?string $approvedAt = null;
    
    /**
     * @var PhoneNumberPortAuthorization|null $authorization The authorization property
    */
    private ?PhoneNumberPortAuthorization $authorization = null;
    
    /**
     * @var PhoneNumberPortAuthorizedPerson|null $authorizedPerson The authorizedPerson property
    */
    private ?PhoneNumberPortAuthorizedPerson $authorizedPerson = null;
    
    /**
     * @var string|null $billingTelephoneNumber The billingTelephoneNumber property
    */
    private ?string $billingTelephoneNumber = null;
    
    /**
     * @var string|null $canceledAt The canceledAt property
    */
    private ?string $canceledAt = null;
    
    /**
     * @var string|null $cancelRequestedAt The customer asked to cancel
    */
    private ?string $cancelRequestedAt = null;
    
    /**
     * @var string|null $completedAt The completedAt property
    */
    private ?string $completedAt = null;
    
    /**
     * @var string|null $createdAt The createdAt property
    */
    private ?string $createdAt = null;
    
    /**
     * @var string|null $createdBy The createdBy property
    */
    private ?string $createdBy = null;
    
    /**
     * @var string|null $createdByEmail The createdByEmail property
    */
    private ?string $createdByEmail = null;
    
    /**
     * @var string|null $createdByName The createdByName property
    */
    private ?string $createdByName = null;
    
    /**
     * @var PhoneNumberPortDocuments|null $documents The documents property
    */
    private ?PhoneNumberPortDocuments $documents = null;
    
    /**
     * @var bool|null $earliest The earliest property
    */
    private ?bool $earliest = null;
    
    /**
     * @var PhoneNumberPort_flags|null $flags Field key -> reviewer message. A key present here is unlocked for the customer while the status is `changes` or `action_required`.
    */
    private ?PhoneNumberPort_flags $flags = null;
    
    /**
     * @var bool|null $hasPin Whether a PIN was given; the PIN is never returned here
    */
    private ?bool $hasPin = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $losingCarrierName The losingCarrierName property
    */
    private ?string $losingCarrierName = null;
    
    /**
     * @var array<PhoneNumberPortNumber>|null $numbers The numbers property
    */
    private ?array $numbers = null;
    
    /**
     * @var string|null $organizationId The organizationId property
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $organizationName The organizationName property
    */
    private ?string $organizationName = null;
    
    /**
     * @var PhoneNumberPort_payment|null $payment The payment property
    */
    private ?PhoneNumberPort_payment $payment = null;
    
    /**
     * @var PhoneNumberPortRejection|null $rejection The rejection property
    */
    private ?PhoneNumberPortRejection $rejection = null;
    
    /**
     * @var string|null $requestedDate The requestedDate property
    */
    private ?string $requestedDate = null;
    
    /**
     * @var PostalAddress|null $serviceAddress The serviceAddress property
    */
    private ?PostalAddress $serviceAddress = null;
    
    /**
     * @var PhoneNumberPort_status|null $status The status property
    */
    private ?PhoneNumberPort_status $status = null;
    
    /**
     * @var string|null $submittedAt The submittedAt property
    */
    private ?string $submittedAt = null;
    
    /**
     * @var PhoneNumberPortTotals|null $totals The totals property
    */
    private ?PhoneNumberPortTotals $totals = null;
    
    /**
     * @var string|null $updatedAt The updatedAt property
    */
    private ?string $updatedAt = null;
    
    /**
     * @var VoipDestination|null $voipDestination Where the numbers route when they arrive. Absent = unrouted.
    */
    private ?VoipDestination $voipDestination = null;
    
    /**
     * Instantiates a new PhoneNumberPort and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PhoneNumberPort
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PhoneNumberPort {
        return new PhoneNumberPort();
    }

    /**
     * Gets the accountHolderName property value. The accountHolderName property
     * @return string|null
    */
    public function getAccountHolderName(): ?string {
        return $this->accountHolderName;
    }

    /**
     * Gets the accountHolderType property value. The accountHolderType property
     * @return PhoneNumberPort_accountHolderType|null
    */
    public function getAccountHolderType(): ?PhoneNumberPort_accountHolderType {
        return $this->accountHolderType;
    }

    /**
     * Gets the accountNumber property value. The accountNumber property
     * @return string|null
    */
    public function getAccountNumber(): ?string {
        return $this->accountNumber;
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
     * Gets the approvedAt property value. The approvedAt property
     * @return string|null
    */
    public function getApprovedAt(): ?string {
        return $this->approvedAt;
    }

    /**
     * Gets the authorization property value. The authorization property
     * @return PhoneNumberPortAuthorization|null
    */
    public function getAuthorization(): ?PhoneNumberPortAuthorization {
        return $this->authorization;
    }

    /**
     * Gets the authorizedPerson property value. The authorizedPerson property
     * @return PhoneNumberPortAuthorizedPerson|null
    */
    public function getAuthorizedPerson(): ?PhoneNumberPortAuthorizedPerson {
        return $this->authorizedPerson;
    }

    /**
     * Gets the billingTelephoneNumber property value. The billingTelephoneNumber property
     * @return string|null
    */
    public function getBillingTelephoneNumber(): ?string {
        return $this->billingTelephoneNumber;
    }

    /**
     * Gets the canceledAt property value. The canceledAt property
     * @return string|null
    */
    public function getCanceledAt(): ?string {
        return $this->canceledAt;
    }

    /**
     * Gets the cancelRequestedAt property value. The customer asked to cancel
     * @return string|null
    */
    public function getCancelRequestedAt(): ?string {
        return $this->cancelRequestedAt;
    }

    /**
     * Gets the completedAt property value. The completedAt property
     * @return string|null
    */
    public function getCompletedAt(): ?string {
        return $this->completedAt;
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
     * Gets the documents property value. The documents property
     * @return PhoneNumberPortDocuments|null
    */
    public function getDocuments(): ?PhoneNumberPortDocuments {
        return $this->documents;
    }

    /**
     * Gets the earliest property value. The earliest property
     * @return bool|null
    */
    public function getEarliest(): ?bool {
        return $this->earliest;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accountHolderName' => fn(ParseNode $n) => $o->setAccountHolderName($n->getStringValue()),
            'accountHolderType' => fn(ParseNode $n) => $o->setAccountHolderType($n->getEnumValue(PhoneNumberPort_accountHolderType::class)),
            'accountNumber' => fn(ParseNode $n) => $o->setAccountNumber($n->getStringValue()),
            'adminMessage' => fn(ParseNode $n) => $o->setAdminMessage($n->getStringValue()),
            'approvedAt' => fn(ParseNode $n) => $o->setApprovedAt($n->getStringValue()),
            'authorization' => fn(ParseNode $n) => $o->setAuthorization($n->getObjectValue([PhoneNumberPortAuthorization::class, 'createFromDiscriminatorValue'])),
            'authorizedPerson' => fn(ParseNode $n) => $o->setAuthorizedPerson($n->getObjectValue([PhoneNumberPortAuthorizedPerson::class, 'createFromDiscriminatorValue'])),
            'billingTelephoneNumber' => fn(ParseNode $n) => $o->setBillingTelephoneNumber($n->getStringValue()),
            'canceledAt' => fn(ParseNode $n) => $o->setCanceledAt($n->getStringValue()),
            'cancelRequestedAt' => fn(ParseNode $n) => $o->setCancelRequestedAt($n->getStringValue()),
            'completedAt' => fn(ParseNode $n) => $o->setCompletedAt($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getStringValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'createdByEmail' => fn(ParseNode $n) => $o->setCreatedByEmail($n->getStringValue()),
            'createdByName' => fn(ParseNode $n) => $o->setCreatedByName($n->getStringValue()),
            'documents' => fn(ParseNode $n) => $o->setDocuments($n->getObjectValue([PhoneNumberPortDocuments::class, 'createFromDiscriminatorValue'])),
            'earliest' => fn(ParseNode $n) => $o->setEarliest($n->getBooleanValue()),
            'flags' => fn(ParseNode $n) => $o->setFlags($n->getObjectValue([PhoneNumberPort_flags::class, 'createFromDiscriminatorValue'])),
            'hasPin' => fn(ParseNode $n) => $o->setHasPin($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'losingCarrierName' => fn(ParseNode $n) => $o->setLosingCarrierName($n->getStringValue()),
            'numbers' => fn(ParseNode $n) => $o->setNumbers($n->getCollectionOfObjectValues([PhoneNumberPortNumber::class, 'createFromDiscriminatorValue'])),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'organizationName' => fn(ParseNode $n) => $o->setOrganizationName($n->getStringValue()),
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([PhoneNumberPort_payment::class, 'createFromDiscriminatorValue'])),
            'rejection' => fn(ParseNode $n) => $o->setRejection($n->getObjectValue([PhoneNumberPortRejection::class, 'createFromDiscriminatorValue'])),
            'requestedDate' => fn(ParseNode $n) => $o->setRequestedDate($n->getStringValue()),
            'serviceAddress' => fn(ParseNode $n) => $o->setServiceAddress($n->getObjectValue([PostalAddress::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PhoneNumberPort_status::class)),
            'submittedAt' => fn(ParseNode $n) => $o->setSubmittedAt($n->getStringValue()),
            'totals' => fn(ParseNode $n) => $o->setTotals($n->getObjectValue([PhoneNumberPortTotals::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getStringValue()),
            'voipDestination' => fn(ParseNode $n) => $o->setVoipDestination($n->getObjectValue([VoipDestination::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the flags property value. Field key -> reviewer message. A key present here is unlocked for the customer while the status is `changes` or `action_required`.
     * @return PhoneNumberPort_flags|null
    */
    public function getFlags(): ?PhoneNumberPort_flags {
        return $this->flags;
    }

    /**
     * Gets the hasPin property value. Whether a PIN was given; the PIN is never returned here
     * @return bool|null
    */
    public function getHasPin(): ?bool {
        return $this->hasPin;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the losingCarrierName property value. The losingCarrierName property
     * @return string|null
    */
    public function getLosingCarrierName(): ?string {
        return $this->losingCarrierName;
    }

    /**
     * Gets the numbers property value. The numbers property
     * @return array<PhoneNumberPortNumber>|null
    */
    public function getNumbers(): ?array {
        return $this->numbers;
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
     * @return PhoneNumberPort_payment|null
    */
    public function getPayment(): ?PhoneNumberPort_payment {
        return $this->payment;
    }

    /**
     * Gets the rejection property value. The rejection property
     * @return PhoneNumberPortRejection|null
    */
    public function getRejection(): ?PhoneNumberPortRejection {
        return $this->rejection;
    }

    /**
     * Gets the requestedDate property value. The requestedDate property
     * @return string|null
    */
    public function getRequestedDate(): ?string {
        return $this->requestedDate;
    }

    /**
     * Gets the serviceAddress property value. The serviceAddress property
     * @return PostalAddress|null
    */
    public function getServiceAddress(): ?PostalAddress {
        return $this->serviceAddress;
    }

    /**
     * Gets the status property value. The status property
     * @return PhoneNumberPort_status|null
    */
    public function getStatus(): ?PhoneNumberPort_status {
        return $this->status;
    }

    /**
     * Gets the submittedAt property value. The submittedAt property
     * @return string|null
    */
    public function getSubmittedAt(): ?string {
        return $this->submittedAt;
    }

    /**
     * Gets the totals property value. The totals property
     * @return PhoneNumberPortTotals|null
    */
    public function getTotals(): ?PhoneNumberPortTotals {
        return $this->totals;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return string|null
    */
    public function getUpdatedAt(): ?string {
        return $this->updatedAt;
    }

    /**
     * Gets the voipDestination property value. Where the numbers route when they arrive. Absent = unrouted.
     * @return VoipDestination|null
    */
    public function getVoipDestination(): ?VoipDestination {
        return $this->voipDestination;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('accountHolderName', $this->getAccountHolderName());
        $writer->writeEnumValue('accountHolderType', $this->getAccountHolderType());
        $writer->writeStringValue('accountNumber', $this->getAccountNumber());
        $writer->writeStringValue('adminMessage', $this->getAdminMessage());
        $writer->writeStringValue('approvedAt', $this->getApprovedAt());
        $writer->writeObjectValue('authorization', $this->getAuthorization());
        $writer->writeObjectValue('authorizedPerson', $this->getAuthorizedPerson());
        $writer->writeStringValue('billingTelephoneNumber', $this->getBillingTelephoneNumber());
        $writer->writeStringValue('canceledAt', $this->getCanceledAt());
        $writer->writeStringValue('cancelRequestedAt', $this->getCancelRequestedAt());
        $writer->writeStringValue('completedAt', $this->getCompletedAt());
        $writer->writeStringValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('createdByEmail', $this->getCreatedByEmail());
        $writer->writeStringValue('createdByName', $this->getCreatedByName());
        $writer->writeObjectValue('documents', $this->getDocuments());
        $writer->writeBooleanValue('earliest', $this->getEarliest());
        $writer->writeObjectValue('flags', $this->getFlags());
        $writer->writeBooleanValue('hasPin', $this->getHasPin());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('losingCarrierName', $this->getLosingCarrierName());
        $writer->writeCollectionOfObjectValues('numbers', $this->getNumbers());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('organizationName', $this->getOrganizationName());
        $writer->writeObjectValue('payment', $this->getPayment());
        $writer->writeObjectValue('rejection', $this->getRejection());
        $writer->writeStringValue('requestedDate', $this->getRequestedDate());
        $writer->writeObjectValue('serviceAddress', $this->getServiceAddress());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('submittedAt', $this->getSubmittedAt());
        $writer->writeObjectValue('totals', $this->getTotals());
        $writer->writeStringValue('updatedAt', $this->getUpdatedAt());
        $writer->writeObjectValue('voipDestination', $this->getVoipDestination());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accountHolderName property value. The accountHolderName property
     * @param string|null $value Value to set for the accountHolderName property.
    */
    public function setAccountHolderName(?string $value): void {
        $this->accountHolderName = $value;
    }

    /**
     * Sets the accountHolderType property value. The accountHolderType property
     * @param PhoneNumberPort_accountHolderType|null $value Value to set for the accountHolderType property.
    */
    public function setAccountHolderType(?PhoneNumberPort_accountHolderType $value): void {
        $this->accountHolderType = $value;
    }

    /**
     * Sets the accountNumber property value. The accountNumber property
     * @param string|null $value Value to set for the accountNumber property.
    */
    public function setAccountNumber(?string $value): void {
        $this->accountNumber = $value;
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
     * Sets the approvedAt property value. The approvedAt property
     * @param string|null $value Value to set for the approvedAt property.
    */
    public function setApprovedAt(?string $value): void {
        $this->approvedAt = $value;
    }

    /**
     * Sets the authorization property value. The authorization property
     * @param PhoneNumberPortAuthorization|null $value Value to set for the authorization property.
    */
    public function setAuthorization(?PhoneNumberPortAuthorization $value): void {
        $this->authorization = $value;
    }

    /**
     * Sets the authorizedPerson property value. The authorizedPerson property
     * @param PhoneNumberPortAuthorizedPerson|null $value Value to set for the authorizedPerson property.
    */
    public function setAuthorizedPerson(?PhoneNumberPortAuthorizedPerson $value): void {
        $this->authorizedPerson = $value;
    }

    /**
     * Sets the billingTelephoneNumber property value. The billingTelephoneNumber property
     * @param string|null $value Value to set for the billingTelephoneNumber property.
    */
    public function setBillingTelephoneNumber(?string $value): void {
        $this->billingTelephoneNumber = $value;
    }

    /**
     * Sets the canceledAt property value. The canceledAt property
     * @param string|null $value Value to set for the canceledAt property.
    */
    public function setCanceledAt(?string $value): void {
        $this->canceledAt = $value;
    }

    /**
     * Sets the cancelRequestedAt property value. The customer asked to cancel
     * @param string|null $value Value to set for the cancelRequestedAt property.
    */
    public function setCancelRequestedAt(?string $value): void {
        $this->cancelRequestedAt = $value;
    }

    /**
     * Sets the completedAt property value. The completedAt property
     * @param string|null $value Value to set for the completedAt property.
    */
    public function setCompletedAt(?string $value): void {
        $this->completedAt = $value;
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
     * Sets the documents property value. The documents property
     * @param PhoneNumberPortDocuments|null $value Value to set for the documents property.
    */
    public function setDocuments(?PhoneNumberPortDocuments $value): void {
        $this->documents = $value;
    }

    /**
     * Sets the earliest property value. The earliest property
     * @param bool|null $value Value to set for the earliest property.
    */
    public function setEarliest(?bool $value): void {
        $this->earliest = $value;
    }

    /**
     * Sets the flags property value. Field key -> reviewer message. A key present here is unlocked for the customer while the status is `changes` or `action_required`.
     * @param PhoneNumberPort_flags|null $value Value to set for the flags property.
    */
    public function setFlags(?PhoneNumberPort_flags $value): void {
        $this->flags = $value;
    }

    /**
     * Sets the hasPin property value. Whether a PIN was given; the PIN is never returned here
     * @param bool|null $value Value to set for the hasPin property.
    */
    public function setHasPin(?bool $value): void {
        $this->hasPin = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the losingCarrierName property value. The losingCarrierName property
     * @param string|null $value Value to set for the losingCarrierName property.
    */
    public function setLosingCarrierName(?string $value): void {
        $this->losingCarrierName = $value;
    }

    /**
     * Sets the numbers property value. The numbers property
     * @param array<PhoneNumberPortNumber>|null $value Value to set for the numbers property.
    */
    public function setNumbers(?array $value): void {
        $this->numbers = $value;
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
     * @param PhoneNumberPort_payment|null $value Value to set for the payment property.
    */
    public function setPayment(?PhoneNumberPort_payment $value): void {
        $this->payment = $value;
    }

    /**
     * Sets the rejection property value. The rejection property
     * @param PhoneNumberPortRejection|null $value Value to set for the rejection property.
    */
    public function setRejection(?PhoneNumberPortRejection $value): void {
        $this->rejection = $value;
    }

    /**
     * Sets the requestedDate property value. The requestedDate property
     * @param string|null $value Value to set for the requestedDate property.
    */
    public function setRequestedDate(?string $value): void {
        $this->requestedDate = $value;
    }

    /**
     * Sets the serviceAddress property value. The serviceAddress property
     * @param PostalAddress|null $value Value to set for the serviceAddress property.
    */
    public function setServiceAddress(?PostalAddress $value): void {
        $this->serviceAddress = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param PhoneNumberPort_status|null $value Value to set for the status property.
    */
    public function setStatus(?PhoneNumberPort_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the submittedAt property value. The submittedAt property
     * @param string|null $value Value to set for the submittedAt property.
    */
    public function setSubmittedAt(?string $value): void {
        $this->submittedAt = $value;
    }

    /**
     * Sets the totals property value. The totals property
     * @param PhoneNumberPortTotals|null $value Value to set for the totals property.
    */
    public function setTotals(?PhoneNumberPortTotals $value): void {
        $this->totals = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param string|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?string $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the voipDestination property value. Where the numbers route when they arrive. Absent = unrouted.
     * @param VoipDestination|null $value Value to set for the voipDestination property.
    */
    public function setVoipDestination(?VoipDestination $value): void {
        $this->voipDestination = $value;
    }

}
