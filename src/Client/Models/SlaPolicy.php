<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SlaPolicy implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var SlaPolicy_clock|null $clock The clock property
    */
    private ?SlaPolicy_clock $clock = null;
    
    /**
     * @var SlaConditions|null $conditions The conditions property
    */
    private ?SlaConditions $conditions = null;
    
    /**
     * @var DateTime|null $createdAt Creation timestamp
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdBy User who created this record
    */
    private ?string $createdBy = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var bool|null $enabled The enabled property
    */
    private ?bool $enabled = null;
    
    /**
     * @var SlaEscalation|null $escalation The escalation property
    */
    private ?SlaEscalation $escalation = null;
    
    /**
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var float|null $order Lower runs first
    */
    private ?float $order = null;
    
    /**
     * @var string|null $organizationId Organization ID (tenant boundary)
    */
    private ?string $organizationId = null;
    
    /**
     * @var float|null $reminderBeforeMins Remind this many minutes before a due time
    */
    private ?float $reminderBeforeMins = null;
    
    /**
     * @var string|null $scheduleId Business hours; the organization default schedule when absent
    */
    private ?string $scheduleId = null;
    
    /**
     * @var SlaTargetsByPriority|null $targetsByPriority The targetsByPriority property
    */
    private ?SlaTargetsByPriority $targetsByPriority = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * Instantiates a new SlaPolicy and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setClock(new SlaPolicy_clock('business'));
        $this->setEnabled(true);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SlaPolicy
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SlaPolicy {
        return new SlaPolicy();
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
     * @return SlaPolicy_clock|null
    */
    public function getClock(): ?SlaPolicy_clock {
        return $this->clock;
    }

    /**
     * Gets the conditions property value. The conditions property
     * @return SlaConditions|null
    */
    public function getConditions(): ?SlaConditions {
        return $this->conditions;
    }

    /**
     * Gets the createdAt property value. Creation timestamp
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdBy property value. User who created this record
     * @return string|null
    */
    public function getCreatedBy(): ?string {
        return $this->createdBy;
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
     * @return SlaEscalation|null
    */
    public function getEscalation(): ?SlaEscalation {
        return $this->escalation;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'clock' => fn(ParseNode $n) => $o->setClock($n->getEnumValue(SlaPolicy_clock::class)),
            'conditions' => fn(ParseNode $n) => $o->setConditions($n->getObjectValue([SlaConditions::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'escalation' => fn(ParseNode $n) => $o->setEscalation($n->getObjectValue([SlaEscalation::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'order' => fn(ParseNode $n) => $o->setOrder($n->getFloatValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'reminderBeforeMins' => fn(ParseNode $n) => $o->setReminderBeforeMins($n->getFloatValue()),
            'scheduleId' => fn(ParseNode $n) => $o->setScheduleId($n->getStringValue()),
            'targetsByPriority' => fn(ParseNode $n) => $o->setTargetsByPriority($n->getObjectValue([SlaTargetsByPriority::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedBy' => fn(ParseNode $n) => $o->setUpdatedBy($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. Unique identifier
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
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
     * Gets the organizationId property value. Organization ID (tenant boundary)
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the reminderBeforeMins property value. Remind this many minutes before a due time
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
     * @return SlaTargetsByPriority|null
    */
    public function getTargetsByPriority(): ?SlaTargetsByPriority {
        return $this->targetsByPriority;
    }

    /**
     * Gets the updatedAt property value. Last update timestamp
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the updatedBy property value. User who last updated this record
     * @return string|null
    */
    public function getUpdatedBy(): ?string {
        return $this->updatedBy;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('clock', $this->getClock());
        $writer->writeObjectValue('conditions', $this->getConditions());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeObjectValue('escalation', $this->getEscalation());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('order', $this->getOrder());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeFloatValue('reminderBeforeMins', $this->getReminderBeforeMins());
        $writer->writeStringValue('scheduleId', $this->getScheduleId());
        $writer->writeObjectValue('targetsByPriority', $this->getTargetsByPriority());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('updatedBy', $this->getUpdatedBy());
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
     * @param SlaPolicy_clock|null $value Value to set for the clock property.
    */
    public function setClock(?SlaPolicy_clock $value): void {
        $this->clock = $value;
    }

    /**
     * Sets the conditions property value. The conditions property
     * @param SlaConditions|null $value Value to set for the conditions property.
    */
    public function setConditions(?SlaConditions $value): void {
        $this->conditions = $value;
    }

    /**
     * Sets the createdAt property value. Creation timestamp
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdBy property value. User who created this record
     * @param string|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?string $value): void {
        $this->createdBy = $value;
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
     * @param SlaEscalation|null $value Value to set for the escalation property.
    */
    public function setEscalation(?SlaEscalation $value): void {
        $this->escalation = $value;
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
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
     * Sets the organizationId property value. Organization ID (tenant boundary)
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the reminderBeforeMins property value. Remind this many minutes before a due time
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
     * @param SlaTargetsByPriority|null $value Value to set for the targetsByPriority property.
    */
    public function setTargetsByPriority(?SlaTargetsByPriority $value): void {
        $this->targetsByPriority = $value;
    }

    /**
     * Sets the updatedAt property value. Last update timestamp
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the updatedBy property value. User who last updated this record
     * @param string|null $value Value to set for the updatedBy property.
    */
    public function setUpdatedBy(?string $value): void {
        $this->updatedBy = $value;
    }

}
