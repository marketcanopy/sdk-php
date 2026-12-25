<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FieldSet implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $archivedAt When this record was archived
    */
    private ?DateTime $archivedAt = null;
    
    /**
     * @var string|null $archivedBy User who archived this record
    */
    private ?string $archivedBy = null;
    
    /**
     * @var string|null $baseFieldSetId If forked from a template, reference to the original
    */
    private ?string $baseFieldSetId = null;
    
    /**
     * @var float|null $baseVersion Version/timestamp of base template when forked
    */
    private ?float $baseVersion = null;
    
    /**
     * @var array<FieldSetConditionRule>|null $conditions The conditions property
    */
    private ?array $conditions = null;
    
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
     * @var FieldSetDocumentIntake|null $documentIntake Set to offer filling in the form from uploaded documents. Absent means the form is only filled in by hand.
    */
    private ?FieldSetDocumentIntake $documentIntake = null;
    
    /**
     * @var FieldSet_entityType|null $entityType Entity type this FieldSet applies to (null = general/any)
    */
    private ?FieldSet_entityType $entityType = null;
    
    /**
     * @var array<FieldSetGroup>|null $groups The groups property
    */
    private ?array $groups = null;
    
    /**
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $isTemplate If true, this is a platform template visible to all organizations
    */
    private ?bool $isTemplate = null;
    
    /**
     * @var array<FieldSetItem>|null $items The items property
    */
    private ?array $items = null;
    
    /**
     * @var array<FieldSet_modules>|null $modules App-module scoping. Empty array means visible to all modules.
    */
    private ?array $modules = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $organizationId Owner organization. Null = platform-owned template
    */
    private ?string $organizationId = null;
    
    /**
     * @var array<FieldSetRequireOneOfRule>|null $requireOneOf One-of-required rules. Each rule is satisfied when at least one of its keys has a non-empty answer. Lets a form require exactly one of a set of fields (e.g. an existing license number OR a new-application fee number) without marking either individually required.
    */
    private ?array $requireOneOf = null;
    
    /**
     * @var array<FieldSetSection>|null $sections The sections property
    */
    private ?array $sections = null;
    
    /**
     * @var FieldSet_sourceRef|null $sourceRef The sourceRef property
    */
    private ?FieldSet_sourceRef $sourceRef = null;
    
    /**
     * @var Stage|null $stage Populated stage details (only present when include=stage is requested)
    */
    private ?Stage $stage = null;
    
    /**
     * @var string|null $stageId Stage reference (Stage.id) for when this FieldSet becomes active
    */
    private ?string $stageId = null;
    
    /**
     * @var FieldSet_status|null $status The status property
    */
    private ?FieldSet_status $status = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * Instantiates a new FieldSet and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setIsTemplate(false);
        $this->setStatus(new FieldSet_status('draft'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FieldSet
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FieldSet {
        return new FieldSet();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the archivedAt property value. When this record was archived
     * @return DateTime|null
    */
    public function getArchivedAt(): ?DateTime {
        return $this->archivedAt;
    }

    /**
     * Gets the archivedBy property value. User who archived this record
     * @return string|null
    */
    public function getArchivedBy(): ?string {
        return $this->archivedBy;
    }

    /**
     * Gets the baseFieldSetId property value. If forked from a template, reference to the original
     * @return string|null
    */
    public function getBaseFieldSetId(): ?string {
        return $this->baseFieldSetId;
    }

    /**
     * Gets the baseVersion property value. Version/timestamp of base template when forked
     * @return float|null
    */
    public function getBaseVersion(): ?float {
        return $this->baseVersion;
    }

    /**
     * Gets the conditions property value. The conditions property
     * @return array<FieldSetConditionRule>|null
    */
    public function getConditions(): ?array {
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
     * Gets the documentIntake property value. Set to offer filling in the form from uploaded documents. Absent means the form is only filled in by hand.
     * @return FieldSetDocumentIntake|null
    */
    public function getDocumentIntake(): ?FieldSetDocumentIntake {
        return $this->documentIntake;
    }

    /**
     * Gets the entityType property value. Entity type this FieldSet applies to (null = general/any)
     * @return FieldSet_entityType|null
    */
    public function getEntityType(): ?FieldSet_entityType {
        return $this->entityType;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'archivedAt' => fn(ParseNode $n) => $o->setArchivedAt($n->getDateTimeValue()),
            'archivedBy' => fn(ParseNode $n) => $o->setArchivedBy($n->getStringValue()),
            'baseFieldSetId' => fn(ParseNode $n) => $o->setBaseFieldSetId($n->getStringValue()),
            'baseVersion' => fn(ParseNode $n) => $o->setBaseVersion($n->getFloatValue()),
            'conditions' => fn(ParseNode $n) => $o->setConditions($n->getCollectionOfObjectValues([FieldSetConditionRule::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'documentIntake' => fn(ParseNode $n) => $o->setDocumentIntake($n->getObjectValue([FieldSetDocumentIntake::class, 'createFromDiscriminatorValue'])),
            'entityType' => fn(ParseNode $n) => $o->setEntityType($n->getEnumValue(FieldSet_entityType::class)),
            'groups' => fn(ParseNode $n) => $o->setGroups($n->getCollectionOfObjectValues([FieldSetGroup::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isTemplate' => fn(ParseNode $n) => $o->setIsTemplate($n->getBooleanValue()),
            'items' => fn(ParseNode $n) => $o->setItems($n->getCollectionOfObjectValues([FieldSetItem::class, 'createFromDiscriminatorValue'])),
            'modules' => fn(ParseNode $n) => $o->setModules($n->getCollectionOfEnumValues(FieldSet_modules::class)),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'requireOneOf' => fn(ParseNode $n) => $o->setRequireOneOf($n->getCollectionOfObjectValues([FieldSetRequireOneOfRule::class, 'createFromDiscriminatorValue'])),
            'sections' => fn(ParseNode $n) => $o->setSections($n->getCollectionOfObjectValues([FieldSetSection::class, 'createFromDiscriminatorValue'])),
            'sourceRef' => fn(ParseNode $n) => $o->setSourceRef($n->getObjectValue([FieldSet_sourceRef::class, 'createFromDiscriminatorValue'])),
            'stage' => fn(ParseNode $n) => $o->setStage($n->getObjectValue([Stage::class, 'createFromDiscriminatorValue'])),
            'stageId' => fn(ParseNode $n) => $o->setStageId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(FieldSet_status::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedBy' => fn(ParseNode $n) => $o->setUpdatedBy($n->getStringValue()),
        ];
    }

    /**
     * Gets the groups property value. The groups property
     * @return array<FieldSetGroup>|null
    */
    public function getGroups(): ?array {
        return $this->groups;
    }

    /**
     * Gets the id property value. Unique identifier
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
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
     * @return array<FieldSetItem>|null
    */
    public function getItems(): ?array {
        return $this->items;
    }

    /**
     * Gets the modules property value. App-module scoping. Empty array means visible to all modules.
     * @return array<FieldSet_modules>|null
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
     * Gets the organizationId property value. Owner organization. Null = platform-owned template
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the requireOneOf property value. One-of-required rules. Each rule is satisfied when at least one of its keys has a non-empty answer. Lets a form require exactly one of a set of fields (e.g. an existing license number OR a new-application fee number) without marking either individually required.
     * @return array<FieldSetRequireOneOfRule>|null
    */
    public function getRequireOneOf(): ?array {
        return $this->requireOneOf;
    }

    /**
     * Gets the sections property value. The sections property
     * @return array<FieldSetSection>|null
    */
    public function getSections(): ?array {
        return $this->sections;
    }

    /**
     * Gets the sourceRef property value. The sourceRef property
     * @return FieldSet_sourceRef|null
    */
    public function getSourceRef(): ?FieldSet_sourceRef {
        return $this->sourceRef;
    }

    /**
     * Gets the stage property value. Populated stage details (only present when include=stage is requested)
     * @return Stage|null
    */
    public function getStage(): ?Stage {
        return $this->stage;
    }

    /**
     * Gets the stageId property value. Stage reference (Stage.id) for when this FieldSet becomes active
     * @return string|null
    */
    public function getStageId(): ?string {
        return $this->stageId;
    }

    /**
     * Gets the status property value. The status property
     * @return FieldSet_status|null
    */
    public function getStatus(): ?FieldSet_status {
        return $this->status;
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
        $writer->writeDateTimeValue('archivedAt', $this->getArchivedAt());
        $writer->writeStringValue('archivedBy', $this->getArchivedBy());
        $writer->writeStringValue('baseFieldSetId', $this->getBaseFieldSetId());
        $writer->writeFloatValue('baseVersion', $this->getBaseVersion());
        $writer->writeCollectionOfObjectValues('conditions', $this->getConditions());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeObjectValue('documentIntake', $this->getDocumentIntake());
        $writer->writeEnumValue('entityType', $this->getEntityType());
        $writer->writeCollectionOfObjectValues('groups', $this->getGroups());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isTemplate', $this->getIsTemplate());
        $writer->writeCollectionOfObjectValues('items', $this->getItems());
        $writer->writeCollectionOfEnumValues('modules', $this->getModules());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeCollectionOfObjectValues('requireOneOf', $this->getRequireOneOf());
        $writer->writeCollectionOfObjectValues('sections', $this->getSections());
        $writer->writeObjectValue('sourceRef', $this->getSourceRef());
        $writer->writeObjectValue('stage', $this->getStage());
        $writer->writeStringValue('stageId', $this->getStageId());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the archivedAt property value. When this record was archived
     * @param DateTime|null $value Value to set for the archivedAt property.
    */
    public function setArchivedAt(?DateTime $value): void {
        $this->archivedAt = $value;
    }

    /**
     * Sets the archivedBy property value. User who archived this record
     * @param string|null $value Value to set for the archivedBy property.
    */
    public function setArchivedBy(?string $value): void {
        $this->archivedBy = $value;
    }

    /**
     * Sets the baseFieldSetId property value. If forked from a template, reference to the original
     * @param string|null $value Value to set for the baseFieldSetId property.
    */
    public function setBaseFieldSetId(?string $value): void {
        $this->baseFieldSetId = $value;
    }

    /**
     * Sets the baseVersion property value. Version/timestamp of base template when forked
     * @param float|null $value Value to set for the baseVersion property.
    */
    public function setBaseVersion(?float $value): void {
        $this->baseVersion = $value;
    }

    /**
     * Sets the conditions property value. The conditions property
     * @param array<FieldSetConditionRule>|null $value Value to set for the conditions property.
    */
    public function setConditions(?array $value): void {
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
     * Sets the documentIntake property value. Set to offer filling in the form from uploaded documents. Absent means the form is only filled in by hand.
     * @param FieldSetDocumentIntake|null $value Value to set for the documentIntake property.
    */
    public function setDocumentIntake(?FieldSetDocumentIntake $value): void {
        $this->documentIntake = $value;
    }

    /**
     * Sets the entityType property value. Entity type this FieldSet applies to (null = general/any)
     * @param FieldSet_entityType|null $value Value to set for the entityType property.
    */
    public function setEntityType(?FieldSet_entityType $value): void {
        $this->entityType = $value;
    }

    /**
     * Sets the groups property value. The groups property
     * @param array<FieldSetGroup>|null $value Value to set for the groups property.
    */
    public function setGroups(?array $value): void {
        $this->groups = $value;
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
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
     * @param array<FieldSetItem>|null $value Value to set for the items property.
    */
    public function setItems(?array $value): void {
        $this->items = $value;
    }

    /**
     * Sets the modules property value. App-module scoping. Empty array means visible to all modules.
     * @param array<FieldSet_modules>|null $value Value to set for the modules property.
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
     * Sets the organizationId property value. Owner organization. Null = platform-owned template
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the requireOneOf property value. One-of-required rules. Each rule is satisfied when at least one of its keys has a non-empty answer. Lets a form require exactly one of a set of fields (e.g. an existing license number OR a new-application fee number) without marking either individually required.
     * @param array<FieldSetRequireOneOfRule>|null $value Value to set for the requireOneOf property.
    */
    public function setRequireOneOf(?array $value): void {
        $this->requireOneOf = $value;
    }

    /**
     * Sets the sections property value. The sections property
     * @param array<FieldSetSection>|null $value Value to set for the sections property.
    */
    public function setSections(?array $value): void {
        $this->sections = $value;
    }

    /**
     * Sets the sourceRef property value. The sourceRef property
     * @param FieldSet_sourceRef|null $value Value to set for the sourceRef property.
    */
    public function setSourceRef(?FieldSet_sourceRef $value): void {
        $this->sourceRef = $value;
    }

    /**
     * Sets the stage property value. Populated stage details (only present when include=stage is requested)
     * @param Stage|null $value Value to set for the stage property.
    */
    public function setStage(?Stage $value): void {
        $this->stage = $value;
    }

    /**
     * Sets the stageId property value. Stage reference (Stage.id) for when this FieldSet becomes active
     * @param string|null $value Value to set for the stageId property.
    */
    public function setStageId(?string $value): void {
        $this->stageId = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param FieldSet_status|null $value Value to set for the status property.
    */
    public function setStatus(?FieldSet_status $value): void {
        $this->status = $value;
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
