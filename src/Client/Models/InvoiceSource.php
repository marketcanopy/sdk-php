<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoiceSource implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $billingOperationId Settled commerce billing operation (commerce_billing_operation)
    */
    private ?string $billingOperationId = null;
    
    /**
     * @var string|null $billingRunId The billing run (billing_run)
    */
    private ?string $billingRunId = null;
    
    /**
     * @var InvoiceSource_kind|null $kind The kind property
    */
    private ?InvoiceSource_kind $kind = null;
    
    /**
     * @var string|null $operationKind Billing operation kind (initial, renewal, change)
    */
    private ?string $operationKind = null;
    
    /**
     * @var string|null $orderId Order, for a purchase
    */
    private ?string $orderId = null;
    
    /**
     * @var DateTime|null $periodEnd Service period end, when periodic
    */
    private ?DateTime $periodEnd = null;
    
    /**
     * @var DateTime|null $periodStart Service period start, when periodic
    */
    private ?DateTime $periodStart = null;
    
    /**
     * @var string|null $subscriptionId Subscription, for a renewal or a change
    */
    private ?string $subscriptionId = null;
    
    /**
     * @var string|null $subscriptionInvoiceId Commerce statement the lines were copied from (commerce_billing_operation)
    */
    private ?string $subscriptionInvoiceId = null;
    
    /**
     * Instantiates a new InvoiceSource and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceSource
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceSource {
        return new InvoiceSource();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the billingOperationId property value. Settled commerce billing operation (commerce_billing_operation)
     * @return string|null
    */
    public function getBillingOperationId(): ?string {
        return $this->billingOperationId;
    }

    /**
     * Gets the billingRunId property value. The billing run (billing_run)
     * @return string|null
    */
    public function getBillingRunId(): ?string {
        return $this->billingRunId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'billingOperationId' => fn(ParseNode $n) => $o->setBillingOperationId($n->getStringValue()),
            'billingRunId' => fn(ParseNode $n) => $o->setBillingRunId($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(InvoiceSource_kind::class)),
            'operationKind' => fn(ParseNode $n) => $o->setOperationKind($n->getStringValue()),
            'orderId' => fn(ParseNode $n) => $o->setOrderId($n->getStringValue()),
            'periodEnd' => fn(ParseNode $n) => $o->setPeriodEnd($n->getDateTimeValue()),
            'periodStart' => fn(ParseNode $n) => $o->setPeriodStart($n->getDateTimeValue()),
            'subscriptionId' => fn(ParseNode $n) => $o->setSubscriptionId($n->getStringValue()),
            'subscriptionInvoiceId' => fn(ParseNode $n) => $o->setSubscriptionInvoiceId($n->getStringValue()),
        ];
    }

    /**
     * Gets the kind property value. The kind property
     * @return InvoiceSource_kind|null
    */
    public function getKind(): ?InvoiceSource_kind {
        return $this->kind;
    }

    /**
     * Gets the operationKind property value. Billing operation kind (initial, renewal, change)
     * @return string|null
    */
    public function getOperationKind(): ?string {
        return $this->operationKind;
    }

    /**
     * Gets the orderId property value. Order, for a purchase
     * @return string|null
    */
    public function getOrderId(): ?string {
        return $this->orderId;
    }

    /**
     * Gets the periodEnd property value. Service period end, when periodic
     * @return DateTime|null
    */
    public function getPeriodEnd(): ?DateTime {
        return $this->periodEnd;
    }

    /**
     * Gets the periodStart property value. Service period start, when periodic
     * @return DateTime|null
    */
    public function getPeriodStart(): ?DateTime {
        return $this->periodStart;
    }

    /**
     * Gets the subscriptionId property value. Subscription, for a renewal or a change
     * @return string|null
    */
    public function getSubscriptionId(): ?string {
        return $this->subscriptionId;
    }

    /**
     * Gets the subscriptionInvoiceId property value. Commerce statement the lines were copied from (commerce_billing_operation)
     * @return string|null
    */
    public function getSubscriptionInvoiceId(): ?string {
        return $this->subscriptionInvoiceId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('billingOperationId', $this->getBillingOperationId());
        $writer->writeStringValue('billingRunId', $this->getBillingRunId());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('operationKind', $this->getOperationKind());
        $writer->writeStringValue('orderId', $this->getOrderId());
        $writer->writeDateTimeValue('periodEnd', $this->getPeriodEnd());
        $writer->writeDateTimeValue('periodStart', $this->getPeriodStart());
        $writer->writeStringValue('subscriptionId', $this->getSubscriptionId());
        $writer->writeStringValue('subscriptionInvoiceId', $this->getSubscriptionInvoiceId());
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
     * Sets the billingOperationId property value. Settled commerce billing operation (commerce_billing_operation)
     * @param string|null $value Value to set for the billingOperationId property.
    */
    public function setBillingOperationId(?string $value): void {
        $this->billingOperationId = $value;
    }

    /**
     * Sets the billingRunId property value. The billing run (billing_run)
     * @param string|null $value Value to set for the billingRunId property.
    */
    public function setBillingRunId(?string $value): void {
        $this->billingRunId = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param InvoiceSource_kind|null $value Value to set for the kind property.
    */
    public function setKind(?InvoiceSource_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the operationKind property value. Billing operation kind (initial, renewal, change)
     * @param string|null $value Value to set for the operationKind property.
    */
    public function setOperationKind(?string $value): void {
        $this->operationKind = $value;
    }

    /**
     * Sets the orderId property value. Order, for a purchase
     * @param string|null $value Value to set for the orderId property.
    */
    public function setOrderId(?string $value): void {
        $this->orderId = $value;
    }

    /**
     * Sets the periodEnd property value. Service period end, when periodic
     * @param DateTime|null $value Value to set for the periodEnd property.
    */
    public function setPeriodEnd(?DateTime $value): void {
        $this->periodEnd = $value;
    }

    /**
     * Sets the periodStart property value. Service period start, when periodic
     * @param DateTime|null $value Value to set for the periodStart property.
    */
    public function setPeriodStart(?DateTime $value): void {
        $this->periodStart = $value;
    }

    /**
     * Sets the subscriptionId property value. Subscription, for a renewal or a change
     * @param string|null $value Value to set for the subscriptionId property.
    */
    public function setSubscriptionId(?string $value): void {
        $this->subscriptionId = $value;
    }

    /**
     * Sets the subscriptionInvoiceId property value. Commerce statement the lines were copied from (commerce_billing_operation)
     * @param string|null $value Value to set for the subscriptionInvoiceId property.
    */
    public function setSubscriptionInvoiceId(?string $value): void {
        $this->subscriptionInvoiceId = $value;
    }

}
