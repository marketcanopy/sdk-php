<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PipelineResponseDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $countsAgainstQuota Whether creating another pipeline consumes the plan's `crm.pipelines` quantity. System pipelines never do.
    */
    private ?bool $countsAgainstQuota = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var PipelineResponseDto_entityType|null $entityType The entityType property
    */
    private ?PipelineResponseDto_entityType $entityType = null;
    
    /**
     * @var string|null $id Pipeline id
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $isDefault Whether new records land here
    */
    private ?bool $isDefault = null;
    
    /**
     * @var string|null $key The key property
    */
    private ?string $key = null;
    
    /**
     * @var PipelineResponseDto_kind|null $kind Derived from `organizationId`, not stored: a system pipeline is code-owned and immutable.
    */
    private ?PipelineResponseDto_kind $kind = null;
    
    /**
     * @var PipelineResponseDto_moduleScope|null $moduleScope Module this pipeline is scoped to; absent means global
    */
    private ?PipelineResponseDto_moduleScope $moduleScope = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var float|null $order The order property
    */
    private ?float $order = null;
    
    /**
     * Instantiates a new PipelineResponseDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PipelineResponseDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PipelineResponseDto {
        return new PipelineResponseDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the countsAgainstQuota property value. Whether creating another pipeline consumes the plan's `crm.pipelines` quantity. System pipelines never do.
     * @return bool|null
    */
    public function getCountsAgainstQuota(): ?bool {
        return $this->countsAgainstQuota;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the entityType property value. The entityType property
     * @return PipelineResponseDto_entityType|null
    */
    public function getEntityType(): ?PipelineResponseDto_entityType {
        return $this->entityType;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'countsAgainstQuota' => fn(ParseNode $n) => $o->setCountsAgainstQuota($n->getBooleanValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'entityType' => fn(ParseNode $n) => $o->setEntityType($n->getEnumValue(PipelineResponseDto_entityType::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'isDefault' => fn(ParseNode $n) => $o->setIsDefault($n->getBooleanValue()),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(PipelineResponseDto_kind::class)),
            'moduleScope' => fn(ParseNode $n) => $o->setModuleScope($n->getObjectValue([PipelineResponseDto_moduleScope::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'order' => fn(ParseNode $n) => $o->setOrder($n->getFloatValue()),
        ];
    }

    /**
     * Gets the id property value. Pipeline id
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the isDefault property value. Whether new records land here
     * @return bool|null
    */
    public function getIsDefault(): ?bool {
        return $this->isDefault;
    }

    /**
     * Gets the key property value. The key property
     * @return string|null
    */
    public function getKey(): ?string {
        return $this->key;
    }

    /**
     * Gets the kind property value. Derived from `organizationId`, not stored: a system pipeline is code-owned and immutable.
     * @return PipelineResponseDto_kind|null
    */
    public function getKind(): ?PipelineResponseDto_kind {
        return $this->kind;
    }

    /**
     * Gets the moduleScope property value. Module this pipeline is scoped to; absent means global
     * @return PipelineResponseDto_moduleScope|null
    */
    public function getModuleScope(): ?PipelineResponseDto_moduleScope {
        return $this->moduleScope;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the order property value. The order property
     * @return float|null
    */
    public function getOrder(): ?float {
        return $this->order;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('countsAgainstQuota', $this->getCountsAgainstQuota());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeEnumValue('entityType', $this->getEntityType());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('isDefault', $this->getIsDefault());
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeObjectValue('moduleScope', $this->getModuleScope());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('order', $this->getOrder());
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
     * Sets the countsAgainstQuota property value. Whether creating another pipeline consumes the plan's `crm.pipelines` quantity. System pipelines never do.
     * @param bool|null $value Value to set for the countsAgainstQuota property.
    */
    public function setCountsAgainstQuota(?bool $value): void {
        $this->countsAgainstQuota = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the entityType property value. The entityType property
     * @param PipelineResponseDto_entityType|null $value Value to set for the entityType property.
    */
    public function setEntityType(?PipelineResponseDto_entityType $value): void {
        $this->entityType = $value;
    }

    /**
     * Sets the id property value. Pipeline id
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the isDefault property value. Whether new records land here
     * @param bool|null $value Value to set for the isDefault property.
    */
    public function setIsDefault(?bool $value): void {
        $this->isDefault = $value;
    }

    /**
     * Sets the key property value. The key property
     * @param string|null $value Value to set for the key property.
    */
    public function setKey(?string $value): void {
        $this->key = $value;
    }

    /**
     * Sets the kind property value. Derived from `organizationId`, not stored: a system pipeline is code-owned and immutable.
     * @param PipelineResponseDto_kind|null $value Value to set for the kind property.
    */
    public function setKind(?PipelineResponseDto_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the moduleScope property value. Module this pipeline is scoped to; absent means global
     * @param PipelineResponseDto_moduleScope|null $value Value to set for the moduleScope property.
    */
    public function setModuleScope(?PipelineResponseDto_moduleScope $value): void {
        $this->moduleScope = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the order property value. The order property
     * @param float|null $value Value to set for the order property.
    */
    public function setOrder(?float $value): void {
        $this->order = $value;
    }

}
