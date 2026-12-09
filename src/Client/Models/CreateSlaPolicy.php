<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateSlaPolicy implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var CreateSlaPolicy_clock|null $clock The clock property
    */
    private ?CreateSlaPolicy_clock $clock = null;
    
    /**
     * @var SlaConditionsInput|null $conditions The conditions property
    */
    private ?SlaConditionsInput $conditions = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var bool|null $enabled The enabled property
    */
    private ?bool $enabled = null;
    
    /**
     * @var CreateSlaPolicy_escalation|null $escalation The escalation property
    */
    private ?CreateSlaPolicy_escalation $escalation = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var float|null $order Lower runs first
    */
    private ?float $order = null;
    
    /**
     * @var float|null $reminderBeforeMins The reminderBeforeMins property
    */
    private ?float $reminderBeforeMins = null;
    
    /**
     * @var string|null $scheduleId Business hours; the organization default schedule when absent
    */
    private ?string $scheduleId = null;
    
    /**
     * @var SlaTargetsByPriorityInput|null $targetsByPriority The targetsByPriority property
    */
    private ?SlaTargetsByPriorityInput $targetsByPriority = null;
    
    /**
     * Instantiates a new CreateSlaPolicy and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setClock(new CreateSlaPolicy_clock('business'));
        $this->setEnabled(true);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateSlaPolicy
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateSlaPolicy {
        return new CreateSlaPolicy();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the clock property value. The clock property
     * @return CreateSlaPolicy_clock|null
    */
    public function getClock(): ?CreateSlaPolicy_clock {
        return $this->clock;
    }

    /**
     * Gets the conditions property value. The conditions property
     * @return SlaConditionsInput|null
    */
    public function getConditions(): ?SlaConditionsInput {
        return $this->conditions;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the enabled property value. The enabled property
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * Gets the escalation property value. The escalation property
     * @return CreateSlaPolicy_escalation|null
    */
    public function getEscalation(): ?CreateSlaPolicy_escalation {
        return $this->escalation;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'clock' => fn(ParseNode $n) => $o->setClock($n->getEnumValue(CreateSlaPolicy_clock::class)),
            'conditions' => fn(ParseNode $n) => $o->setConditions($n->getObjectValue([SlaConditionsInput::class, 'createFromDiscriminatorValue'])),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'escalation' => fn(ParseNode $n) => $o->setEscalation($n->getObjectValue([CreateSlaPolicy_escalation::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'order' => fn(ParseNode $n) => $o->setOrder($n->getFloatValue()),
            'reminderBeforeMins' => fn(ParseNode $n) => $o->setReminderBeforeMins($n->getFloatValue()),
            'scheduleId' => fn(ParseNode $n) => $o->setScheduleId($n->getStringValue()),
            'targetsByPriority' => fn(ParseNode $n) => $o->setTargetsByPriority($n->getObjectValue([SlaTargetsByPriorityInput::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the order property value. Lower runs first
     * @return float|null
    */
    public function getOrder(): ?float {
        return $this->order;
    }

    /**
     * Gets the reminderBeforeMins property value. The reminderBeforeMins property
     * @return float|null
    */
    public function getReminderBeforeMins(): ?float {
        return $this->reminderBeforeMins;
    }

    /**
     * Gets the scheduleId property value. Business hours; the organization default schedule when absent
     * @return string|null
    */
    public function getScheduleId(): ?string {
        return $this->scheduleId;
    }

    /**
     * Gets the targetsByPriority property value. The targetsByPriority property
     * @return SlaTargetsByPriorityInput|null
    */
    public function getTargetsByPriority(): ?SlaTargetsByPriorityInput {
        return $this->targetsByPriority;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('clock', $this->getClock());
        $writer->writeObjectValue('conditions', $this->getConditions());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeObjectValue('escalation', $this->getEscalation());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('order', $this->getOrder());
        $writer->writeFloatValue('reminderBeforeMins', $this->getReminderBeforeMins());
        $writer->writeStringValue('scheduleId', $this->getScheduleId());
        $writer->writeObjectValue('targetsByPriority', $this->getTargetsByPriority());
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
     * Sets the clock property value. The clock property
     * @param CreateSlaPolicy_clock|null $value Value to set for the clock property.
    */
    public function setClock(?CreateSlaPolicy_clock $value): void {
        $this->clock = $value;
    }

    /**
     * Sets the conditions property value. The conditions property
     * @param SlaConditionsInput|null $value Value to set for the conditions property.
    */
    public function setConditions(?SlaConditionsInput $value): void {
        $this->conditions = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the enabled property value. The enabled property
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the escalation property value. The escalation property
     * @param CreateSlaPolicy_escalation|null $value Value to set for the escalation property.
    */
    public function setEscalation(?CreateSlaPolicy_escalation $value): void {
        $this->escalation = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the order property value. Lower runs first
     * @param float|null $value Value to set for the order property.
    */
    public function setOrder(?float $value): void {
        $this->order = $value;
    }

    /**
     * Sets the reminderBeforeMins property value. The reminderBeforeMins property
     * @param float|null $value Value to set for the reminderBeforeMins property.
    */
    public function setReminderBeforeMins(?float $value): void {
        $this->reminderBeforeMins = $value;
    }

    /**
     * Sets the scheduleId property value. Business hours; the organization default schedule when absent
     * @param string|null $value Value to set for the scheduleId property.
    */
    public function setScheduleId(?string $value): void {
        $this->scheduleId = $value;
    }

    /**
     * Sets the targetsByPriority property value. The targetsByPriority property
     * @param SlaTargetsByPriorityInput|null $value Value to set for the targetsByPriority property.
    */
    public function setTargetsByPriority(?SlaTargetsByPriorityInput $value): void {
        $this->targetsByPriority = $value;
    }

}
