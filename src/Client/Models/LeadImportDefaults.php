<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class LeadImportDefaults implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $agentId The agentId property
    */
    private ?string $agentId = null;
    
    /**
     * @var LeadImportDefaults_answers|null $answers The answers property
    */
    private ?LeadImportDefaults_answers $answers = null;
    
    /**
     * @var string|null $assignedUserId The assignedUserId property
    */
    private ?string $assignedUserId = null;
    
    /**
     * @var string|null $fieldSetId The fieldSetId property
    */
    private ?string $fieldSetId = null;
    
    /**
     * @var string|null $lastSectionKey The lastSectionKey property
    */
    private ?string $lastSectionKey = null;
    
    /**
     * @var LeadImportDefaults_module|null $module The module property
    */
    private ?LeadImportDefaults_module $module = null;
    
    /**
     * @var string|null $pipelineId Destination lead pipeline
    */
    private ?string $pipelineId = null;
    
    /**
     * @var string|null $productCategoryId The productCategoryId property
    */
    private ?string $productCategoryId = null;
    
    /**
     * @var string|null $siteId The siteId property
    */
    private ?string $siteId = null;
    
    /**
     * @var string|null $stageId Destination lead stage in pipelineId
    */
    private ?string $stageId = null;
    
    /**
     * @var LeadImportDefaults_state|null $state The state property
    */
    private ?LeadImportDefaults_state $state = null;
    
    /**
     * @var string|null $timezone Canonical IANA timezone used when the row is empty
    */
    private ?string $timezone = null;
    
    /**
     * @var string|null $zip The zip property
    */
    private ?string $zip = null;
    
    /**
     * Instantiates a new LeadImportDefaults and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return LeadImportDefaults
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): LeadImportDefaults {
        return new LeadImportDefaults();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the agentId property value. The agentId property
     * @return string|null
    */
    public function getAgentId(): ?string {
        return $this->agentId;
    }

    /**
     * Gets the answers property value. The answers property
     * @return LeadImportDefaults_answers|null
    */
    public function getAnswers(): ?LeadImportDefaults_answers {
        return $this->answers;
    }

    /**
     * Gets the assignedUserId property value. The assignedUserId property
     * @return string|null
    */
    public function getAssignedUserId(): ?string {
        return $this->assignedUserId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'agentId' => fn(ParseNode $n) => $o->setAgentId($n->getStringValue()),
            'answers' => fn(ParseNode $n) => $o->setAnswers($n->getObjectValue([LeadImportDefaults_answers::class, 'createFromDiscriminatorValue'])),
            'assignedUserId' => fn(ParseNode $n) => $o->setAssignedUserId($n->getStringValue()),
            'fieldSetId' => fn(ParseNode $n) => $o->setFieldSetId($n->getStringValue()),
            'lastSectionKey' => fn(ParseNode $n) => $o->setLastSectionKey($n->getStringValue()),
            'module' => fn(ParseNode $n) => $o->setModule($n->getEnumValue(LeadImportDefaults_module::class)),
            'pipelineId' => fn(ParseNode $n) => $o->setPipelineId($n->getStringValue()),
            'productCategoryId' => fn(ParseNode $n) => $o->setProductCategoryId($n->getStringValue()),
            'siteId' => fn(ParseNode $n) => $o->setSiteId($n->getStringValue()),
            'stageId' => fn(ParseNode $n) => $o->setStageId($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(LeadImportDefaults_state::class)),
            'timezone' => fn(ParseNode $n) => $o->setTimezone($n->getStringValue()),
            'zip' => fn(ParseNode $n) => $o->setZip($n->getStringValue()),
        ];
    }

    /**
     * Gets the fieldSetId property value. The fieldSetId property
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
     * Gets the module property value. The module property
     * @return LeadImportDefaults_module|null
    */
    public function getModule(): ?LeadImportDefaults_module {
        return $this->module;
    }

    /**
     * Gets the pipelineId property value. Destination lead pipeline
     * @return string|null
    */
    public function getPipelineId(): ?string {
        return $this->pipelineId;
    }

    /**
     * Gets the productCategoryId property value. The productCategoryId property
     * @return string|null
    */
    public function getProductCategoryId(): ?string {
        return $this->productCategoryId;
    }

    /**
     * Gets the siteId property value. The siteId property
     * @return string|null
    */
    public function getSiteId(): ?string {
        return $this->siteId;
    }

    /**
     * Gets the stageId property value. Destination lead stage in pipelineId
     * @return string|null
    */
    public function getStageId(): ?string {
        return $this->stageId;
    }

    /**
     * Gets the state property value. The state property
     * @return LeadImportDefaults_state|null
    */
    public function getState(): ?LeadImportDefaults_state {
        return $this->state;
    }

    /**
     * Gets the timezone property value. Canonical IANA timezone used when the row is empty
     * @return string|null
    */
    public function getTimezone(): ?string {
        return $this->timezone;
    }

    /**
     * Gets the zip property value. The zip property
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
        $writer->writeStringValue('agentId', $this->getAgentId());
        $writer->writeObjectValue('answers', $this->getAnswers());
        $writer->writeStringValue('assignedUserId', $this->getAssignedUserId());
        $writer->writeStringValue('fieldSetId', $this->getFieldSetId());
        $writer->writeStringValue('lastSectionKey', $this->getLastSectionKey());
        $writer->writeEnumValue('module', $this->getModule());
        $writer->writeStringValue('pipelineId', $this->getPipelineId());
        $writer->writeStringValue('productCategoryId', $this->getProductCategoryId());
        $writer->writeStringValue('siteId', $this->getSiteId());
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
     * Sets the agentId property value. The agentId property
     * @param string|null $value Value to set for the agentId property.
    */
    public function setAgentId(?string $value): void {
        $this->agentId = $value;
    }

    /**
     * Sets the answers property value. The answers property
     * @param LeadImportDefaults_answers|null $value Value to set for the answers property.
    */
    public function setAnswers(?LeadImportDefaults_answers $value): void {
        $this->answers = $value;
    }

    /**
     * Sets the assignedUserId property value. The assignedUserId property
     * @param string|null $value Value to set for the assignedUserId property.
    */
    public function setAssignedUserId(?string $value): void {
        $this->assignedUserId = $value;
    }

    /**
     * Sets the fieldSetId property value. The fieldSetId property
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
     * Sets the module property value. The module property
     * @param LeadImportDefaults_module|null $value Value to set for the module property.
    */
    public function setModule(?LeadImportDefaults_module $value): void {
        $this->module = $value;
    }

    /**
     * Sets the pipelineId property value. Destination lead pipeline
     * @param string|null $value Value to set for the pipelineId property.
    */
    public function setPipelineId(?string $value): void {
        $this->pipelineId = $value;
    }

    /**
     * Sets the productCategoryId property value. The productCategoryId property
     * @param string|null $value Value to set for the productCategoryId property.
    */
    public function setProductCategoryId(?string $value): void {
        $this->productCategoryId = $value;
    }

    /**
     * Sets the siteId property value. The siteId property
     * @param string|null $value Value to set for the siteId property.
    */
    public function setSiteId(?string $value): void {
        $this->siteId = $value;
    }

    /**
     * Sets the stageId property value. Destination lead stage in pipelineId
     * @param string|null $value Value to set for the stageId property.
    */
    public function setStageId(?string $value): void {
        $this->stageId = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param LeadImportDefaults_state|null $value Value to set for the state property.
    */
    public function setState(?LeadImportDefaults_state $value): void {
        $this->state = $value;
    }

    /**
     * Sets the timezone property value. Canonical IANA timezone used when the row is empty
     * @param string|null $value Value to set for the timezone property.
    */
    public function setTimezone(?string $value): void {
        $this->timezone = $value;
    }

    /**
     * Sets the zip property value. The zip property
     * @param string|null $value Value to set for the zip property.
    */
    public function setZip(?string $value): void {
        $this->zip = $value;
    }

}
