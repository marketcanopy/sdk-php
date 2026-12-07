<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateLead implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var PostalAddressDto|null $address Structured address captured at intake. When omitted, the resolved Contact's address is snapshotted onto the lead; when given and the Contact has none, it backfills the Contact.
    */
    private ?PostalAddressDto $address = null;
    
    /**
     * @var string|null $agentId External agent assigned (may be outside org)
    */
    private ?string $agentId = null;
    
    /**
     * @var CreateLead_answers|null $answers The answers property
    */
    private ?CreateLead_answers $answers = null;
    
    /**
     * @var string|null $assignedUserId Internal user assigned
    */
    private ?string $assignedUserId = null;
    
    /**
     * @var SubmissionContact|null $contact The contact property
    */
    private ?SubmissionContact $contact = null;
    
    /**
     * @var string|null $fieldSetId FieldSet ID
    */
    private ?string $fieldSetId = null;
    
    /**
     * @var string|null $lastSectionKey The lastSectionKey property
    */
    private ?string $lastSectionKey = null;
    
    /**
     * @var string|null $pipelineId Pipeline this lead belongs to. If omitted, the organization default lead pipeline is used. If both this and `stageId` are given they must agree (422).
    */
    private ?string $pipelineId = null;
    
    /**
     * @var string|null $productCategoryId Optional ProductCategory ID representing what the prospect was looking for
    */
    private ?string $productCategoryId = null;
    
    /**
     * @var string|null $siteId Site ID for this lead (must belong to the organization).
    */
    private ?string $siteId = null;
    
    /**
     * @var SubmissionSource|null $source The source property
    */
    private ?SubmissionSource $source = null;
    
    /**
     * @var string|null $stageId Optional stageId override. If omitted, the default stage of the resolved pipeline is used.
    */
    private ?string $stageId = null;
    
    /**
     * @var CreateLead_state|null $state US state/territory abbreviation for routing
    */
    private ?CreateLead_state $state = null;
    
    /**
     * @var string|null $timezone Canonical IANA timezone name for the lead
    */
    private ?string $timezone = null;
    
    /**
     * @var string|null $zip US ZIP code (stored as a string) for routing/search
    */
    private ?string $zip = null;
    
    /**
     * Instantiates a new CreateLead and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateLead
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateLead {
        return new CreateLead();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the address property value. Structured address captured at intake. When omitted, the resolved Contact's address is snapshotted onto the lead; when given and the Contact has none, it backfills the Contact.
     * @return PostalAddressDto|null
    */
    public function getAddress(): ?PostalAddressDto {
        return $this->address;
    }

    /**
     * Gets the agentId property value. External agent assigned (may be outside org)
     * @return string|null
    */
    public function getAgentId(): ?string {
        return $this->agentId;
    }

    /**
     * Gets the answers property value. The answers property
     * @return CreateLead_answers|null
    */
    public function getAnswers(): ?CreateLead_answers {
        return $this->answers;
    }

    /**
     * Gets the assignedUserId property value. Internal user assigned
     * @return string|null
    */
    public function getAssignedUserId(): ?string {
        return $this->assignedUserId;
    }

    /**
     * Gets the contact property value. The contact property
     * @return SubmissionContact|null
    */
    public function getContact(): ?SubmissionContact {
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
            'answers' => fn(ParseNode $n) => $o->setAnswers($n->getObjectValue([CreateLead_answers::class, 'createFromDiscriminatorValue'])),
            'assignedUserId' => fn(ParseNode $n) => $o->setAssignedUserId($n->getStringValue()),
            'contact' => fn(ParseNode $n) => $o->setContact($n->getObjectValue([SubmissionContact::class, 'createFromDiscriminatorValue'])),
            'fieldSetId' => fn(ParseNode $n) => $o->setFieldSetId($n->getStringValue()),
            'lastSectionKey' => fn(ParseNode $n) => $o->setLastSectionKey($n->getStringValue()),
            'pipelineId' => fn(ParseNode $n) => $o->setPipelineId($n->getStringValue()),
            'productCategoryId' => fn(ParseNode $n) => $o->setProductCategoryId($n->getStringValue()),
            'siteId' => fn(ParseNode $n) => $o->setSiteId($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getObjectValue([SubmissionSource::class, 'createFromDiscriminatorValue'])),
            'stageId' => fn(ParseNode $n) => $o->setStageId($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(CreateLead_state::class)),
            'timezone' => fn(ParseNode $n) => $o->setTimezone($n->getStringValue()),
            'zip' => fn(ParseNode $n) => $o->setZip($n->getStringValue()),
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
     * Gets the pipelineId property value. Pipeline this lead belongs to. If omitted, the organization default lead pipeline is used. If both this and `stageId` are given they must agree (422).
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
     * Gets the siteId property value. Site ID for this lead (must belong to the organization).
     * @return string|null
    */
    public function getSiteId(): ?string {
        return $this->siteId;
    }

    /**
     * Gets the source property value. The source property
     * @return SubmissionSource|null
    */
    public function getSource(): ?SubmissionSource {
        return $this->source;
    }

    /**
     * Gets the stageId property value. Optional stageId override. If omitted, the default stage of the resolved pipeline is used.
     * @return string|null
    */
    public function getStageId(): ?string {
        return $this->stageId;
    }

    /**
     * Gets the state property value. US state/territory abbreviation for routing
     * @return CreateLead_state|null
    */
    public function getState(): ?CreateLead_state {
        return $this->state;
    }

    /**
     * Gets the timezone property value. Canonical IANA timezone name for the lead
     * @return string|null
    */
    public function getTimezone(): ?string {
        return $this->timezone;
    }

    /**
     * Gets the zip property value. US ZIP code (stored as a string) for routing/search
     * @return string|null
    */
    public function getZip(): ?string {
        return $this->zip;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('address', $this->getAddress());
        $writer->writeStringValue('agentId', $this->getAgentId());
        $writer->writeObjectValue('answers', $this->getAnswers());
        $writer->writeStringValue('assignedUserId', $this->getAssignedUserId());
        $writer->writeObjectValue('contact', $this->getContact());
        $writer->writeStringValue('fieldSetId', $this->getFieldSetId());
        $writer->writeStringValue('lastSectionKey', $this->getLastSectionKey());
        $writer->writeStringValue('pipelineId', $this->getPipelineId());
        $writer->writeStringValue('productCategoryId', $this->getProductCategoryId());
        $writer->writeStringValue('siteId', $this->getSiteId());
        $writer->writeObjectValue('source', $this->getSource());
        $writer->writeStringValue('stageId', $this->getStageId());
        $writer->writeEnumValue('state', $this->getState());
        $writer->writeStringValue('timezone', $this->getTimezone());
        $writer->writeStringValue('zip', $this->getZip());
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
     * Sets the address property value. Structured address captured at intake. When omitted, the resolved Contact's address is snapshotted onto the lead; when given and the Contact has none, it backfills the Contact.
     * @param PostalAddressDto|null $value Value to set for the address property.
    */
    public function setAddress(?PostalAddressDto $value): void {
        $this->address = $value;
    }

    /**
     * Sets the agentId property value. External agent assigned (may be outside org)
     * @param string|null $value Value to set for the agentId property.
    */
    public function setAgentId(?string $value): void {
        $this->agentId = $value;
    }

    /**
     * Sets the answers property value. The answers property
     * @param CreateLead_answers|null $value Value to set for the answers property.
    */
    public function setAnswers(?CreateLead_answers $value): void {
        $this->answers = $value;
    }

    /**
     * Sets the assignedUserId property value. Internal user assigned
     * @param string|null $value Value to set for the assignedUserId property.
    */
    public function setAssignedUserId(?string $value): void {
        $this->assignedUserId = $value;
    }

    /**
     * Sets the contact property value. The contact property
     * @param SubmissionContact|null $value Value to set for the contact property.
    */
    public function setContact(?SubmissionContact $value): void {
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
     * Sets the pipelineId property value. Pipeline this lead belongs to. If omitted, the organization default lead pipeline is used. If both this and `stageId` are given they must agree (422).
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
     * Sets the siteId property value. Site ID for this lead (must belong to the organization).
     * @param string|null $value Value to set for the siteId property.
    */
    public function setSiteId(?string $value): void {
        $this->siteId = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param SubmissionSource|null $value Value to set for the source property.
    */
    public function setSource(?SubmissionSource $value): void {
        $this->source = $value;
    }

    /**
     * Sets the stageId property value. Optional stageId override. If omitted, the default stage of the resolved pipeline is used.
     * @param string|null $value Value to set for the stageId property.
    */
    public function setStageId(?string $value): void {
        $this->stageId = $value;
    }

    /**
     * Sets the state property value. US state/territory abbreviation for routing
     * @param CreateLead_state|null $value Value to set for the state property.
    */
    public function setState(?CreateLead_state $value): void {
        $this->state = $value;
    }

    /**
     * Sets the timezone property value. Canonical IANA timezone name for the lead
     * @param string|null $value Value to set for the timezone property.
    */
    public function setTimezone(?string $value): void {
        $this->timezone = $value;
    }

    /**
     * Sets the zip property value. US ZIP code (stored as a string) for routing/search
     * @param string|null $value Value to set for the zip property.
    */
    public function setZip(?string $value): void {
        $this->zip = $value;
    }

}
