<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SendEmailResult implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $emailLogId The emailLogId property
    */
    private ?string $emailLogId = null;
    
    /**
     * @var string|null $reason Present when status is suppressed
    */
    private ?string $reason = null;
    
    /**
     * @var SendEmailResult_status|null $status The status property
    */
    private ?SendEmailResult_status $status = null;
    
    /**
     * Instantiates a new SendEmailResult and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SendEmailResult
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SendEmailResult {
        return new SendEmailResult();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the emailLogId property value. The emailLogId property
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
            'emailLogId' => fn(ParseNode $n) => $o->setEmailLogId($n->getStringValue()),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(SendEmailResult_status::class)),
        ];
    }

    /**
     * Gets the reason property value. Present when status is suppressed
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Gets the status property value. The status property
     * @return SendEmailResult_status|null
    */
    public function getStatus(): ?SendEmailResult_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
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
     * Sets the emailLogId property value. The emailLogId property
     * @param string|null $value Value to set for the emailLogId property.
    */
    public function setEmailLogId(?string $value): void {
        $this->emailLogId = $value;
    }

    /**
     * Sets the reason property value. Present when status is suppressed
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param SendEmailResult_status|null $value Value to set for the status property.
    */
    public function setStatus(?SendEmailResult_status $value): void {
        $this->status = $value;
    }

}
