<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationBillingSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $autoSendInvoiceReceipts When true, an invoice receipt email is sent automatically whenever a payment is applied to an invoice (card, webhook, or manually recorded). On by default.
    */
    private ?bool $autoSendInvoiceReceipts = null;
    
    /**
     * @var bool|null $autoSendReceipts When true, a payment receipt email is sent automatically once a policy is purchased and a payment was collected. Off by default until operators opt in.
    */
    private ?bool $autoSendReceipts = null;
    
    /**
     * Instantiates a new OrganizationBillingSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setAutoSendInvoiceReceipts(true);
        $this->setAutoSendReceipts(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationBillingSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationBillingSettings {
        return new OrganizationBillingSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the autoSendInvoiceReceipts property value. When true, an invoice receipt email is sent automatically whenever a payment is applied to an invoice (card, webhook, or manually recorded). On by default.
     * @return bool|null
    */
    public function getAutoSendInvoiceReceipts(): ?bool {
        return $this->autoSendInvoiceReceipts;
    }

    /**
     * Gets the autoSendReceipts property value. When true, a payment receipt email is sent automatically once a policy is purchased and a payment was collected. Off by default until operators opt in.
     * @return bool|null
    */
    public function getAutoSendReceipts(): ?bool {
        return $this->autoSendReceipts;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autoSendInvoiceReceipts' => fn(ParseNode $n) => $o->setAutoSendInvoiceReceipts($n->getBooleanValue()),
            'autoSendReceipts' => fn(ParseNode $n) => $o->setAutoSendReceipts($n->getBooleanValue()),
        ];
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('autoSendInvoiceReceipts', $this->getAutoSendInvoiceReceipts());
        $writer->writeBooleanValue('autoSendReceipts', $this->getAutoSendReceipts());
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
     * Sets the autoSendInvoiceReceipts property value. When true, an invoice receipt email is sent automatically whenever a payment is applied to an invoice (card, webhook, or manually recorded). On by default.
     * @param bool|null $value Value to set for the autoSendInvoiceReceipts property.
    */
    public function setAutoSendInvoiceReceipts(?bool $value): void {
        $this->autoSendInvoiceReceipts = $value;
    }

    /**
     * Sets the autoSendReceipts property value. When true, a payment receipt email is sent automatically once a policy is purchased and a payment was collected. Off by default until operators opt in.
     * @param bool|null $value Value to set for the autoSendReceipts property.
    */
    public function setAutoSendReceipts(?bool $value): void {
        $this->autoSendReceipts = $value;
    }

}
