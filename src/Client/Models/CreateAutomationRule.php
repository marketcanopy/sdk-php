<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateAutomationRule implements AdditionalDataHolder, Parsable 
{
    /**
     * @var AutomationAction|null $action The action property
    */
    private ?AutomationAction $action = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $enabled Per-rule kill switch
    */
    private ?bool $enabled = null;
    
    /**
     * @var AutomationFrequencyCap|null $frequencyCap The frequencyCap property
    */
    private ?AutomationFrequencyCap $frequencyCap = null;
    
    /**
     * @var string|null $name Display name
    */
    private ?string $name = null;
    
    /**
     * @var float|null $priority Tie-break when several match
    */
    private ?float $priority = null;
    
    /**
     * @var AutomationTrigger|null $trigger The trigger property
    */
    private ?AutomationTrigger $trigger = null;
    
    /**
     * @var string|null $widgetId ChatWidget this rule is scoped to (ref: ChatWidget)
    */
    private ?string $widgetId = null;
    
    /**
     * Instantiates a new CreateAutomationRule and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setEnabled(true);
        $this->setPriority(0);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateAutomationRule
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateAutomationRule {
        return new CreateAutomationRule();
    }

    /**
     * Gets the action property value. The action property
     * @return AutomationAction|null
    */
    public function getAction(): ?AutomationAction {
        return $this->action;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the enabled property value. Per-rule kill switch
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'action' => fn(ParseNode $n) => $o->setAction($n->getObjectValue([AutomationAction::class, 'createFromDiscriminatorValue'])),
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'frequencyCap' => fn(ParseNode $n) => $o->setFrequencyCap($n->getObjectValue([AutomationFrequencyCap::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'priority' => fn(ParseNode $n) => $o->setPriority($n->getFloatValue()),
            'trigger' => fn(ParseNode $n) => $o->setTrigger($n->getObjectValue([AutomationTrigger::class, 'createFromDiscriminatorValue'])),
            'widgetId' => fn(ParseNode $n) => $o->setWidgetId($n->getStringValue()),
        ];
    }

    /**
     * Gets the frequencyCap property value. The frequencyCap property
     * @return AutomationFrequencyCap|null
    */
    public function getFrequencyCap(): ?AutomationFrequencyCap {
        return $this->frequencyCap;
    }

    /**
     * Gets the name property value. Display name
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the priority property value. Tie-break when several match
     * @return float|null
    */
    public function getPriority(): ?float {
        return $this->priority;
    }

    /**
     * Gets the trigger property value. The trigger property
     * @return AutomationTrigger|null
    */
    public function getTrigger(): ?AutomationTrigger {
        return $this->trigger;
    }

    /**
     * Gets the widgetId property value. ChatWidget this rule is scoped to (ref: ChatWidget)
     * @return string|null
    */
    public function getWidgetId(): ?string {
        return $this->widgetId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('action', $this->getAction());
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeObjectValue('frequencyCap', $this->getFrequencyCap());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('priority', $this->getPriority());
        $writer->writeObjectValue('trigger', $this->getTrigger());
        $writer->writeStringValue('widgetId', $this->getWidgetId());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the action property value. The action property
     * @param AutomationAction|null $value Value to set for the action property.
    */
    public function setAction(?AutomationAction $value): void {
        $this->action = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the enabled property value. Per-rule kill switch
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the frequencyCap property value. The frequencyCap property
     * @param AutomationFrequencyCap|null $value Value to set for the frequencyCap property.
    */
    public function setFrequencyCap(?AutomationFrequencyCap $value): void {
        $this->frequencyCap = $value;
    }

    /**
     * Sets the name property value. Display name
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the priority property value. Tie-break when several match
     * @param float|null $value Value to set for the priority property.
    */
    public function setPriority(?float $value): void {
        $this->priority = $value;
    }

    /**
     * Sets the trigger property value. The trigger property
     * @param AutomationTrigger|null $value Value to set for the trigger property.
    */
    public function setTrigger(?AutomationTrigger $value): void {
        $this->trigger = $value;
    }

    /**
     * Sets the widgetId property value. ChatWidget this rule is scoped to (ref: ChatWidget)
     * @param string|null $value Value to set for the widgetId property.
    */
    public function setWidgetId(?string $value): void {
        $this->widgetId = $value;
    }

}
