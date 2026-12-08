<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SendPolicyDocumentResult implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var SendPolicyDocumentResult_deliveryMode|null $deliveryMode Resolved delivery mode for the policy product.
    */
    private ?SendPolicyDocumentResult_deliveryMode $deliveryMode = null;
    
    /**
     * @var string|null $emailLogId Created EmailLog id for the queued send.
    */
    private ?string $emailLogId = null;
    
    /**
     * @var string|null $reason Reason when the send was suppressed by email preferences.
    */
    private ?string $reason = null;
    
    /**
     * @var SendPolicyDocumentResult_status|null $status The status property
    */
    private ?SendPolicyDocumentResult_status $status = null;
    
    /**
     * Instantiates a new SendPolicyDocumentResult and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SendPolicyDocumentResult
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SendPolicyDocumentResult {
        return new SendPolicyDocumentResult();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the deliveryMode property value. Resolved delivery mode for the policy product.
     * @return SendPolicyDocumentResult_deliveryMode|null
    */
    public function getDeliveryMode(): ?SendPolicyDocumentResult_deliveryMode {
        return $this->deliveryMode;
    }

    /**
     * Gets the emailLogId property value. Created EmailLog id for the queued send.
     * @return string|null
    */
    public function getEmailLogId(): ?string {
        return $this->emailLogId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'deliveryMode' => fn(ParseNode $n) => $o->setDeliveryMode($n->getEnumValue(SendPolicyDocumentResult_deliveryMode::class)),
            'emailLogId' => fn(ParseNode $n) => $o->setEmailLogId($n->getStringValue()),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(SendPolicyDocumentResult_status::class)),
        ];
    }

    /**
     * Gets the reason property value. Reason when the send was suppressed by email preferences.
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Gets the status property value. The status property
     * @return SendPolicyDocumentResult_status|null
    */
    public function getStatus(): ?SendPolicyDocumentResult_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('deliveryMode', $this->getDeliveryMode());
        $writer->writeStringValue('emailLogId', $this->getEmailLogId());
        $writer->writeStringValue('reason', $this->getReason());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the deliveryMode property value. Resolved delivery mode for the policy product.
     * @param SendPolicyDocumentResult_deliveryMode|null $value Value to set for the deliveryMode property.
    */
    public function setDeliveryMode(?SendPolicyDocumentResult_deliveryMode $value): void {
        $this->deliveryMode = $value;
    }

    /**
     * Sets the emailLogId property value. Created EmailLog id for the queued send.
     * @param string|null $value Value to set for the emailLogId property.
    */
    public function setEmailLogId(?string $value): void {
        $this->emailLogId = $value;
    }

    /**
     * Sets the reason property value. Reason when the send was suppressed by email preferences.
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param SendPolicyDocumentResult_status|null $value Value to set for the status property.
    */
    public function setStatus(?SendPolicyDocumentResult_status $value): void {
        $this->status = $value;
    }

}
