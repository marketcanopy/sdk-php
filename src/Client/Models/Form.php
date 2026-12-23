<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class Form implements AdditionalDataHolder, Parsable 
{
    /**
     * @var FormAccess|null $access The access property
    */
    private ?FormAccess $access = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var FormBrand|null $brand The brand property
    */
    private ?FormBrand $brand = null;
    
    /**
     * @var FormChat|null $chat The chat property
    */
    private ?FormChat $chat = null;
    
    /**
     * @var FormConstraints|null $constraints The constraints property
    */
    private ?FormConstraints $constraints = null;
    
    /**
     * @var DateTime|null $createdAt Creation timestamp
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var FormDisclosures|null $disclosures The disclosures property
    */
    private ?FormDisclosures $disclosures = null;
    
    /**
     * @var string|null $fieldSetId FieldSet ID (lead forms only)
    */
    private ?string $fieldSetId = null;
    
    /**
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var FormLegal|null $legal The legal property
    */
    private ?FormLegal $legal = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $organizationId Organization ID (tenant boundary)
    */
    private ?string $organizationId = null;
    
    /**
     * @var FormPayment|null $payment What a visitor pays when they send the form
    */
    private ?FormPayment $payment = null;
    
    /**
     * @var FormPostSubmitConfig|null $postSubmit The postSubmit property
    */
    private ?FormPostSubmitConfig $postSubmit = null;
    
    /**
     * @var FormScheduling|null $scheduling The scheduling property
    */
    private ?FormScheduling $scheduling = null;
    
    /**
     * @var string|null $slug URL-friendly unique identifier (lowercase kebab-case)
    */
    private ?string $slug = null;
    
    /**
     * @var Form_status|null $status The status property
    */
    private ?Form_status $status = null;
    
    /**
     * @var FormSubscribe|null $subscribe The subscribe property
    */
    private ?FormSubscribe $subscribe = null;
    
    /**
     * @var FormUiConfig|null $ui The ui property
    */
    private ?FormUiConfig $ui = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new Form and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setStatus(new Form_status('draft'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Form
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Form {
        return new Form();
    }

    /**
     * Gets the access property value. The access property
     * @return FormAccess|null
    */
    public function getAccess(): ?FormAccess {
        return $this->access;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the brand property value. The brand property
     * @return FormBrand|null
    */
    public function getBrand(): ?FormBrand {
        return $this->brand;
    }

    /**
     * Gets the chat property value. The chat property
     * @return FormChat|null
    */
    public function getChat(): ?FormChat {
        return $this->chat;
    }

    /**
     * Gets the constraints property value. The constraints property
     * @return FormConstraints|null
    */
    public function getConstraints(): ?FormConstraints {
        return $this->constraints;
    }

    /**
     * Gets the createdAt property value. Creation timestamp
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the disclosures property value. The disclosures property
     * @return FormDisclosures|null
    */
    public function getDisclosures(): ?FormDisclosures {
        return $this->disclosures;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'access' => fn(ParseNode $n) => $o->setAccess($n->getObjectValue([FormAccess::class, 'createFromDiscriminatorValue'])),
            'brand' => fn(ParseNode $n) => $o->setBrand($n->getObjectValue([FormBrand::class, 'createFromDiscriminatorValue'])),
            'chat' => fn(ParseNode $n) => $o->setChat($n->getObjectValue([FormChat::class, 'createFromDiscriminatorValue'])),
            'constraints' => fn(ParseNode $n) => $o->setConstraints($n->getObjectValue([FormConstraints::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'disclosures' => fn(ParseNode $n) => $o->setDisclosures($n->getObjectValue([FormDisclosures::class, 'createFromDiscriminatorValue'])),
            'fieldSetId' => fn(ParseNode $n) => $o->setFieldSetId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'legal' => fn(ParseNode $n) => $o->setLegal($n->getObjectValue([FormLegal::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([FormPayment::class, 'createFromDiscriminatorValue'])),
            'postSubmit' => fn(ParseNode $n) => $o->setPostSubmit($n->getObjectValue([FormPostSubmitConfig::class, 'createFromDiscriminatorValue'])),
            'scheduling' => fn(ParseNode $n) => $o->setScheduling($n->getObjectValue([FormScheduling::class, 'createFromDiscriminatorValue'])),
            'slug' => fn(ParseNode $n) => $o->setSlug($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(Form_status::class)),
            'subscribe' => fn(ParseNode $n) => $o->setSubscribe($n->getObjectValue([FormSubscribe::class, 'createFromDiscriminatorValue'])),
            'ui' => fn(ParseNode $n) => $o->setUi($n->getObjectValue([FormUiConfig::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the fieldSetId property value. FieldSet ID (lead forms only)
     * @return string|null
    */
    public function getFieldSetId(): ?string {
        return $this->fieldSetId;
    }

    /**
     * Gets the id property value. Unique identifier
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the legal property value. The legal property
     * @return FormLegal|null
    */
    public function getLegal(): ?FormLegal {
        return $this->legal;
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the organizationId property value. Organization ID (tenant boundary)
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the payment property value. What a visitor pays when they send the form
     * @return FormPayment|null
    */
    public function getPayment(): ?FormPayment {
        return $this->payment;
    }

    /**
     * Gets the postSubmit property value. The postSubmit property
     * @return FormPostSubmitConfig|null
    */
    public function getPostSubmit(): ?FormPostSubmitConfig {
        return $this->postSubmit;
    }

    /**
     * Gets the scheduling property value. The scheduling property
     * @return FormScheduling|null
    */
    public function getScheduling(): ?FormScheduling {
        return $this->scheduling;
    }

    /**
     * Gets the slug property value. URL-friendly unique identifier (lowercase kebab-case)
     * @return string|null
    */
    public function getSlug(): ?string {
        return $this->slug;
    }

    /**
     * Gets the status property value. The status property
     * @return Form_status|null
    */
    public function getStatus(): ?Form_status {
        return $this->status;
    }

    /**
     * Gets the subscribe property value. The subscribe property
     * @return FormSubscribe|null
    */
    public function getSubscribe(): ?FormSubscribe {
        return $this->subscribe;
    }

    /**
     * Gets the ui property value. The ui property
     * @return FormUiConfig|null
    */
    public function getUi(): ?FormUiConfig {
        return $this->ui;
    }

    /**
     * Gets the updatedAt property value. Last update timestamp
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('access', $this->getAccess());
        $writer->writeObjectValue('brand', $this->getBrand());
        $writer->writeObjectValue('chat', $this->getChat());
        $writer->writeObjectValue('constraints', $this->getConstraints());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('disclosures', $this->getDisclosures());
        $writer->writeStringValue('fieldSetId', $this->getFieldSetId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('legal', $this->getLegal());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeObjectValue('payment', $this->getPayment());
        $writer->writeObjectValue('postSubmit', $this->getPostSubmit());
        $writer->writeObjectValue('scheduling', $this->getScheduling());
        $writer->writeStringValue('slug', $this->getSlug());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeObjectValue('subscribe', $this->getSubscribe());
        $writer->writeObjectValue('ui', $this->getUi());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the access property value. The access property
     * @param FormAccess|null $value Value to set for the access property.
    */
    public function setAccess(?FormAccess $value): void {
        $this->access = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the brand property value. The brand property
     * @param FormBrand|null $value Value to set for the brand property.
    */
    public function setBrand(?FormBrand $value): void {
        $this->brand = $value;
    }

    /**
     * Sets the chat property value. The chat property
     * @param FormChat|null $value Value to set for the chat property.
    */
    public function setChat(?FormChat $value): void {
        $this->chat = $value;
    }

    /**
     * Sets the constraints property value. The constraints property
     * @param FormConstraints|null $value Value to set for the constraints property.
    */
    public function setConstraints(?FormConstraints $value): void {
        $this->constraints = $value;
    }

    /**
     * Sets the createdAt property value. Creation timestamp
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the disclosures property value. The disclosures property
     * @param FormDisclosures|null $value Value to set for the disclosures property.
    */
    public function setDisclosures(?FormDisclosures $value): void {
        $this->disclosures = $value;
    }

    /**
     * Sets the fieldSetId property value. FieldSet ID (lead forms only)
     * @param string|null $value Value to set for the fieldSetId property.
    */
    public function setFieldSetId(?string $value): void {
        $this->fieldSetId = $value;
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the legal property value. The legal property
     * @param FormLegal|null $value Value to set for the legal property.
    */
    public function setLegal(?FormLegal $value): void {
        $this->legal = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID (tenant boundary)
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the payment property value. What a visitor pays when they send the form
     * @param FormPayment|null $value Value to set for the payment property.
    */
    public function setPayment(?FormPayment $value): void {
        $this->payment = $value;
    }

    /**
     * Sets the postSubmit property value. The postSubmit property
     * @param FormPostSubmitConfig|null $value Value to set for the postSubmit property.
    */
    public function setPostSubmit(?FormPostSubmitConfig $value): void {
        $this->postSubmit = $value;
    }

    /**
     * Sets the scheduling property value. The scheduling property
     * @param FormScheduling|null $value Value to set for the scheduling property.
    */
    public function setScheduling(?FormScheduling $value): void {
        $this->scheduling = $value;
    }

    /**
     * Sets the slug property value. URL-friendly unique identifier (lowercase kebab-case)
     * @param string|null $value Value to set for the slug property.
    */
    public function setSlug(?string $value): void {
        $this->slug = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param Form_status|null $value Value to set for the status property.
    */
    public function setStatus(?Form_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the subscribe property value. The subscribe property
     * @param FormSubscribe|null $value Value to set for the subscribe property.
    */
    public function setSubscribe(?FormSubscribe $value): void {
        $this->subscribe = $value;
    }

    /**
     * Sets the ui property value. The ui property
     * @param FormUiConfig|null $value Value to set for the ui property.
    */
    public function setUi(?FormUiConfig $value): void {
        $this->ui = $value;
    }

    /**
     * Sets the updatedAt property value. Last update timestamp
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
