<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PaymentTransaction implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amount Amount in smallest currency unit
    */
    private ?float $amount = null;
    
    /**
     * @var array<PaymentTransaction_availableActions>|null $availableActions Computed available actions for this transaction
    */
    private ?array $availableActions = null;
    
    /**
     * @var string|null $completedAt The completedAt property
    */
    private ?string $completedAt = null;
    
    /**
     * @var string|null $createdAt The createdAt property
    */
    private ?string $createdAt = null;
    
    /**
     * @var string|null $currency ISO currency code (uppercase)
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $customerId Internal customer ID
    */
    private ?string $customerId = null;
    
    /**
     * @var PaymentTransactionDispute|null $dispute Provider dispute (chargeback) state, when one exists
    */
    private ?PaymentTransactionDispute $dispute = null;
    
    /**
     * @var string|null $errorCode The errorCode property
    */
    private ?string $errorCode = null;
    
    /**
     * @var string|null $errorMessage The errorMessage property
    */
    private ?string $errorMessage = null;
    
    /**
     * @var ExternalPaymentDetails|null $externalPaymentDetails The externalPaymentDetails property
    */
    private ?ExternalPaymentDetails $externalPaymentDetails = null;
    
    /**
     * @var string|null $id Transaction ID
    */
    private ?string $id = null;
    
    /**
     * @var string|null $invoiceId The invoice this payment belongs to: its ref when collected against an invoice, otherwise the invoice raised for it (ADR 0379)
    */
    private ?string $invoiceId = null;
    
    /**
     * @var PaymentTransaction_metadata|null $metadata The metadata property
    */
    private ?PaymentTransaction_metadata $metadata = null;
    
    /**
     * @var string|null $organizationId Organization ID (tenant boundary)
    */
    private ?string $organizationId = null;
    
    /**
     * @var string|null $provider The provider property
    */
    private ?string $provider = null;
    
    /**
     * @var string|null $providerCustomerId Provider customer ID
    */
    private ?string $providerCustomerId = null;
    
    /**
     * @var string|null $providerTransactionId The providerTransactionId property
    */
    private ?string $providerTransactionId = null;
    
    /**
     * @var PaymentTransaction_refId|null $refId Reference ID (or populated entity when requested)
    */
    private ?PaymentTransaction_refId $refId = null;
    
    /**
     * @var PaymentTransaction_refType|null $refType The refType property
    */
    private ?PaymentTransaction_refType $refType = null;
    
    /**
     * @var PaymentTransaction_status|null $status The status property
    */
    private ?PaymentTransaction_status $status = null;
    
    /**
     * @var PaymentTransaction_tenderType|null $tenderType The tenderType property
    */
    private ?PaymentTransaction_tenderType $tenderType = null;
    
    /**
     * @var PaymentTransaction_type|null $type The type property
    */
    private ?PaymentTransaction_type $type = null;
    
    /**
     * @var string|null $updatedAt The updatedAt property
    */
    private ?string $updatedAt = null;
    
    /**
     * Instantiates a new PaymentTransaction and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setTenderType(new PaymentTransaction_tenderType('stripe'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PaymentTransaction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PaymentTransaction {
        return new PaymentTransaction();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount property value. Amount in smallest currency unit
     * @return float|null
    */
    public function getAmount(): ?float {
        return $this->amount;
    }

    /**
     * Gets the availableActions property value. Computed available actions for this transaction
     * @return array<PaymentTransaction_availableActions>|null
    */
    public function getAvailableActions(): ?array {
        return $this->availableActions;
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
     * Gets the currency property value. ISO currency code (uppercase)
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the customerId property value. Internal customer ID
     * @return string|null
    */
    public function getCustomerId(): ?string {
        return $this->customerId;
    }

    /**
     * Gets the dispute property value. Provider dispute (chargeback) state, when one exists
     * @return PaymentTransactionDispute|null
    */
    public function getDispute(): ?PaymentTransactionDispute {
        return $this->dispute;
    }

    /**
     * Gets the errorCode property value. The errorCode property
     * @return string|null
    */
    public function getErrorCode(): ?string {
        return $this->errorCode;
    }

    /**
     * Gets the errorMessage property value. The errorMessage property
     * @return string|null
    */
    public function getErrorMessage(): ?string {
        return $this->errorMessage;
    }

    /**
     * Gets the externalPaymentDetails property value. The externalPaymentDetails property
     * @return ExternalPaymentDetails|null
    */
    public function getExternalPaymentDetails(): ?ExternalPaymentDetails {
        return $this->externalPaymentDetails;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getFloatValue()),
            'availableActions' => fn(ParseNode $n) => $o->setAvailableActions($n->getCollectionOfEnumValues(PaymentTransaction_availableActions::class)),
            'completedAt' => fn(ParseNode $n) => $o->setCompletedAt($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getStringValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'customerId' => fn(ParseNode $n) => $o->setCustomerId($n->getStringValue()),
            'dispute' => fn(ParseNode $n) => $o->setDispute($n->getObjectValue([PaymentTransactionDispute::class, 'createFromDiscriminatorValue'])),
            'errorCode' => fn(ParseNode $n) => $o->setErrorCode($n->getStringValue()),
            'errorMessage' => fn(ParseNode $n) => $o->setErrorMessage($n->getStringValue()),
            'externalPaymentDetails' => fn(ParseNode $n) => $o->setExternalPaymentDetails($n->getObjectValue([ExternalPaymentDetails::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoiceId' => fn(ParseNode $n) => $o->setInvoiceId($n->getStringValue()),
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([PaymentTransaction_metadata::class, 'createFromDiscriminatorValue'])),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getStringValue()),
            'providerCustomerId' => fn(ParseNode $n) => $o->setProviderCustomerId($n->getStringValue()),
            'providerTransactionId' => fn(ParseNode $n) => $o->setProviderTransactionId($n->getStringValue()),
            'refId' => fn(ParseNode $n) => $o->setRefId($n->getObjectValue([PaymentTransaction_refId::class, 'createFromDiscriminatorValue'])),
            'refType' => fn(ParseNode $n) => $o->setRefType($n->getEnumValue(PaymentTransaction_refType::class)),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(PaymentTransaction_status::class)),
            'tenderType' => fn(ParseNode $n) => $o->setTenderType($n->getEnumValue(PaymentTransaction_tenderType::class)),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(PaymentTransaction_type::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. Transaction ID
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the invoiceId property value. The invoice this payment belongs to: its ref when collected against an invoice, otherwise the invoice raised for it (ADR 0379)
     * @return string|null
    */
    public function getInvoiceId(): ?string {
        return $this->invoiceId;
    }

    /**
     * Gets the metadata property value. The metadata property
     * @return PaymentTransaction_metadata|null
    */
    public function getMetadata(): ?PaymentTransaction_metadata {
        return $this->metadata;
    }

    /**
     * Gets the organizationId property value. Organization ID (tenant boundary)
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the provider property value. The provider property
     * @return string|null
    */
    public function getProvider(): ?string {
        return $this->provider;
    }

    /**
     * Gets the providerCustomerId property value. Provider customer ID
     * @return string|null
    */
    public function getProviderCustomerId(): ?string {
        return $this->providerCustomerId;
    }

    /**
     * Gets the providerTransactionId property value. The providerTransactionId property
     * @return string|null
    */
    public function getProviderTransactionId(): ?string {
        return $this->providerTransactionId;
    }

    /**
     * Gets the refId property value. Reference ID (or populated entity when requested)
     * @return PaymentTransaction_refId|null
    */
    public function getRefId(): ?PaymentTransaction_refId {
        return $this->refId;
    }

    /**
     * Gets the refType property value. The refType property
     * @return PaymentTransaction_refType|null
    */
    public function getRefType(): ?PaymentTransaction_refType {
        return $this->refType;
    }

    /**
     * Gets the status property value. The status property
     * @return PaymentTransaction_status|null
    */
    public function getStatus(): ?PaymentTransaction_status {
        return $this->status;
    }

    /**
     * Gets the tenderType property value. The tenderType property
     * @return PaymentTransaction_tenderType|null
    */
    public function getTenderType(): ?PaymentTransaction_tenderType {
        return $this->tenderType;
    }

    /**
     * Gets the type property value. The type property
     * @return PaymentTransaction_type|null
    */
    public function getType(): ?PaymentTransaction_type {
        return $this->type;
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
        $writer->writeFloatValue('amount', $this->getAmount());
        $writer->writeCollectionOfEnumValues('availableActions', $this->getAvailableActions());
        $writer->writeStringValue('completedAt', $this->getCompletedAt());
        $writer->writeStringValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('customerId', $this->getCustomerId());
        $writer->writeObjectValue('dispute', $this->getDispute());
        $writer->writeStringValue('errorCode', $this->getErrorCode());
        $writer->writeStringValue('errorMessage', $this->getErrorMessage());
        $writer->writeObjectValue('externalPaymentDetails', $this->getExternalPaymentDetails());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('invoiceId', $this->getInvoiceId());
        $writer->writeObjectValue('metadata', $this->getMetadata());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('provider', $this->getProvider());
        $writer->writeStringValue('providerCustomerId', $this->getProviderCustomerId());
        $writer->writeStringValue('providerTransactionId', $this->getProviderTransactionId());
        $writer->writeObjectValue('refId', $this->getRefId());
        $writer->writeEnumValue('refType', $this->getRefType());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeEnumValue('tenderType', $this->getTenderType());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the amount property value. Amount in smallest currency unit
     * @param float|null $value Value to set for the amount property.
    */
    public function setAmount(?float $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the availableActions property value. Computed available actions for this transaction
     * @param array<PaymentTransaction_availableActions>|null $value Value to set for the availableActions property.
    */
    public function setAvailableActions(?array $value): void {
        $this->availableActions = $value;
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
     * Sets the currency property value. ISO currency code (uppercase)
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the customerId property value. Internal customer ID
     * @param string|null $value Value to set for the customerId property.
    */
    public function setCustomerId(?string $value): void {
        $this->customerId = $value;
    }

    /**
     * Sets the dispute property value. Provider dispute (chargeback) state, when one exists
     * @param PaymentTransactionDispute|null $value Value to set for the dispute property.
    */
    public function setDispute(?PaymentTransactionDispute $value): void {
        $this->dispute = $value;
    }

    /**
     * Sets the errorCode property value. The errorCode property
     * @param string|null $value Value to set for the errorCode property.
    */
    public function setErrorCode(?string $value): void {
        $this->errorCode = $value;
    }

    /**
     * Sets the errorMessage property value. The errorMessage property
     * @param string|null $value Value to set for the errorMessage property.
    */
    public function setErrorMessage(?string $value): void {
        $this->errorMessage = $value;
    }

    /**
     * Sets the externalPaymentDetails property value. The externalPaymentDetails property
     * @param ExternalPaymentDetails|null $value Value to set for the externalPaymentDetails property.
    */
    public function setExternalPaymentDetails(?ExternalPaymentDetails $value): void {
        $this->externalPaymentDetails = $value;
    }

    /**
     * Sets the id property value. Transaction ID
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the invoiceId property value. The invoice this payment belongs to: its ref when collected against an invoice, otherwise the invoice raised for it (ADR 0379)
     * @param string|null $value Value to set for the invoiceId property.
    */
    public function setInvoiceId(?string $value): void {
        $this->invoiceId = $value;
    }

    /**
     * Sets the metadata property value. The metadata property
     * @param PaymentTransaction_metadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?PaymentTransaction_metadata $value): void {
        $this->metadata = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID (tenant boundary)
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the provider property value. The provider property
     * @param string|null $value Value to set for the provider property.
    */
    public function setProvider(?string $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the providerCustomerId property value. Provider customer ID
     * @param string|null $value Value to set for the providerCustomerId property.
    */
    public function setProviderCustomerId(?string $value): void {
        $this->providerCustomerId = $value;
    }

    /**
     * Sets the providerTransactionId property value. The providerTransactionId property
     * @param string|null $value Value to set for the providerTransactionId property.
    */
    public function setProviderTransactionId(?string $value): void {
        $this->providerTransactionId = $value;
    }

    /**
     * Sets the refId property value. Reference ID (or populated entity when requested)
     * @param PaymentTransaction_refId|null $value Value to set for the refId property.
    */
    public function setRefId(?PaymentTransaction_refId $value): void {
        $this->refId = $value;
    }

    /**
     * Sets the refType property value. The refType property
     * @param PaymentTransaction_refType|null $value Value to set for the refType property.
    */
    public function setRefType(?PaymentTransaction_refType $value): void {
        $this->refType = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param PaymentTransaction_status|null $value Value to set for the status property.
    */
    public function setStatus(?PaymentTransaction_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the tenderType property value. The tenderType property
     * @param PaymentTransaction_tenderType|null $value Value to set for the tenderType property.
    */
    public function setTenderType(?PaymentTransaction_tenderType $value): void {
        $this->tenderType = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param PaymentTransaction_type|null $value Value to set for the type property.
    */
    public function setType(?PaymentTransaction_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param string|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?string $value): void {
        $this->updatedAt = $value;
    }

}
