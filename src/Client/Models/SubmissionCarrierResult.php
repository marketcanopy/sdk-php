<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SubmissionCarrierResult implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $browserAgentRunId Browser Agent run of the operation
    */
    private ?string $browserAgentRunId = null;
    
    /**
     * @var string|null $browserSessionId Browser Agent session of the operation (history and playback)
    */
    private ?string $browserSessionId = null;
    
    /**
     * @var string|null $carrierAppointmentId Carrier appointment ID
    */
    private ?string $carrierAppointmentId = null;
    
    /**
     * @var string|null $error Error message if failed
    */
    private ?string $error = null;
    
    /**
     * @var string|null $externalReference The carrier's quote or submission reference
    */
    private ?string $externalReference = null;
    
    /**
     * @var string|null $operationId ADR 0390 decision 4: the carrier browser quote operation that owns this row (browser quote mode only)
    */
    private ?string $operationId = null;
    
    /**
     * @var SubmissionCarrierResult_outcome|null $outcome The carrier's disposition for a browser row: `pending_underwriting` is a successful row without quotes; `declined` is a failed row with the carrier's decision
    */
    private ?SubmissionCarrierResult_outcome $outcome = null;
    
    /**
     * @var float|null $quotesCreated Number of quotes created
    */
    private ?float $quotesCreated = null;
    
    /**
     * @var SubmissionCarrierResult_status|null $status Result status for this carrier
    */
    private ?SubmissionCarrierResult_status $status = null;
    
    /**
     * Instantiates a new SubmissionCarrierResult and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setQuotesCreated(0);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SubmissionCarrierResult
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SubmissionCarrierResult {
        return new SubmissionCarrierResult();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the browserAgentRunId property value. Browser Agent run of the operation
     * @return string|null
    */
    public function getBrowserAgentRunId(): ?string {
        return $this->browserAgentRunId;
    }

    /**
     * Gets the browserSessionId property value. Browser Agent session of the operation (history and playback)
     * @return string|null
    */
    public function getBrowserSessionId(): ?string {
        return $this->browserSessionId;
    }

    /**
     * Gets the carrierAppointmentId property value. Carrier appointment ID
     * @return string|null
    */
    public function getCarrierAppointmentId(): ?string {
        return $this->carrierAppointmentId;
    }

    /**
     * Gets the error property value. Error message if failed
     * @return string|null
    */
    public function getError(): ?string {
        return $this->error;
    }

    /**
     * Gets the externalReference property value. The carrier's quote or submission reference
     * @return string|null
    */
    public function getExternalReference(): ?string {
        return $this->externalReference;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'browserAgentRunId' => fn(ParseNode $n) => $o->setBrowserAgentRunId($n->getStringValue()),
            'browserSessionId' => fn(ParseNode $n) => $o->setBrowserSessionId($n->getStringValue()),
            'carrierAppointmentId' => fn(ParseNode $n) => $o->setCarrierAppointmentId($n->getStringValue()),
            'error' => fn(ParseNode $n) => $o->setError($n->getStringValue()),
            'externalReference' => fn(ParseNode $n) => $o->setExternalReference($n->getStringValue()),
            'operationId' => fn(ParseNode $n) => $o->setOperationId($n->getStringValue()),
            'outcome' => fn(ParseNode $n) => $o->setOutcome($n->getEnumValue(SubmissionCarrierResult_outcome::class)),
            'quotesCreated' => fn(ParseNode $n) => $o->setQuotesCreated($n->getFloatValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(SubmissionCarrierResult_status::class)),
        ];
    }

    /**
     * Gets the operationId property value. ADR 0390 decision 4: the carrier browser quote operation that owns this row (browser quote mode only)
     * @return string|null
    */
    public function getOperationId(): ?string {
        return $this->operationId;
    }

    /**
     * Gets the outcome property value. The carrier's disposition for a browser row: `pending_underwriting` is a successful row without quotes; `declined` is a failed row with the carrier's decision
     * @return SubmissionCarrierResult_outcome|null
    */
    public function getOutcome(): ?SubmissionCarrierResult_outcome {
        return $this->outcome;
    }

    /**
     * Gets the quotesCreated property value. Number of quotes created
     * @return float|null
    */
    public function getQuotesCreated(): ?float {
        return $this->quotesCreated;
    }

    /**
     * Gets the status property value. Result status for this carrier
     * @return SubmissionCarrierResult_status|null
    */
    public function getStatus(): ?SubmissionCarrierResult_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('browserAgentRunId', $this->getBrowserAgentRunId());
        $writer->writeStringValue('browserSessionId', $this->getBrowserSessionId());
        $writer->writeStringValue('carrierAppointmentId', $this->getCarrierAppointmentId());
        $writer->writeStringValue('error', $this->getError());
        $writer->writeStringValue('externalReference', $this->getExternalReference());
        $writer->writeStringValue('operationId', $this->getOperationId());
        $writer->writeEnumValue('outcome', $this->getOutcome());
        $writer->writeFloatValue('quotesCreated', $this->getQuotesCreated());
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
     * Sets the browserAgentRunId property value. Browser Agent run of the operation
     * @param string|null $value Value to set for the browserAgentRunId property.
    */
    public function setBrowserAgentRunId(?string $value): void {
        $this->browserAgentRunId = $value;
    }

    /**
     * Sets the browserSessionId property value. Browser Agent session of the operation (history and playback)
     * @param string|null $value Value to set for the browserSessionId property.
    */
    public function setBrowserSessionId(?string $value): void {
        $this->browserSessionId = $value;
    }

    /**
     * Sets the carrierAppointmentId property value. Carrier appointment ID
     * @param string|null $value Value to set for the carrierAppointmentId property.
    */
    public function setCarrierAppointmentId(?string $value): void {
        $this->carrierAppointmentId = $value;
    }

    /**
     * Sets the error property value. Error message if failed
     * @param string|null $value Value to set for the error property.
    */
    public function setError(?string $value): void {
        $this->error = $value;
    }

    /**
     * Sets the externalReference property value. The carrier's quote or submission reference
     * @param string|null $value Value to set for the externalReference property.
    */
    public function setExternalReference(?string $value): void {
        $this->externalReference = $value;
    }

    /**
     * Sets the operationId property value. ADR 0390 decision 4: the carrier browser quote operation that owns this row (browser quote mode only)
     * @param string|null $value Value to set for the operationId property.
    */
    public function setOperationId(?string $value): void {
        $this->operationId = $value;
    }

    /**
     * Sets the outcome property value. The carrier's disposition for a browser row: `pending_underwriting` is a successful row without quotes; `declined` is a failed row with the carrier's decision
     * @param SubmissionCarrierResult_outcome|null $value Value to set for the outcome property.
    */
    public function setOutcome(?SubmissionCarrierResult_outcome $value): void {
        $this->outcome = $value;
    }

    /**
     * Sets the quotesCreated property value. Number of quotes created
     * @param float|null $value Value to set for the quotesCreated property.
    */
    public function setQuotesCreated(?float $value): void {
        $this->quotesCreated = $value;
    }

    /**
     * Sets the status property value. Result status for this carrier
     * @param SubmissionCarrierResult_status|null $value Value to set for the status property.
    */
    public function setStatus(?SubmissionCarrierResult_status $value): void {
        $this->status = $value;
    }

}
