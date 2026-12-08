<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateInvoice implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $contactId Billed person (Contact id). Required for an on-the-fly invoice that carries no entity link and no customer organization.
    */
    private ?string $contactId = null;
    
    /**
     * @var string|null $currency ISO currency code
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $customerEmail Payer email for a custom (non-entity) invoice
    */
    private ?string $customerEmail = null;
    
    /**
     * @var string|null $customerFirstName Payer first name
    */
    private ?string $customerFirstName = null;
    
    /**
     * @var string|null $customerLastName Payer last name
    */
    private ?string $customerLastName = null;
    
    /**
     * @var string|null $customerOrganizationId Existing customer organization id (buyer), if known
    */
    private ?string $customerOrganizationId = null;
    
    /**
     * @var array<InvoiceLineItemInput>|null $lineItems The lineItems property
    */
    private ?array $lineItems = null;
    
    /**
     * @var string|null $orderPaymentIntentId Provider PaymentIntent this invoice settles. Set only by the internal order-billing settlement path; it is the invoice idempotency key (SAFE-02).
    */
    private ?string $orderPaymentIntentId = null;
    
    /**
     * @var string|null $refId Polymorphic attachment ref id
    */
    private ?string $refId = null;
    
    /**
     * @var CreateInvoice_refType|null $refType Polymorphic attachment ref type (registered model name)
    */
    private ?CreateInvoice_refType $refType = null;
    
    /**
     * Instantiates a new CreateInvoice and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setCurrency('USD');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateInvoice
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateInvoice {
        return new CreateInvoice();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the contactId property value. Billed person (Contact id). Required for an on-the-fly invoice that carries no entity link and no customer organization.
     * @return string|null
    */
    public function getContactId(): ?string {
        return $this->contactId;
    }

    /**
     * Gets the currency property value. ISO currency code
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the customerEmail property value. Payer email for a custom (non-entity) invoice
     * @return string|null
    */
    public function getCustomerEmail(): ?string {
        return $this->customerEmail;
    }

    /**
     * Gets the customerFirstName property value. Payer first name
     * @return string|null
    */
    public function getCustomerFirstName(): ?string {
        return $this->customerFirstName;
    }

    /**
     * Gets the customerLastName property value. Payer last name
     * @return string|null
    */
    public function getCustomerLastName(): ?string {
        return $this->customerLastName;
    }

    /**
     * Gets the customerOrganizationId property value. Existing customer organization id (buyer), if known
     * @return string|null
    */
    public function getCustomerOrganizationId(): ?string {
        return $this->customerOrganizationId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'customerEmail' => fn(ParseNode $n) => $o->setCustomerEmail($n->getStringValue()),
            'customerFirstName' => fn(ParseNode $n) => $o->setCustomerFirstName($n->getStringValue()),
            'customerLastName' => fn(ParseNode $n) => $o->setCustomerLastName($n->getStringValue()),
            'customerOrganizationId' => fn(ParseNode $n) => $o->setCustomerOrganizationId($n->getStringValue()),
            'lineItems' => fn(ParseNode $n) => $o->setLineItems($n->getCollectionOfObjectValues([InvoiceLineItemInput::class, 'createFromDiscriminatorValue'])),
            'orderPaymentIntentId' => fn(ParseNode $n) => $o->setOrderPaymentIntentId($n->getStringValue()),
            'refId' => fn(ParseNode $n) => $o->setRefId($n->getStringValue()),
            'refType' => fn(ParseNode $n) => $o->setRefType($n->getEnumValue(CreateInvoice_refType::class)),
        ];
    }

    /**
     * Gets the lineItems property value. The lineItems property
     * @return array<InvoiceLineItemInput>|null
    */
    public function getLineItems(): ?array {
        return $this->lineItems;
    }

    /**
     * Gets the orderPaymentIntentId property value. Provider PaymentIntent this invoice settles. Set only by the internal order-billing settlement path; it is the invoice idempotency key (SAFE-02).
     * @return string|null
    */
    public function getOrderPaymentIntentId(): ?string {
        return $this->orderPaymentIntentId;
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
     * @return CreateInvoice_refType|null
    */
    public function getRefType(): ?CreateInvoice_refType {
        return $this->refType;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('contactId', $this->getContactId());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('customerEmail', $this->getCustomerEmail());
        $writer->writeStringValue('customerFirstName', $this->getCustomerFirstName());
        $writer->writeStringValue('customerLastName', $this->getCustomerLastName());
        $writer->writeStringValue('customerOrganizationId', $this->getCustomerOrganizationId());
        $writer->writeCollectionOfObjectValues('lineItems', $this->getLineItems());
        $writer->writeStringValue('orderPaymentIntentId', $this->getOrderPaymentIntentId());
        $writer->writeStringValue('refId', $this->getRefId());
        $writer->writeEnumValue('refType', $this->getRefType());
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
     * Sets the contactId property value. Billed person (Contact id). Required for an on-the-fly invoice that carries no entity link and no customer organization.
     * @param string|null $value Value to set for the contactId property.
    */
    public function setContactId(?string $value): void {
        $this->contactId = $value;
    }

    /**
     * Sets the currency property value. ISO currency code
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the customerEmail property value. Payer email for a custom (non-entity) invoice
     * @param string|null $value Value to set for the customerEmail property.
    */
    public function setCustomerEmail(?string $value): void {
        $this->customerEmail = $value;
    }

    /**
     * Sets the customerFirstName property value. Payer first name
     * @param string|null $value Value to set for the customerFirstName property.
    */
    public function setCustomerFirstName(?string $value): void {
        $this->customerFirstName = $value;
    }

    /**
     * Sets the customerLastName property value. Payer last name
     * @param string|null $value Value to set for the customerLastName property.
    */
    public function setCustomerLastName(?string $value): void {
        $this->customerLastName = $value;
    }

    /**
     * Sets the customerOrganizationId property value. Existing customer organization id (buyer), if known
     * @param string|null $value Value to set for the customerOrganizationId property.
    */
    public function setCustomerOrganizationId(?string $value): void {
        $this->customerOrganizationId = $value;
    }

    /**
     * Sets the lineItems property value. The lineItems property
     * @param array<InvoiceLineItemInput>|null $value Value to set for the lineItems property.
    */
    public function setLineItems(?array $value): void {
        $this->lineItems = $value;
    }

    /**
     * Sets the orderPaymentIntentId property value. Provider PaymentIntent this invoice settles. Set only by the internal order-billing settlement path; it is the invoice idempotency key (SAFE-02).
     * @param string|null $value Value to set for the orderPaymentIntentId property.
    */
    public function setOrderPaymentIntentId(?string $value): void {
        $this->orderPaymentIntentId = $value;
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
     * @param CreateInvoice_refType|null $value Value to set for the refType property.
    */
    public function setRefType(?CreateInvoice_refType $value): void {
        $this->refType = $value;
    }

}
