<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Invoice implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $amountPaid Amount paid so far in cents
    */
    private ?float $amountPaid = null;
    
    /**
     * @var string|null $contactId Billed person (ADR-0089 Contact). Required at create time unless the invoice is attached to an entity or a customer organization.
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
     * @var string|null $currency ISO currency code (uppercase)
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $customerEmail Payer email captured at pay time
    */
    private ?string $customerEmail = null;
    
    /**
     * @var string|null $customerFirstName Payer first name captured at pay time
    */
    private ?string $customerFirstName = null;
    
    /**
     * @var string|null $customerLastName Payer last name captured at pay time
    */
    private ?string $customerLastName = null;
    
    /**
     * @var string|null $customerOrganizationId Buyer / customer organization id (stamped at pay time)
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
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var string|null $invoiceNumber Invoice number
    */
    private ?string $invoiceNumber = null;
    
    /**
     * @var array<InvoiceLineItem>|null $lineItems The lineItems property
    */
    private ?array $lineItems = null;
    
    /**
     * @var DateTime|null $orderReceiptSentAt When the combined invoice + payment receipt for a store order was emailed (SAFE-02). Distinct from `sentAt`, which any manual "Send invoice" also stamps: this is the redelivery marker for the order-settlement outbox consumer, so an operator sending the invoice by hand cannot suppress the buyer's receipt.
    */
    private ?DateTime $orderReceiptSentAt = null;
    
    /**
     * @var string|null $organizationId Seller / tenant organization id
    */
    private ?string $organizationId = null;
    
    /**
     * @var DateTime|null $paidAt When the invoice was fully paid
    */
    private ?DateTime $paidAt = null;
    
    /**
     * @var string|null $paymentTransactionId Most recent successful payment transaction id
    */
    private ?string $paymentTransactionId = null;
    
    /**
     * @var string|null $refId Polymorphic attachment ref id
    */
    private ?string $refId = null;
    
    /**
     * @var Invoice_refType|null $refType Polymorphic attachment ref type (registered model name)
    */
    private ?Invoice_refType $refType = null;
    
    /**
     * @var DateTime|null $sentAt When the invoice was sent
    */
    private ?DateTime $sentAt = null;
    
    /**
     * @var InvoiceSource|null $source Set when the invoice was raised from a settled commerce charge (ADR 0379). Such an invoice is read-only: it can be sent and downloaded, and corrected only through the commerce ledger.
    */
    private ?InvoiceSource $source = null;
    
    /**
     * @var string|null $sourcePaymentIntentId Provider PaymentIntent this invoice was raised for. SAFE-02: the invoice is an external money-path effect delivered at-least-once by the outbox relay, so it needs its own idempotency key — without one a redelivery bills the customer a second time on paper.
    */
    private ?string $sourcePaymentIntentId = null;
    
    /**
     * @var Invoice_status|null $status The status property
    */
    private ?Invoice_status $status = null;
    
    /**
     * @var float|null $subtotal Sum of line item amounts in cents
    */
    private ?float $subtotal = null;
    
    /**
     * @var float|null $total Invoice total in cents
    */
    private ?float $total = null;
    
    /**
     * @var InvoiceTracking|null $tracking The tracking property
    */
    private ?InvoiceTracking $tracking = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * @var DateTime|null $voidedAt When the invoice was voided
    */
    private ?DateTime $voidedAt = null;
    
    /**
     * Instantiates a new Invoice and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setDeleted(false);
        $this->setStatus(new Invoice_status('draft'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Invoice
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Invoice {
        return new Invoice();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amountPaid property value. Amount paid so far in cents
     * @return float|null
    */
    public function getAmountPaid(): ?float {
        return $this->amountPaid;
    }

    /**
     * Gets the contactId property value. Billed person (ADR-0089 Contact). Required at create time unless the invoice is attached to an entity or a customer organization.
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
     * Gets the currency property value. ISO currency code (uppercase)
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the customerEmail property value. Payer email captured at pay time
     * @return string|null
    */
    public function getCustomerEmail(): ?string {
        return $this->customerEmail;
    }

    /**
     * Gets the customerFirstName property value. Payer first name captured at pay time
     * @return string|null
    */
    public function getCustomerFirstName(): ?string {
        return $this->customerFirstName;
    }

    /**
     * Gets the customerLastName property value. Payer last name captured at pay time
     * @return string|null
    */
    public function getCustomerLastName(): ?string {
        return $this->customerLastName;
    }

    /**
     * Gets the customerOrganizationId property value. Buyer / customer organization id (stamped at pay time)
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amountPaid' => fn(ParseNode $n) => $o->setAmountPaid($n->getFloatValue()),
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'customerEmail' => fn(ParseNode $n) => $o->setCustomerEmail($n->getStringValue()),
            'customerFirstName' => fn(ParseNode $n) => $o->setCustomerFirstName($n->getStringValue()),
            'customerLastName' => fn(ParseNode $n) => $o->setCustomerLastName($n->getStringValue()),
            'customerOrganizationId' => fn(ParseNode $n) => $o->setCustomerOrganizationId($n->getStringValue()),
            'deleted' => fn(ParseNode $n) => $o->setDeleted($n->getBooleanValue()),
            'deletedAt' => fn(ParseNode $n) => $o->setDeletedAt($n->getDateTimeValue()),
            'deletedBy' => fn(ParseNode $n) => $o->setDeletedBy($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoiceNumber' => fn(ParseNode $n) => $o->setInvoiceNumber($n->getStringValue()),
            'lineItems' => fn(ParseNode $n) => $o->setLineItems($n->getCollectionOfObjectValues([InvoiceLineItem::class, 'createFromDiscriminatorValue'])),
            'orderReceiptSentAt' => fn(ParseNode $n) => $o->setOrderReceiptSentAt($n->getDateTimeValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'paidAt' => fn(ParseNode $n) => $o->setPaidAt($n->getDateTimeValue()),
            'paymentTransactionId' => fn(ParseNode $n) => $o->setPaymentTransactionId($n->getStringValue()),
            'refId' => fn(ParseNode $n) => $o->setRefId($n->getStringValue()),
            'refType' => fn(ParseNode $n) => $o->setRefType($n->getEnumValue(Invoice_refType::class)),
            'sentAt' => fn(ParseNode $n) => $o->setSentAt($n->getDateTimeValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getObjectValue([InvoiceSource::class, 'createFromDiscriminatorValue'])),
            'sourcePaymentIntentId' => fn(ParseNode $n) => $o->setSourcePaymentIntentId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(Invoice_status::class)),
            'subtotal' => fn(ParseNode $n) => $o->setSubtotal($n->getFloatValue()),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getFloatValue()),
            'tracking' => fn(ParseNode $n) => $o->setTracking($n->getObjectValue([InvoiceTracking::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedBy' => fn(ParseNode $n) => $o->setUpdatedBy($n->getStringValue()),
            'voidedAt' => fn(ParseNode $n) => $o->setVoidedAt($n->getDateTimeValue()),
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
     * Gets the invoiceNumber property value. Invoice number
     * @return string|null
    */
    public function getInvoiceNumber(): ?string {
        return $this->invoiceNumber;
    }

    /**
     * Gets the lineItems property value. The lineItems property
     * @return array<InvoiceLineItem>|null
    */
    public function getLineItems(): ?array {
        return $this->lineItems;
    }

    /**
     * Gets the orderReceiptSentAt property value. When the combined invoice + payment receipt for a store order was emailed (SAFE-02). Distinct from `sentAt`, which any manual "Send invoice" also stamps: this is the redelivery marker for the order-settlement outbox consumer, so an operator sending the invoice by hand cannot suppress the buyer's receipt.
     * @return DateTime|null
    */
    public function getOrderReceiptSentAt(): ?DateTime {
        return $this->orderReceiptSentAt;
    }

    /**
     * Gets the organizationId property value. Seller / tenant organization id
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the paidAt property value. When the invoice was fully paid
     * @return DateTime|null
    */
    public function getPaidAt(): ?DateTime {
        return $this->paidAt;
    }

    /**
     * Gets the paymentTransactionId property value. Most recent successful payment transaction id
     * @return string|null
    */
    public function getPaymentTransactionId(): ?string {
        return $this->paymentTransactionId;
    }

    /**
     * Gets the refId property value. Polymorphic attachment ref id
     * @return string|null
    */
    public function getRefId(): ?string {
        return $this->refId;
    }

    /**
     * Gets the refType property value. Polymorphic attachment ref type (registered model name)
     * @return Invoice_refType|null
    */
    public function getRefType(): ?Invoice_refType {
        return $this->refType;
    }

    /**
     * Gets the sentAt property value. When the invoice was sent
     * @return DateTime|null
    */
    public function getSentAt(): ?DateTime {
        return $this->sentAt;
    }

    /**
     * Gets the source property value. Set when the invoice was raised from a settled commerce charge (ADR 0379). Such an invoice is read-only: it can be sent and downloaded, and corrected only through the commerce ledger.
     * @return InvoiceSource|null
    */
    public function getSource(): ?InvoiceSource {
        return $this->source;
    }

    /**
     * Gets the sourcePaymentIntentId property value. Provider PaymentIntent this invoice was raised for. SAFE-02: the invoice is an external money-path effect delivered at-least-once by the outbox relay, so it needs its own idempotency key — without one a redelivery bills the customer a second time on paper.
     * @return string|null
    */
    public function getSourcePaymentIntentId(): ?string {
        return $this->sourcePaymentIntentId;
    }

    /**
     * Gets the status property value. The status property
     * @return Invoice_status|null
    */
    public function getStatus(): ?Invoice_status {
        return $this->status;
    }

    /**
     * Gets the subtotal property value. Sum of line item amounts in cents
     * @return float|null
    */
    public function getSubtotal(): ?float {
        return $this->subtotal;
    }

    /**
     * Gets the total property value. Invoice total in cents
     * @return float|null
    */
    public function getTotal(): ?float {
        return $this->total;
    }

    /**
     * Gets the tracking property value. The tracking property
     * @return InvoiceTracking|null
    */
    public function getTracking(): ?InvoiceTracking {
        return $this->tracking;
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
     * Gets the voidedAt property value. When the invoice was voided
     * @return DateTime|null
    */
    public function getVoidedAt(): ?DateTime {
        return $this->voidedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('amountPaid', $this->getAmountPaid());
        $writer->writeStringValue('contactId', $this->getContactId());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('customerEmail', $this->getCustomerEmail());
        $writer->writeStringValue('customerFirstName', $this->getCustomerFirstName());
        $writer->writeStringValue('customerLastName', $this->getCustomerLastName());
        $writer->writeStringValue('customerOrganizationId', $this->getCustomerOrganizationId());
        $writer->writeBooleanValue('deleted', $this->getDeleted());
        $writer->writeDateTimeValue('deletedAt', $this->getDeletedAt());
        $writer->writeStringValue('deletedBy', $this->getDeletedBy());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('invoiceNumber', $this->getInvoiceNumber());
        $writer->writeCollectionOfObjectValues('lineItems', $this->getLineItems());
        $writer->writeDateTimeValue('orderReceiptSentAt', $this->getOrderReceiptSentAt());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeDateTimeValue('paidAt', $this->getPaidAt());
        $writer->writeStringValue('paymentTransactionId', $this->getPaymentTransactionId());
        $writer->writeStringValue('refId', $this->getRefId());
        $writer->writeEnumValue('refType', $this->getRefType());
        $writer->writeDateTimeValue('sentAt', $this->getSentAt());
        $writer->writeObjectValue('source', $this->getSource());
        $writer->writeStringValue('sourcePaymentIntentId', $this->getSourcePaymentIntentId());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeFloatValue('subtotal', $this->getSubtotal());
        $writer->writeFloatValue('total', $this->getTotal());
        $writer->writeObjectValue('tracking', $this->getTracking());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('updatedBy', $this->getUpdatedBy());
        $writer->writeDateTimeValue('voidedAt', $this->getVoidedAt());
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
     * Sets the amountPaid property value. Amount paid so far in cents
     * @param float|null $value Value to set for the amountPaid property.
    */
    public function setAmountPaid(?float $value): void {
        $this->amountPaid = $value;
    }

    /**
     * Sets the contactId property value. Billed person (ADR-0089 Contact). Required at create time unless the invoice is attached to an entity or a customer organization.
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
     * Sets the currency property value. ISO currency code (uppercase)
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the customerEmail property value. Payer email captured at pay time
     * @param string|null $value Value to set for the customerEmail property.
    */
    public function setCustomerEmail(?string $value): void {
        $this->customerEmail = $value;
    }

    /**
     * Sets the customerFirstName property value. Payer first name captured at pay time
     * @param string|null $value Value to set for the customerFirstName property.
    */
    public function setCustomerFirstName(?string $value): void {
        $this->customerFirstName = $value;
    }

    /**
     * Sets the customerLastName property value. Payer last name captured at pay time
     * @param string|null $value Value to set for the customerLastName property.
    */
    public function setCustomerLastName(?string $value): void {
        $this->customerLastName = $value;
    }

    /**
     * Sets the customerOrganizationId property value. Buyer / customer organization id (stamped at pay time)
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
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the invoiceNumber property value. Invoice number
     * @param string|null $value Value to set for the invoiceNumber property.
    */
    public function setInvoiceNumber(?string $value): void {
        $this->invoiceNumber = $value;
    }

    /**
     * Sets the lineItems property value. The lineItems property
     * @param array<InvoiceLineItem>|null $value Value to set for the lineItems property.
    */
    public function setLineItems(?array $value): void {
        $this->lineItems = $value;
    }

    /**
     * Sets the orderReceiptSentAt property value. When the combined invoice + payment receipt for a store order was emailed (SAFE-02). Distinct from `sentAt`, which any manual "Send invoice" also stamps: this is the redelivery marker for the order-settlement outbox consumer, so an operator sending the invoice by hand cannot suppress the buyer's receipt.
     * @param DateTime|null $value Value to set for the orderReceiptSentAt property.
    */
    public function setOrderReceiptSentAt(?DateTime $value): void {
        $this->orderReceiptSentAt = $value;
    }

    /**
     * Sets the organizationId property value. Seller / tenant organization id
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the paidAt property value. When the invoice was fully paid
     * @param DateTime|null $value Value to set for the paidAt property.
    */
    public function setPaidAt(?DateTime $value): void {
        $this->paidAt = $value;
    }

    /**
     * Sets the paymentTransactionId property value. Most recent successful payment transaction id
     * @param string|null $value Value to set for the paymentTransactionId property.
    */
    public function setPaymentTransactionId(?string $value): void {
        $this->paymentTransactionId = $value;
    }

    /**
     * Sets the refId property value. Polymorphic attachment ref id
     * @param string|null $value Value to set for the refId property.
    */
    public function setRefId(?string $value): void {
        $this->refId = $value;
    }

    /**
     * Sets the refType property value. Polymorphic attachment ref type (registered model name)
     * @param Invoice_refType|null $value Value to set for the refType property.
    */
    public function setRefType(?Invoice_refType $value): void {
        $this->refType = $value;
    }

    /**
     * Sets the sentAt property value. When the invoice was sent
     * @param DateTime|null $value Value to set for the sentAt property.
    */
    public function setSentAt(?DateTime $value): void {
        $this->sentAt = $value;
    }

    /**
     * Sets the source property value. Set when the invoice was raised from a settled commerce charge (ADR 0379). Such an invoice is read-only: it can be sent and downloaded, and corrected only through the commerce ledger.
     * @param InvoiceSource|null $value Value to set for the source property.
    */
    public function setSource(?InvoiceSource $value): void {
        $this->source = $value;
    }

    /**
     * Sets the sourcePaymentIntentId property value. Provider PaymentIntent this invoice was raised for. SAFE-02: the invoice is an external money-path effect delivered at-least-once by the outbox relay, so it needs its own idempotency key — without one a redelivery bills the customer a second time on paper.
     * @param string|null $value Value to set for the sourcePaymentIntentId property.
    */
    public function setSourcePaymentIntentId(?string $value): void {
        $this->sourcePaymentIntentId = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param Invoice_status|null $value Value to set for the status property.
    */
    public function setStatus(?Invoice_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the subtotal property value. Sum of line item amounts in cents
     * @param float|null $value Value to set for the subtotal property.
    */
    public function setSubtotal(?float $value): void {
        $this->subtotal = $value;
    }

    /**
     * Sets the total property value. Invoice total in cents
     * @param float|null $value Value to set for the total property.
    */
    public function setTotal(?float $value): void {
        $this->total = $value;
    }

    /**
     * Sets the tracking property value. The tracking property
     * @param InvoiceTracking|null $value Value to set for the tracking property.
    */
    public function setTracking(?InvoiceTracking $value): void {
        $this->tracking = $value;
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
     * Sets the voidedAt property value. When the invoice was voided
     * @param DateTime|null $value Value to set for the voidedAt property.
    */
    public function setVoidedAt(?DateTime $value): void {
        $this->voidedAt = $value;
    }

}
