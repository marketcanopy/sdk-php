<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ChannelMessageTurnApprovalLine implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $approvalId The approvalId property
    */
    private ?string $approvalId = null;
    
    /**
     * @var ChannelMessageTurnApprovalLine_status|null $status The status property
    */
    private ?ChannelMessageTurnApprovalLine_status $status = null;
    
    /**
     * @var string|null $toolDisplayName The toolDisplayName property
    */
    private ?string $toolDisplayName = null;
    
    /**
     * Instantiates a new ChannelMessageTurnApprovalLine and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChannelMessageTurnApprovalLine
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChannelMessageTurnApprovalLine {
        return new ChannelMessageTurnApprovalLine();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the approvalId property value. The approvalId property
     * @return string|null
    */
    public function getApprovalId(): ?string {
        return $this->approvalId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'approvalId' => fn(ParseNode $n) => $o->setApprovalId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ChannelMessageTurnApprovalLine_status::class)),
            'toolDisplayName' => fn(ParseNode $n) => $o->setToolDisplayName($n->getStringValue()),
        ];
    }

    /**
     * Gets the status property value. The status property
     * @return ChannelMessageTurnApprovalLine_status|null
    */
    public function getStatus(): ?ChannelMessageTurnApprovalLine_status {
        return $this->status;
    }

    /**
     * Gets the toolDisplayName property value. The toolDisplayName property
     * @return string|null
    */
    public function getToolDisplayName(): ?string {
        return $this->toolDisplayName;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('approvalId', $this->getApprovalId());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('toolDisplayName', $this->getToolDisplayName());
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
     * Sets the approvalId property value. The approvalId property
     * @param string|null $value Value to set for the approvalId property.
    */
    public function setApprovalId(?string $value): void {
        $this->approvalId = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param ChannelMessageTurnApprovalLine_status|null $value Value to set for the status property.
    */
    public function setStatus(?ChannelMessageTurnApprovalLine_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the toolDisplayName property value. The toolDisplayName property
     * @param string|null $value Value to set for the toolDisplayName property.
    */
    public function setToolDisplayName(?string $value): void {
        $this->toolDisplayName = $value;
    }

}
