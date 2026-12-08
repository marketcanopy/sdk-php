<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class RetryWorkflowRun implements AdditionalDataHolder, Parsable 
{
    /**
     * @var bool|null $acknowledgeSideEffects Must be true when the workflow contains side-effecting nodes (email/SMS sends, stage/tag mutations). Retrying re-executes those actions; the API rejects with 422 and the list of side-effecting nodes until acknowledged.
    */
    private ?bool $acknowledgeSideEffects = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $reason Optional reason recorded on the new run and audit event
    */
    private ?string $reason = null;
    
    /**
     * Instantiates a new RetryWorkflowRun and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RetryWorkflowRun
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RetryWorkflowRun {
        return new RetryWorkflowRun();
    }

    /**
     * Gets the acknowledgeSideEffects property value. Must be true when the workflow contains side-effecting nodes (email/SMS sends, stage/tag mutations). Retrying re-executes those actions; the API rejects with 422 and the list of side-effecting nodes until acknowledged.
     * @return bool|null
    */
    public function getAcknowledgeSideEffects(): ?bool {
        return $this->acknowledgeSideEffects;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'acknowledgeSideEffects' => fn(ParseNode $n) => $o->setAcknowledgeSideEffects($n->getBooleanValue()),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
        ];
    }

    /**
     * Gets the reason property value. Optional reason recorded on the new run and audit event
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('acknowledgeSideEffects', $this->getAcknowledgeSideEffects());
        $writer->writeStringValue('reason', $this->getReason());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the acknowledgeSideEffects property value. Must be true when the workflow contains side-effecting nodes (email/SMS sends, stage/tag mutations). Retrying re-executes those actions; the API rejects with 422 and the list of side-effecting nodes until acknowledged.
     * @param bool|null $value Value to set for the acknowledgeSideEffects property.
    */
    public function setAcknowledgeSideEffects(?bool $value): void {
        $this->acknowledgeSideEffects = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the reason property value. Optional reason recorded on the new run and audit event
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

}
