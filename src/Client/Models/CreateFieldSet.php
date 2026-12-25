<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateFieldSet implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<FieldSetConditionRuleDto>|null $conditions The conditions property
    */
    private ?array $conditions = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var FieldSetDocumentIntakeDto|null $documentIntake Set to offer filling in the form from uploaded documents (ADR 0764).
    */
    private ?FieldSetDocumentIntakeDto $documentIntake = null;
    
    /**
     * @var CreateFieldSet_entityType|null $entityType Entity type this FieldSet applies to (null = general/any)
    */
    private ?CreateFieldSet_entityType $entityType = null;
    
    /**
     * @var array<FieldSetGroupDto>|null $groups The groups property
    */
    private ?array $groups = null;
    
    /**
     * @var bool|null $isTemplate If true, this is a platform template visible to all organizations
    */
    private ?bool $isTemplate = null;
    
    /**
     * @var array<FieldSetItemDto>|null $items The items property
    */
    private ?array $items = null;
    
    /**
     * @var array<CreateFieldSet_modules>|null $modules App-module scoping. Empty array means visible to all modules.
    */
    private ?array $modules = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var array<FieldSetRequireOneOfRuleDto>|null $requireOneOf One-of-required rules. A rule is satisfied when at least one of its keys has a non-empty answer. See ADR-0106 for the parity contract.
    */
    private ?array $requireOneOf = null;
    
    /**
     * @var array<FieldSetSectionDto>|null $sections The sections property
    */
    private ?array $sections = null;
    
    /**
     * @var CreateFieldSet_sourceRef|null $sourceRef The sourceRef property
    */
    private ?CreateFieldSet_sourceRef $sourceRef = null;
    
    /**
     * @var string|null $stageId Stage reference (Stage.id) for when this FieldSet becomes active (requires entityType when provided). Null or empty clears it.
    */
    private ?string $stageId = null;
    
    /**
     * @var CreateFieldSet_status|null $status The status property
    */
    private ?CreateFieldSet_status $status = null;
    
    /**
     * Instantiates a new CreateFieldSet and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setIsTemplate(false);
        $this->setStatus(new CreateFieldSet_status('draft'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateFieldSet
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateFieldSet {
        return new CreateFieldSet();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the conditions property value. The conditions property
     * @return array<FieldSetConditionRuleDto>|null
    */
    public function getConditions(): ?array {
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
     * Gets the documentIntake property value. Set to offer filling in the form from uploaded documents (ADR 0764).
     * @return FieldSetDocumentIntakeDto|null
    */
    public function getDocumentIntake(): ?FieldSetDocumentIntakeDto {
        return $this->documentIntake;
    }

    /**
     * Gets the entityType property value. Entity type this FieldSet applies to (null = general/any)
     * @return CreateFieldSet_entityType|null
    */
    public function getEntityType(): ?CreateFieldSet_entityType {
        return $this->entityType;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'conditions' => fn(ParseNode $n) => $o->setConditions($n->getCollectionOfObjectValues([FieldSetConditionRuleDto::class, 'createFromDiscriminatorValue'])),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'documentIntake' => fn(ParseNode $n) => $o->setDocumentIntake($n->getObjectValue([FieldSetDocumentIntakeDto::class, 'createFromDiscriminatorValue'])),
            'entityType' => fn(ParseNode $n) => $o->setEntityType($n->getEnumValue(CreateFieldSet_entityType::class)),
            'groups' => fn(ParseNode $n) => $o->setGroups($n->getCollectionOfObjectValues([FieldSetGroupDto::class, 'createFromDiscriminatorValue'])),
            'isTemplate' => fn(ParseNode $n) => $o->setIsTemplate($n->getBooleanValue()),
            'items' => fn(ParseNode $n) => $o->setItems($n->getCollectionOfObjectValues([FieldSetItemDto::class, 'createFromDiscriminatorValue'])),
            'modules' => fn(ParseNode $n) => $o->setModules($n->getCollectionOfEnumValues(CreateFieldSet_modules::class)),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'requireOneOf' => fn(ParseNode $n) => $o->setRequireOneOf($n->getCollectionOfObjectValues([FieldSetRequireOneOfRuleDto::class, 'createFromDiscriminatorValue'])),
            'sections' => fn(ParseNode $n) => $o->setSections($n->getCollectionOfObjectValues([FieldSetSectionDto::class, 'createFromDiscriminatorValue'])),
            'sourceRef' => fn(ParseNode $n) => $o->setSourceRef($n->getObjectValue([CreateFieldSet_sourceRef::class, 'createFromDiscriminatorValue'])),
            'stageId' => fn(ParseNode $n) => $o->setStageId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(CreateFieldSet_status::class)),
        ];
    }

    /**
     * Gets the groups property value. The groups property
     * @return array<FieldSetGroupDto>|null
    */
    public function getGroups(): ?array {
        return $this->groups;
    }

    /**
     * Gets the isTemplate property value. If true, this is a platform template visible to all organizations
     * @return bool|null
    */
    public function getIsTemplate(): ?bool {
        return $this->isTemplate;
    }

    /**
     * Gets the items property value. The items property
     * @return array<FieldSetItemDto>|null
    */
    public function getItems(): ?array {
        return $this->items;
    }

    /**
     * Gets the modules property value. App-module scoping. Empty array means visible to all modules.
     * @return array<CreateFieldSet_modules>|null
    */
    public function getModules(): ?array {
        return $this->modules;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the requireOneOf property value. One-of-required rules. A rule is satisfied when at least one of its keys has a non-empty answer. See ADR-0106 for the parity contract.
     * @return array<FieldSetRequireOneOfRuleDto>|null
    */
    public function getRequireOneOf(): ?array {
        return $this->requireOneOf;
    }

    /**
     * Gets the sections property value. The sections property
     * @return array<FieldSetSectionDto>|null
    */
    public function getSections(): ?array {
        return $this->sections;
    }

    /**
     * Gets the sourceRef property value. The sourceRef property
     * @return CreateFieldSet_sourceRef|null
    */
    public function getSourceRef(): ?CreateFieldSet_sourceRef {
        return $this->sourceRef;
    }

    /**
     * Gets the stageId property value. Stage reference (Stage.id) for when this FieldSet becomes active (requires entityType when provided). Null or empty clears it.
     * @return string|null
    */
    public function getStageId(): ?string {
        return $this->stageId;
    }

    /**
     * Gets the status property value. The status property
     * @return CreateFieldSet_status|null
    */
    public function getStatus(): ?CreateFieldSet_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('conditions', $this->getConditions());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeObjectValue('documentIntake', $this->getDocumentIntake());
        $writer->writeEnumValue('entityType', $this->getEntityType());
        $writer->writeCollectionOfObjectValues('groups', $this->getGroups());
        $writer->writeBooleanValue('isTemplate', $this->getIsTemplate());
        $writer->writeCollectionOfObjectValues('items', $this->getItems());
        $writer->writeCollectionOfEnumValues('modules', $this->getModules());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeCollectionOfObjectValues('requireOneOf', $this->getRequireOneOf());
        $writer->writeCollectionOfObjectValues('sections', $this->getSections());
        $writer->writeObjectValue('sourceRef', $this->getSourceRef());
        $writer->writeStringValue('stageId', $this->getStageId());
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
     * Sets the conditions property value. The conditions property
     * @param array<FieldSetConditionRuleDto>|null $value Value to set for the conditions property.
    */
    public function setConditions(?array $value): void {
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
     * Sets the documentIntake property value. Set to offer filling in the form from uploaded documents (ADR 0764).
     * @param FieldSetDocumentIntakeDto|null $value Value to set for the documentIntake property.
    */
    public function setDocumentIntake(?FieldSetDocumentIntakeDto $value): void {
        $this->documentIntake = $value;
    }

    /**
     * Sets the entityType property value. Entity type this FieldSet applies to (null = general/any)
     * @param CreateFieldSet_entityType|null $value Value to set for the entityType property.
    */
    public function setEntityType(?CreateFieldSet_entityType $value): void {
        $this->entityType = $value;
    }

    /**
     * Sets the groups property value. The groups property
     * @param array<FieldSetGroupDto>|null $value Value to set for the groups property.
    */
    public function setGroups(?array $value): void {
        $this->groups = $value;
    }

    /**
     * Sets the isTemplate property value. If true, this is a platform template visible to all organizations
     * @param bool|null $value Value to set for the isTemplate property.
    */
    public function setIsTemplate(?bool $value): void {
        $this->isTemplate = $value;
    }

    /**
     * Sets the items property value. The items property
     * @param array<FieldSetItemDto>|null $value Value to set for the items property.
    */
    public function setItems(?array $value): void {
        $this->items = $value;
    }

    /**
     * Sets the modules property value. App-module scoping. Empty array means visible to all modules.
     * @param array<CreateFieldSet_modules>|null $value Value to set for the modules property.
    */
    public function setModules(?array $value): void {
        $this->modules = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the requireOneOf property value. One-of-required rules. A rule is satisfied when at least one of its keys has a non-empty answer. See ADR-0106 for the parity contract.
     * @param array<FieldSetRequireOneOfRuleDto>|null $value Value to set for the requireOneOf property.
    */
    public function setRequireOneOf(?array $value): void {
        $this->requireOneOf = $value;
    }

    /**
     * Sets the sections property value. The sections property
     * @param array<FieldSetSectionDto>|null $value Value to set for the sections property.
    */
    public function setSections(?array $value): void {
        $this->sections = $value;
    }

    /**
     * Sets the sourceRef property value. The sourceRef property
     * @param CreateFieldSet_sourceRef|null $value Value to set for the sourceRef property.
    */
    public function setSourceRef(?CreateFieldSet_sourceRef $value): void {
        $this->sourceRef = $value;
    }

    /**
     * Sets the stageId property value. Stage reference (Stage.id) for when this FieldSet becomes active (requires entityType when provided). Null or empty clears it.
     * @param string|null $value Value to set for the stageId property.
    */
    public function setStageId(?string $value): void {
        $this->stageId = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param CreateFieldSet_status|null $value Value to set for the status property.
    */
    public function setStatus(?CreateFieldSet_status $value): void {
        $this->status = $value;
    }

}
