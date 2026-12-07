<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UpdateLead implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PostalAddressDto|null $address The lead's own address. Editing it never rewrites the linked Contact.
    */
    private ?PostalAddressDto $address = null;
    
    /**
     * @var string|null $agentId External agent assigned (may be outside org). Null unassigns.
    */
    private ?string $agentId = null;
    
    /**
     * @var string|null $assignedUserId Internal user assigned. Null unassigns.
    */
    private ?string $assignedUserId = null;
    
    /**
     * @var UpdateLeadContact|null $contact The contact property
    */
    private ?UpdateLeadContact $contact = null;
    
    /**
     * @var string|null $fieldSetId FieldSet ID
    */
    private ?string $fieldSetId = null;
    
    /**
     * @var string|null $lastSectionKey The lastSectionKey property
    */
    private ?string $lastSectionKey = null;
    
    /**
     * @var string|null $pipelineId Target pipeline, required only to MOVE the lead to a different pipeline. It must be the pipeline `stageId` belongs to. Omitting it keeps the lead in its current pipeline and rejects a stage from another one (422).
    */
    private ?string $pipelineId = null;
    
    /**
     * @var string|null $productCategoryId Optional ProductCategory ID representing what the prospect was looking for
    */
    private ?string $productCategoryId = null;
    
    /**
     * @var UpdateLeadSource|null $source The source property
    */
    private ?UpdateLeadSource $source = null;
    
    /**
     * @var string|null $stageId Stage ID
    */
    private ?string $stageId = null;
    
    /**
     * @var UpdateLead_state|null $state US state/territory abbreviation for routing
    */
    private ?UpdateLead_state $state = null;
    
    /**
     * @var string|null $timezone Canonical IANA timezone name for the lead. Empty or null clears it.
    */
    private ?string $timezone = null;
    
    /**
     * Instantiates a new UpdateLead and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateLead
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateLead {
        return new UpdateLead();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the address property value. The lead's own address. Editing it never rewrites the linked Contact.
     * @return PostalAddressDto|null
    */
    public function getAddress(): ?PostalAddressDto {
        return $this->address;
    }

    /**
     * Gets the agentId property value. External agent assigned (may be outside org). Null unassigns.
     * @return string|null
    */
    public function getAgentId(): ?string {
        return $this->agentId;
    }

    /**
     * Gets the assignedUserId property value. Internal user assigned. Null unassigns.
     * @return string|null
    */
    public function getAssignedUserId(): ?string {
        return $this->assignedUserId;
    }

    /**
     * Gets the contact property value. The contact property
     * @return UpdateLeadContact|null
    */
    public function getContact(): ?UpdateLeadContact {
        return $this->contact;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'address' => fn(ParseNode $n) => $o->setAddress($n->getObjectValue([PostalAddressDto::class, 'createFromDiscriminatorValue'])),
            'agentId' => fn(ParseNode $n) => $o->setAgentId($n->getStringValue()),
            'assignedUserId' => fn(ParseNode $n) => $o->setAssignedUserId($n->getStringValue()),
            'contact' => fn(ParseNode $n) => $o->setContact($n->getObjectValue([UpdateLeadContact::class, 'createFromDiscriminatorValue'])),
            'fieldSetId' => fn(ParseNode $n) => $o->setFieldSetId($n->getStringValue()),
            'lastSectionKey' => fn(ParseNode $n) => $o->setLastSectionKey($n->getStringValue()),
            'pipelineId' => fn(ParseNode $n) => $o->setPipelineId($n->getStringValue()),
            'productCategoryId' => fn(ParseNode $n) => $o->setProductCategoryId($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getObjectValue([UpdateLeadSource::class, 'createFromDiscriminatorValue'])),
            'stageId' => fn(ParseNode $n) => $o->setStageId($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(UpdateLead_state::class)),
            'timezone' => fn(ParseNode $n) => $o->setTimezone($n->getStringValue()),
        ];
    }

    /**
     * Gets the fieldSetId property value. FieldSet ID
     * @return string|null
    */
    public function getFieldSetId(): ?string {
        return $this->fieldSetId;
    }

    /**
     * Gets the lastSectionKey property value. The lastSectionKey property
     * @return string|null
    */
    public function getLastSectionKey(): ?string {
        return $this->lastSectionKey;
    }

    /**
     * Gets the pipelineId property value. Target pipeline, required only to MOVE the lead to a different pipeline. It must be the pipeline `stageId` belongs to. Omitting it keeps the lead in its current pipeline and rejects a stage from another one (422).
     * @return string|null
    */
    public function getPipelineId(): ?string {
        return $this->pipelineId;
    }

    /**
     * Gets the productCategoryId property value. Optional ProductCategory ID representing what the prospect was looking for
     * @return string|null
    */
    public function getProductCategoryId(): ?string {
        return $this->productCategoryId;
    }

    /**
     * Gets the source property value. The source property
     * @return UpdateLeadSource|null
    */
    public function getSource(): ?UpdateLeadSource {
        return $this->source;
    }

    /**
     * Gets the stageId property value. Stage ID
     * @return string|null
    */
    public function getStageId(): ?string {
        return $this->stageId;
    }

    /**
     * Gets the state property value. US state/territory abbreviation for routing
     * @return UpdateLead_state|null
    */
    public function getState(): ?UpdateLead_state {
        return $this->state;
    }

    /**
     * Gets the timezone property value. Canonical IANA timezone name for the lead. Empty or null clears it.
     * @return string|null
    */
    public function getTimezone(): ?string {
        return $this->timezone;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('address', $this->getAddress());
        $writer->writeStringValue('agentId', $this->getAgentId());
        $writer->writeStringValue('assignedUserId', $this->getAssignedUserId());
        $writer->writeObjectValue('contact', $this->getContact());
        $writer->writeStringValue('fieldSetId', $this->getFieldSetId());
        $writer->writeStringValue('lastSectionKey', $this->getLastSectionKey());
        $writer->writeStringValue('pipelineId', $this->getPipelineId());
        $writer->writeStringValue('productCategoryId', $this->getProductCategoryId());
        $writer->writeObjectValue('source', $this->getSource());
        $writer->writeStringValue('stageId', $this->getStageId());
        $writer->writeEnumValue('state', $this->getState());
        $writer->writeStringValue('timezone', $this->getTimezone());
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
     * Sets the address property value. The lead's own address. Editing it never rewrites the linked Contact.
     * @param PostalAddressDto|null $value Value to set for the address property.
    */
    public function setAddress(?PostalAddressDto $value): void {
        $this->address = $value;
    }

    /**
     * Sets the agentId property value. External agent assigned (may be outside org). Null unassigns.
     * @param string|null $value Value to set for the agentId property.
    */
    public function setAgentId(?string $value): void {
        $this->agentId = $value;
    }

    /**
     * Sets the assignedUserId property value. Internal user assigned. Null unassigns.
     * @param string|null $value Value to set for the assignedUserId property.
    */
    public function setAssignedUserId(?string $value): void {
        $this->assignedUserId = $value;
    }

    /**
     * Sets the contact property value. The contact property
     * @param UpdateLeadContact|null $value Value to set for the contact property.
    */
    public function setContact(?UpdateLeadContact $value): void {
        $this->contact = $value;
    }

    /**
     * Sets the fieldSetId property value. FieldSet ID
     * @param string|null $value Value to set for the fieldSetId property.
    */
    public function setFieldSetId(?string $value): void {
        $this->fieldSetId = $value;
    }

    /**
     * Sets the lastSectionKey property value. The lastSectionKey property
     * @param string|null $value Value to set for the lastSectionKey property.
    */
    public function setLastSectionKey(?string $value): void {
        $this->lastSectionKey = $value;
    }

    /**
     * Sets the pipelineId property value. Target pipeline, required only to MOVE the lead to a different pipeline. It must be the pipeline `stageId` belongs to. Omitting it keeps the lead in its current pipeline and rejects a stage from another one (422).
     * @param string|null $value Value to set for the pipelineId property.
    */
    public function setPipelineId(?string $value): void {
        $this->pipelineId = $value;
    }

    /**
     * Sets the productCategoryId property value. Optional ProductCategory ID representing what the prospect was looking for
     * @param string|null $value Value to set for the productCategoryId property.
    */
    public function setProductCategoryId(?string $value): void {
        $this->productCategoryId = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param UpdateLeadSource|null $value Value to set for the source property.
    */
    public function setSource(?UpdateLeadSource $value): void {
        $this->source = $value;
    }

    /**
     * Sets the stageId property value. Stage ID
     * @param string|null $value Value to set for the stageId property.
    */
    public function setStageId(?string $value): void {
        $this->stageId = $value;
    }

    /**
     * Sets the state property value. US state/territory abbreviation for routing
     * @param UpdateLead_state|null $value Value to set for the state property.
    */
    public function setState(?UpdateLead_state $value): void {
        $this->state = $value;
    }

    /**
     * Sets the timezone property value. Canonical IANA timezone name for the lead. Empty or null clears it.
     * @param string|null $value Value to set for the timezone property.
    */
    public function setTimezone(?string $value): void {
        $this->timezone = $value;
    }

}
