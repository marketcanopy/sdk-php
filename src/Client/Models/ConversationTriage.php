<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ConversationTriage implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<ConversationTriage_applied>|null $applied The suggestions that were put on the ticket
    */
    private ?array $applied = null;
    
    /**
     * @var array<ConversationTriage_autoApplied>|null $autoApplied The fields triage set without a person
    */
    private ?array $autoApplied = null;
    
    /**
     * @var ConversationTriageMacro|null $macro The macro property
    */
    private ?ConversationTriageMacro $macro = null;
    
    /**
     * @var string|null $model provider:model that answered
    */
    private ?string $model = null;
    
    /**
     * @var ConversationTriage_priority|null $priority The priority property
    */
    private ?ConversationTriage_priority $priority = null;
    
    /**
     * @var ConversationTriage_priorityConfidence|null $priorityConfidence The priorityConfidence property
    */
    private ?ConversationTriage_priorityConfidence $priorityConfidence = null;
    
    /**
     * @var string|null $reason One sentence on what decided it
    */
    private ?string $reason = null;
    
    /**
     * @var DateTime|null $resolvedAt The resolvedAt property
    */
    private ?DateTime $resolvedAt = null;
    
    /**
     * @var string|null $resolvedByUserId Who accepted or dismissed the suggestions
    */
    private ?string $resolvedByUserId = null;
    
    /**
     * @var ConversationTriage_status|null $status The status property
    */
    private ?ConversationTriage_status $status = null;
    
    /**
     * @var array<string>|null $tags The tags property
    */
    private ?array $tags = null;
    
    /**
     * @var DateTime|null $triagedAt The triagedAt property
    */
    private ?DateTime $triagedAt = null;
    
    /**
     * @var ConversationTriage_type|null $type The type property
    */
    private ?ConversationTriage_type $type = null;
    
    /**
     * @var ConversationTriage_typeConfidence|null $typeConfidence The typeConfidence property
    */
    private ?ConversationTriage_typeConfidence $typeConfidence = null;
    
    /**
     * Instantiates a new ConversationTriage and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationTriage
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationTriage {
        return new ConversationTriage();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the applied property value. The suggestions that were put on the ticket
     * @return array<ConversationTriage_applied>|null
    */
    public function getApplied(): ?array {
        return $this->applied;
    }

    /**
     * Gets the autoApplied property value. The fields triage set without a person
     * @return array<ConversationTriage_autoApplied>|null
    */
    public function getAutoApplied(): ?array {
        return $this->autoApplied;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'applied' => fn(ParseNode $n) => $o->setApplied($n->getCollectionOfEnumValues(ConversationTriage_applied::class)),
            'autoApplied' => fn(ParseNode $n) => $o->setAutoApplied($n->getCollectionOfEnumValues(ConversationTriage_autoApplied::class)),
            'macro' => fn(ParseNode $n) => $o->setMacro($n->getObjectValue([ConversationTriageMacro::class, 'createFromDiscriminatorValue'])),
            'model' => fn(ParseNode $n) => $o->setModel($n->getStringValue()),
            'priority' => fn(ParseNode $n) => $o->setPriority($n->getEnumValue(ConversationTriage_priority::class)),
            'priorityConfidence' => fn(ParseNode $n) => $o->setPriorityConfidence($n->getEnumValue(ConversationTriage_priorityConfidence::class)),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
            'resolvedAt' => fn(ParseNode $n) => $o->setResolvedAt($n->getDateTimeValue()),
            'resolvedByUserId' => fn(ParseNode $n) => $o->setResolvedByUserId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ConversationTriage_status::class)),
            'tags' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTags($val);
            },
            'triagedAt' => fn(ParseNode $n) => $o->setTriagedAt($n->getDateTimeValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(ConversationTriage_type::class)),
            'typeConfidence' => fn(ParseNode $n) => $o->setTypeConfidence($n->getEnumValue(ConversationTriage_typeConfidence::class)),
        ];
    }

    /**
     * Gets the macro property value. The macro property
     * @return ConversationTriageMacro|null
    */
    public function getMacro(): ?ConversationTriageMacro {
        return $this->macro;
    }

    /**
     * Gets the model property value. provider:model that answered
     * @return string|null
    */
    public function getModel(): ?string {
        return $this->model;
    }

    /**
     * Gets the priority property value. The priority property
     * @return ConversationTriage_priority|null
    */
    public function getPriority(): ?ConversationTriage_priority {
        return $this->priority;
    }

    /**
     * Gets the priorityConfidence property value. The priorityConfidence property
     * @return ConversationTriage_priorityConfidence|null
    */
    public function getPriorityConfidence(): ?ConversationTriage_priorityConfidence {
        return $this->priorityConfidence;
    }

    /**
     * Gets the reason property value. One sentence on what decided it
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Gets the resolvedAt property value. The resolvedAt property
     * @return DateTime|null
    */
    public function getResolvedAt(): ?DateTime {
        return $this->resolvedAt;
    }

    /**
     * Gets the resolvedByUserId property value. Who accepted or dismissed the suggestions
     * @return string|null
    */
    public function getResolvedByUserId(): ?string {
        return $this->resolvedByUserId;
    }

    /**
     * Gets the status property value. The status property
     * @return ConversationTriage_status|null
    */
    public function getStatus(): ?ConversationTriage_status {
        return $this->status;
    }

    /**
     * Gets the tags property value. The tags property
     * @return array<string>|null
    */
    public function getTags(): ?array {
        return $this->tags;
    }

    /**
     * Gets the triagedAt property value. The triagedAt property
     * @return DateTime|null
    */
    public function getTriagedAt(): ?DateTime {
        return $this->triagedAt;
    }

    /**
     * Gets the type property value. The type property
     * @return ConversationTriage_type|null
    */
    public function getType(): ?ConversationTriage_type {
        return $this->type;
    }

    /**
     * Gets the typeConfidence property value. The typeConfidence property
     * @return ConversationTriage_typeConfidence|null
    */
    public function getTypeConfidence(): ?ConversationTriage_typeConfidence {
        return $this->typeConfidence;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfEnumValues('applied', $this->getApplied());
        $writer->writeCollectionOfEnumValues('autoApplied', $this->getAutoApplied());
        $writer->writeObjectValue('macro', $this->getMacro());
        $writer->writeStringValue('model', $this->getModel());
        $writer->writeEnumValue('priority', $this->getPriority());
        $writer->writeEnumValue('priorityConfidence', $this->getPriorityConfidence());
        $writer->writeStringValue('reason', $this->getReason());
        $writer->writeDateTimeValue('resolvedAt', $this->getResolvedAt());
        $writer->writeStringValue('resolvedByUserId', $this->getResolvedByUserId());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeCollectionOfPrimitiveValues('tags', $this->getTags());
        $writer->writeDateTimeValue('triagedAt', $this->getTriagedAt());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeEnumValue('typeConfidence', $this->getTypeConfidence());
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
     * Sets the applied property value. The suggestions that were put on the ticket
     * @param array<ConversationTriage_applied>|null $value Value to set for the applied property.
    */
    public function setApplied(?array $value): void {
        $this->applied = $value;
    }

    /**
     * Sets the autoApplied property value. The fields triage set without a person
     * @param array<ConversationTriage_autoApplied>|null $value Value to set for the autoApplied property.
    */
    public function setAutoApplied(?array $value): void {
        $this->autoApplied = $value;
    }

    /**
     * Sets the macro property value. The macro property
     * @param ConversationTriageMacro|null $value Value to set for the macro property.
    */
    public function setMacro(?ConversationTriageMacro $value): void {
        $this->macro = $value;
    }

    /**
     * Sets the model property value. provider:model that answered
     * @param string|null $value Value to set for the model property.
    */
    public function setModel(?string $value): void {
        $this->model = $value;
    }

    /**
     * Sets the priority property value. The priority property
     * @param ConversationTriage_priority|null $value Value to set for the priority property.
    */
    public function setPriority(?ConversationTriage_priority $value): void {
        $this->priority = $value;
    }

    /**
     * Sets the priorityConfidence property value. The priorityConfidence property
     * @param ConversationTriage_priorityConfidence|null $value Value to set for the priorityConfidence property.
    */
    public function setPriorityConfidence(?ConversationTriage_priorityConfidence $value): void {
        $this->priorityConfidence = $value;
    }

    /**
     * Sets the reason property value. One sentence on what decided it
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the resolvedAt property value. The resolvedAt property
     * @param DateTime|null $value Value to set for the resolvedAt property.
    */
    public function setResolvedAt(?DateTime $value): void {
        $this->resolvedAt = $value;
    }

    /**
     * Sets the resolvedByUserId property value. Who accepted or dismissed the suggestions
     * @param string|null $value Value to set for the resolvedByUserId property.
    */
    public function setResolvedByUserId(?string $value): void {
        $this->resolvedByUserId = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param ConversationTriage_status|null $value Value to set for the status property.
    */
    public function setStatus(?ConversationTriage_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the tags property value. The tags property
     * @param array<string>|null $value Value to set for the tags property.
    */
    public function setTags(?array $value): void {
        $this->tags = $value;
    }

    /**
     * Sets the triagedAt property value. The triagedAt property
     * @param DateTime|null $value Value to set for the triagedAt property.
    */
    public function setTriagedAt(?DateTime $value): void {
        $this->triagedAt = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param ConversationTriage_type|null $value Value to set for the type property.
    */
    public function setType(?ConversationTriage_type $value): void {
        $this->type = $value;
    }

    /**
     * Sets the typeConfidence property value. The typeConfidence property
     * @param ConversationTriage_typeConfidence|null $value Value to set for the typeConfidence property.
    */
    public function setTypeConfidence(?ConversationTriage_typeConfidence $value): void {
        $this->typeConfidence = $value;
    }

}
