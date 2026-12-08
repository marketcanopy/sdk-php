<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateApplication implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ApplicationAddressDto|null $address Structured address from Google Places
    */
    private ?ApplicationAddressDto $address = null;
    
    /**
     * @var CreateApplication_answers|null $answers The answers property
    */
    private ?CreateApplication_answers $answers = null;
    
    /**
     * @var string|null $assignedUserId Assigned user ID
    */
    private ?string $assignedUserId = null;
    
    /**
     * @var SubmissionContact|null $contact The contact property
    */
    private ?SubmissionContact $contact = null;
    
    /**
     * @var DateTime|null $expiresAt Application expiration date
    */
    private ?DateTime $expiresAt = null;
    
    /**
     * @var string|null $lastSectionKey The lastSectionKey property
    */
    private ?string $lastSectionKey = null;
    
    /**
     * @var string|null $leadId Optional Lead ID. If omitted, a Lead is created automatically and linked to the Application.
    */
    private ?string $leadId = null;
    
    /**
     * @var string|null $productId Product ID
    */
    private ?string $productId = null;
    
    /**
     * @var string|null $siteId Optional Site ID for apply/resume URLs. Must belong to the organization.
    */
    private ?string $siteId = null;
    
    /**
     * @var SubmissionSource|null $source The source property
    */
    private ?SubmissionSource $source = null;
    
    /**
     * @var string|null $stageId Optional stageId override. If omitted, the default Stage for applications is used.
    */
    private ?string $stageId = null;
    
    /**
     * @var CreateApplication_state|null $state The state property
    */
    private ?CreateApplication_state $state = null;
    
    /**
     * Instantiates a new CreateApplication and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateApplication
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateApplication {
        return new CreateApplication();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the address property value. Structured address from Google Places
     * @return ApplicationAddressDto|null
    */
    public function getAddress(): ?ApplicationAddressDto {
        return $this->address;
    }

    /**
     * Gets the answers property value. The answers property
     * @return CreateApplication_answers|null
    */
    public function getAnswers(): ?CreateApplication_answers {
        return $this->answers;
    }

    /**
     * Gets the assignedUserId property value. Assigned user ID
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
     * Gets the expiresAt property value. Application expiration date
     * @return DateTime|null
    */
    public function getExpiresAt(): ?DateTime {
        return $this->expiresAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'address' => fn(ParseNode $n) => $o->setAddress($n->getObjectValue([ApplicationAddressDto::class, 'createFromDiscriminatorValue'])),
            'answers' => fn(ParseNode $n) => $o->setAnswers($n->getObjectValue([CreateApplication_answers::class, 'createFromDiscriminatorValue'])),
            'assignedUserId' => fn(ParseNode $n) => $o->setAssignedUserId($n->getStringValue()),
            'contact' => fn(ParseNode $n) => $o->setContact($n->getObjectValue([SubmissionContact::class, 'createFromDiscriminatorValue'])),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getDateTimeValue()),
            'lastSectionKey' => fn(ParseNode $n) => $o->setLastSectionKey($n->getStringValue()),
            'leadId' => fn(ParseNode $n) => $o->setLeadId($n->getStringValue()),
            'productId' => fn(ParseNode $n) => $o->setProductId($n->getStringValue()),
            'siteId' => fn(ParseNode $n) => $o->setSiteId($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getObjectValue([SubmissionSource::class, 'createFromDiscriminatorValue'])),
            'stageId' => fn(ParseNode $n) => $o->setStageId($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(CreateApplication_state::class)),
        ];
    }

    /**
     * Gets the lastSectionKey property value. The lastSectionKey property
     * @return string|null
    */
    public function getLastSectionKey(): ?string {
        return $this->lastSectionKey;
    }

    /**
     * Gets the leadId property value. Optional Lead ID. If omitted, a Lead is created automatically and linked to the Application.
     * @return string|null
    */
    public function getLeadId(): ?string {
        return $this->leadId;
    }

    /**
     * Gets the productId property value. Product ID
     * @return string|null
    */
    public function getProductId(): ?string {
        return $this->productId;
    }

    /**
     * Gets the siteId property value. Optional Site ID for apply/resume URLs. Must belong to the organization.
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
     * Gets the stageId property value. Optional stageId override. If omitted, the default Stage for applications is used.
     * @return string|null
    */
    public function getStageId(): ?string {
        return $this->stageId;
    }

    /**
     * Gets the state property value. The state property
     * @return CreateApplication_state|null
    */
    public function getState(): ?CreateApplication_state {
        return $this->state;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('address', $this->getAddress());
        $writer->writeObjectValue('answers', $this->getAnswers());
        $writer->writeStringValue('assignedUserId', $this->getAssignedUserId());
        $writer->writeObjectValue('contact', $this->getContact());
        $writer->writeDateTimeValue('expiresAt', $this->getExpiresAt());
        $writer->writeStringValue('lastSectionKey', $this->getLastSectionKey());
        $writer->writeStringValue('leadId', $this->getLeadId());
        $writer->writeStringValue('productId', $this->getProductId());
        $writer->writeStringValue('siteId', $this->getSiteId());
        $writer->writeObjectValue('source', $this->getSource());
        $writer->writeStringValue('stageId', $this->getStageId());
        $writer->writeEnumValue('state', $this->getState());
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
     * Sets the address property value. Structured address from Google Places
     * @param ApplicationAddressDto|null $value Value to set for the address property.
    */
    public function setAddress(?ApplicationAddressDto $value): void {
        $this->address = $value;
    }

    /**
     * Sets the answers property value. The answers property
     * @param CreateApplication_answers|null $value Value to set for the answers property.
    */
    public function setAnswers(?CreateApplication_answers $value): void {
        $this->answers = $value;
    }

    /**
     * Sets the assignedUserId property value. Assigned user ID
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
     * Sets the expiresAt property value. Application expiration date
     * @param DateTime|null $value Value to set for the expiresAt property.
    */
    public function setExpiresAt(?DateTime $value): void {
        $this->expiresAt = $value;
    }

    /**
     * Sets the lastSectionKey property value. The lastSectionKey property
     * @param string|null $value Value to set for the lastSectionKey property.
    */
    public function setLastSectionKey(?string $value): void {
        $this->lastSectionKey = $value;
    }

    /**
     * Sets the leadId property value. Optional Lead ID. If omitted, a Lead is created automatically and linked to the Application.
     * @param string|null $value Value to set for the leadId property.
    */
    public function setLeadId(?string $value): void {
        $this->leadId = $value;
    }

    /**
     * Sets the productId property value. Product ID
     * @param string|null $value Value to set for the productId property.
    */
    public function setProductId(?string $value): void {
        $this->productId = $value;
    }

    /**
     * Sets the siteId property value. Optional Site ID for apply/resume URLs. Must belong to the organization.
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
     * Sets the stageId property value. Optional stageId override. If omitted, the default Stage for applications is used.
     * @param string|null $value Value to set for the stageId property.
    */
    public function setStageId(?string $value): void {
        $this->stageId = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param CreateApplication_state|null $value Value to set for the state property.
    */
    public function setState(?CreateApplication_state $value): void {
        $this->state = $value;
    }

}
