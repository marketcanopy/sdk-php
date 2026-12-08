<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CallScriptRun implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $callbackWhen From a schedule_callback node, for the wrap-up turn to place
    */
    private ?string $callbackWhen = null;
    
    /**
     * @var CallScriptRun_collected|null $collected Collected variables, keyed by variable
    */
    private ?CallScriptRun_collected $collected = null;
    
    /**
     * @var string|null $currentNodeId The currentNodeId property
    */
    private ?string $currentNodeId = null;
    
    /**
     * @var string|null $disposition The disposition the run ended on
    */
    private ?string $disposition = null;
    
    /**
     * @var string|null $interruptedNodeId Set while a global node has the floor
    */
    private ?string $interruptedNodeId = null;
    
    /**
     * @var CallScriptRun_mode|null $mode The mode property
    */
    private ?CallScriptRun_mode $mode = null;
    
    /**
     * @var array<CallScriptRunPathStep>|null $path The path property
    */
    private ?array $path = null;
    
    /**
     * @var string|null $scriptId The CallScript the run follows
    */
    private ?string $scriptId = null;
    
    /**
     * @var string|null $scriptKey The scriptKey property
    */
    private ?string $scriptKey = null;
    
    /**
     * @var DateTime|null $startedAt The startedAt property
    */
    private ?DateTime $startedAt = null;
    
    /**
     * @var CallScriptRun_status|null $status The status property
    */
    private ?CallScriptRun_status $status = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var CallScriptRun_variables|null $variables Call and record variables resolved at the start of a human-path run
    */
    private ?CallScriptRun_variables $variables = null;
    
    /**
     * @var float|null $version The immutable published version the call ran
    */
    private ?float $version = null;
    
    /**
     * Instantiates a new CallScriptRun and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CallScriptRun
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CallScriptRun {
        return new CallScriptRun();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the callbackWhen property value. From a schedule_callback node, for the wrap-up turn to place
     * @return string|null
    */
    public function getCallbackWhen(): ?string {
        return $this->callbackWhen;
    }

    /**
     * Gets the collected property value. Collected variables, keyed by variable
     * @return CallScriptRun_collected|null
    */
    public function getCollected(): ?CallScriptRun_collected {
        return $this->collected;
    }

    /**
     * Gets the currentNodeId property value. The currentNodeId property
     * @return string|null
    */
    public function getCurrentNodeId(): ?string {
        return $this->currentNodeId;
    }

    /**
     * Gets the disposition property value. The disposition the run ended on
     * @return string|null
    */
    public function getDisposition(): ?string {
        return $this->disposition;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'callbackWhen' => fn(ParseNode $n) => $o->setCallbackWhen($n->getStringValue()),
            'collected' => fn(ParseNode $n) => $o->setCollected($n->getObjectValue([CallScriptRun_collected::class, 'createFromDiscriminatorValue'])),
            'currentNodeId' => fn(ParseNode $n) => $o->setCurrentNodeId($n->getStringValue()),
            'disposition' => fn(ParseNode $n) => $o->setDisposition($n->getStringValue()),
            'interruptedNodeId' => fn(ParseNode $n) => $o->setInterruptedNodeId($n->getStringValue()),
            'mode' => fn(ParseNode $n) => $o->setMode($n->getEnumValue(CallScriptRun_mode::class)),
            'path' => fn(ParseNode $n) => $o->setPath($n->getCollectionOfObjectValues([CallScriptRunPathStep::class, 'createFromDiscriminatorValue'])),
            'scriptId' => fn(ParseNode $n) => $o->setScriptId($n->getStringValue()),
            'scriptKey' => fn(ParseNode $n) => $o->setScriptKey($n->getStringValue()),
            'startedAt' => fn(ParseNode $n) => $o->setStartedAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(CallScriptRun_status::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'variables' => fn(ParseNode $n) => $o->setVariables($n->getObjectValue([CallScriptRun_variables::class, 'createFromDiscriminatorValue'])),
            'version' => fn(ParseNode $n) => $o->setVersion($n->getFloatValue()),
        ];
    }

    /**
     * Gets the interruptedNodeId property value. Set while a global node has the floor
     * @return string|null
    */
    public function getInterruptedNodeId(): ?string {
        return $this->interruptedNodeId;
    }

    /**
     * Gets the mode property value. The mode property
     * @return CallScriptRun_mode|null
    */
    public function getMode(): ?CallScriptRun_mode {
        return $this->mode;
    }

    /**
     * Gets the path property value. The path property
     * @return array<CallScriptRunPathStep>|null
    */
    public function getPath(): ?array {
        return $this->path;
    }

    /**
     * Gets the scriptId property value. The CallScript the run follows
     * @return string|null
    */
    public function getScriptId(): ?string {
        return $this->scriptId;
    }

    /**
     * Gets the scriptKey property value. The scriptKey property
     * @return string|null
    */
    public function getScriptKey(): ?string {
        return $this->scriptKey;
    }

    /**
     * Gets the startedAt property value. The startedAt property
     * @return DateTime|null
    */
    public function getStartedAt(): ?DateTime {
        return $this->startedAt;
    }

    /**
     * Gets the status property value. The status property
     * @return CallScriptRun_status|null
    */
    public function getStatus(): ?CallScriptRun_status {
        return $this->status;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the variables property value. Call and record variables resolved at the start of a human-path run
     * @return CallScriptRun_variables|null
    */
    public function getVariables(): ?CallScriptRun_variables {
        return $this->variables;
    }

    /**
     * Gets the version property value. The immutable published version the call ran
     * @return float|null
    */
    public function getVersion(): ?float {
        return $this->version;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('callbackWhen', $this->getCallbackWhen());
        $writer->writeObjectValue('collected', $this->getCollected());
        $writer->writeStringValue('currentNodeId', $this->getCurrentNodeId());
        $writer->writeStringValue('disposition', $this->getDisposition());
        $writer->writeStringValue('interruptedNodeId', $this->getInterruptedNodeId());
        $writer->writeEnumValue('mode', $this->getMode());
        $writer->writeCollectionOfObjectValues('path', $this->getPath());
        $writer->writeStringValue('scriptId', $this->getScriptId());
        $writer->writeStringValue('scriptKey', $this->getScriptKey());
        $writer->writeDateTimeValue('startedAt', $this->getStartedAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeObjectValue('variables', $this->getVariables());
        $writer->writeFloatValue('version', $this->getVersion());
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
     * Sets the callbackWhen property value. From a schedule_callback node, for the wrap-up turn to place
     * @param string|null $value Value to set for the callbackWhen property.
    */
    public function setCallbackWhen(?string $value): void {
        $this->callbackWhen = $value;
    }

    /**
     * Sets the collected property value. Collected variables, keyed by variable
     * @param CallScriptRun_collected|null $value Value to set for the collected property.
    */
    public function setCollected(?CallScriptRun_collected $value): void {
        $this->collected = $value;
    }

    /**
     * Sets the currentNodeId property value. The currentNodeId property
     * @param string|null $value Value to set for the currentNodeId property.
    */
    public function setCurrentNodeId(?string $value): void {
        $this->currentNodeId = $value;
    }

    /**
     * Sets the disposition property value. The disposition the run ended on
     * @param string|null $value Value to set for the disposition property.
    */
    public function setDisposition(?string $value): void {
        $this->disposition = $value;
    }

    /**
     * Sets the interruptedNodeId property value. Set while a global node has the floor
     * @param string|null $value Value to set for the interruptedNodeId property.
    */
    public function setInterruptedNodeId(?string $value): void {
        $this->interruptedNodeId = $value;
    }

    /**
     * Sets the mode property value. The mode property
     * @param CallScriptRun_mode|null $value Value to set for the mode property.
    */
    public function setMode(?CallScriptRun_mode $value): void {
        $this->mode = $value;
    }

    /**
     * Sets the path property value. The path property
     * @param array<CallScriptRunPathStep>|null $value Value to set for the path property.
    */
    public function setPath(?array $value): void {
        $this->path = $value;
    }

    /**
     * Sets the scriptId property value. The CallScript the run follows
     * @param string|null $value Value to set for the scriptId property.
    */
    public function setScriptId(?string $value): void {
        $this->scriptId = $value;
    }

    /**
     * Sets the scriptKey property value. The scriptKey property
     * @param string|null $value Value to set for the scriptKey property.
    */
    public function setScriptKey(?string $value): void {
        $this->scriptKey = $value;
    }

    /**
     * Sets the startedAt property value. The startedAt property
     * @param DateTime|null $value Value to set for the startedAt property.
    */
    public function setStartedAt(?DateTime $value): void {
        $this->startedAt = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param CallScriptRun_status|null $value Value to set for the status property.
    */
    public function setStatus(?CallScriptRun_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the variables property value. Call and record variables resolved at the start of a human-path run
     * @param CallScriptRun_variables|null $value Value to set for the variables property.
    */
    public function setVariables(?CallScriptRun_variables $value): void {
        $this->variables = $value;
    }

    /**
     * Sets the version property value. The immutable published version the call ran
     * @param float|null $value Value to set for the version property.
    */
    public function setVersion(?float $value): void {
        $this->version = $value;
    }

}
