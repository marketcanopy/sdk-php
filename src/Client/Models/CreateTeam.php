<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateTeam implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $allowAutoAssign The allowAutoAssign property
    */
    private ?bool $allowAutoAssign = null;
    
    /**
     * @var CreateTeam_assignmentStrategy|null $assignmentStrategy The assignmentStrategy property
    */
    private ?CreateTeam_assignmentStrategy $assignmentStrategy = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var TeamFallback|null $fallback The fallback property
    */
    private ?TeamFallback $fallback = null;
    
    /**
     * @var bool|null $isDefault Mark as org default team
    */
    private ?bool $isDefault = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $scheduleId Schedule that applies to this team (ref: Schedule, ADR-0091)
    */
    private ?string $scheduleId = null;
    
    /**
     * Instantiates a new CreateTeam and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setAllowAutoAssign(true);
        $this->setAssignmentStrategy(new CreateTeam_assignmentStrategy('balanced'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateTeam
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateTeam {
        return new CreateTeam();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the allowAutoAssign property value. The allowAutoAssign property
     * @return bool|null
    */
    public function getAllowAutoAssign(): ?bool {
        return $this->allowAutoAssign;
    }

    /**
     * Gets the assignmentStrategy property value. The assignmentStrategy property
     * @return CreateTeam_assignmentStrategy|null
    */
    public function getAssignmentStrategy(): ?CreateTeam_assignmentStrategy {
        return $this->assignmentStrategy;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the fallback property value. The fallback property
     * @return TeamFallback|null
    */
    public function getFallback(): ?TeamFallback {
        return $this->fallback;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'allowAutoAssign' => fn(ParseNode $n) => $o->setAllowAutoAssign($n->getBooleanValue()),
            'assignmentStrategy' => fn(ParseNode $n) => $o->setAssignmentStrategy($n->getEnumValue(CreateTeam_assignmentStrategy::class)),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'fallback' => fn(ParseNode $n) => $o->setFallback($n->getObjectValue([TeamFallback::class, 'createFromDiscriminatorValue'])),
            'isDefault' => fn(ParseNode $n) => $o->setIsDefault($n->getBooleanValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'scheduleId' => fn(ParseNode $n) => $o->setScheduleId($n->getStringValue()),
        ];
    }

    /**
     * Gets the isDefault property value. Mark as org default team
     * @return bool|null
    */
    public function getIsDefault(): ?bool {
        return $this->isDefault;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the scheduleId property value. Schedule that applies to this team (ref: Schedule, ADR-0091)
     * @return string|null
    */
    public function getScheduleId(): ?string {
        return $this->scheduleId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('allowAutoAssign', $this->getAllowAutoAssign());
        $writer->writeEnumValue('assignmentStrategy', $this->getAssignmentStrategy());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeObjectValue('fallback', $this->getFallback());
        $writer->writeBooleanValue('isDefault', $this->getIsDefault());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('scheduleId', $this->getScheduleId());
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
     * Sets the allowAutoAssign property value. The allowAutoAssign property
     * @param bool|null $value Value to set for the allowAutoAssign property.
    */
    public function setAllowAutoAssign(?bool $value): void {
        $this->allowAutoAssign = $value;
    }

    /**
     * Sets the assignmentStrategy property value. The assignmentStrategy property
     * @param CreateTeam_assignmentStrategy|null $value Value to set for the assignmentStrategy property.
    */
    public function setAssignmentStrategy(?CreateTeam_assignmentStrategy $value): void {
        $this->assignmentStrategy = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the fallback property value. The fallback property
     * @param TeamFallback|null $value Value to set for the fallback property.
    */
    public function setFallback(?TeamFallback $value): void {
        $this->fallback = $value;
    }

    /**
     * Sets the isDefault property value. Mark as org default team
     * @param bool|null $value Value to set for the isDefault property.
    */
    public function setIsDefault(?bool $value): void {
        $this->isDefault = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the scheduleId property value. Schedule that applies to this team (ref: Schedule, ADR-0091)
     * @param string|null $value Value to set for the scheduleId property.
    */
    public function setScheduleId(?string $value): void {
        $this->scheduleId = $value;
    }

}
