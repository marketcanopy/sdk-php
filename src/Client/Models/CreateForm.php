<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateForm implements AdditionalDataHolder, Parsable 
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
     * @var FormBrandInput|null $brand The brand property
    */
    private ?FormBrandInput $brand = null;
    
    /**
     * @var FormChatInput|null $chat The chat property
    */
    private ?FormChatInput $chat = null;
    
    /**
     * @var FormConstraints|null $constraints The constraints property
    */
    private ?FormConstraints $constraints = null;
    
    /**
     * @var FormDisclosuresInput|null $disclosures The disclosures property
    */
    private ?FormDisclosuresInput $disclosures = null;
    
    /**
     * @var string|null $fieldSetId FieldSet ID (lead forms only). Null clears the binding.
    */
    private ?string $fieldSetId = null;
    
    /**
     * @var FormLegalInput|null $legal The legal property
    */
    private ?FormLegalInput $legal = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var CreateForm_payment|null $payment What a visitor pays when they send the form. Written whole; null asks for nothing.
    */
    private ?CreateForm_payment $payment = null;
    
    /**
     * @var FormPostSubmit|null $postSubmit The postSubmit property
    */
    private ?FormPostSubmit $postSubmit = null;
    
    /**
     * @var FormScheduling|null $scheduling The scheduling property
    */
    private ?FormScheduling $scheduling = null;
    
    /**
     * @var string|null $slug Unique slug within an organization (lowercase kebab-case)
    */
    private ?string $slug = null;
    
    /**
     * @var CreateForm_status|null $status The status property
    */
    private ?CreateForm_status $status = null;
    
    /**
     * @var FormSubscribeInput|null $subscribe The subscribe property
    */
    private ?FormSubscribeInput $subscribe = null;
    
    /**
     * @var FormUi|null $ui The ui property
    */
    private ?FormUi $ui = null;
    
    /**
     * Instantiates a new CreateForm and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setStatus(new CreateForm_status('draft'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateForm
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateForm {
        return new CreateForm();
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
     * @return FormBrandInput|null
    */
    public function getBrand(): ?FormBrandInput {
        return $this->brand;
    }

    /**
     * Gets the chat property value. The chat property
     * @return FormChatInput|null
    */
    public function getChat(): ?FormChatInput {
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
     * Gets the disclosures property value. The disclosures property
     * @return FormDisclosuresInput|null
    */
    public function getDisclosures(): ?FormDisclosuresInput {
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
            'brand' => fn(ParseNode $n) => $o->setBrand($n->getObjectValue([FormBrandInput::class, 'createFromDiscriminatorValue'])),
            'chat' => fn(ParseNode $n) => $o->setChat($n->getObjectValue([FormChatInput::class, 'createFromDiscriminatorValue'])),
            'constraints' => fn(ParseNode $n) => $o->setConstraints($n->getObjectValue([FormConstraints::class, 'createFromDiscriminatorValue'])),
            'disclosures' => fn(ParseNode $n) => $o->setDisclosures($n->getObjectValue([FormDisclosuresInput::class, 'createFromDiscriminatorValue'])),
            'fieldSetId' => fn(ParseNode $n) => $o->setFieldSetId($n->getStringValue()),
            'legal' => fn(ParseNode $n) => $o->setLegal($n->getObjectValue([FormLegalInput::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([CreateForm_payment::class, 'createFromDiscriminatorValue'])),
            'postSubmit' => fn(ParseNode $n) => $o->setPostSubmit($n->getObjectValue([FormPostSubmit::class, 'createFromDiscriminatorValue'])),
            'scheduling' => fn(ParseNode $n) => $o->setScheduling($n->getObjectValue([FormScheduling::class, 'createFromDiscriminatorValue'])),
            'slug' => fn(ParseNode $n) => $o->setSlug($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(CreateForm_status::class)),
            'subscribe' => fn(ParseNode $n) => $o->setSubscribe($n->getObjectValue([FormSubscribeInput::class, 'createFromDiscriminatorValue'])),
            'ui' => fn(ParseNode $n) => $o->setUi($n->getObjectValue([FormUi::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the fieldSetId property value. FieldSet ID (lead forms only). Null clears the binding.
     * @return string|null
    */
    public function getFieldSetId(): ?string {
        return $this->fieldSetId;
    }

    /**
     * Gets the legal property value. The legal property
     * @return FormLegalInput|null
    */
    public function getLegal(): ?FormLegalInput {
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
     * Gets the payment property value. What a visitor pays when they send the form. Written whole; null asks for nothing.
     * @return CreateForm_payment|null
    */
    public function getPayment(): ?CreateForm_payment {
        return $this->payment;
    }

    /**
     * Gets the postSubmit property value. The postSubmit property
     * @return FormPostSubmit|null
    */
    public function getPostSubmit(): ?FormPostSubmit {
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
     * Gets the slug property value. Unique slug within an organization (lowercase kebab-case)
     * @return string|null
    */
    public function getSlug(): ?string {
        return $this->slug;
    }

    /**
     * Gets the status property value. The status property
     * @return CreateForm_status|null
    */
    public function getStatus(): ?CreateForm_status {
        return $this->status;
    }

    /**
     * Gets the subscribe property value. The subscribe property
     * @return FormSubscribeInput|null
    */
    public function getSubscribe(): ?FormSubscribeInput {
        return $this->subscribe;
    }

    /**
     * Gets the ui property value. The ui property
     * @return FormUi|null
    */
    public function getUi(): ?FormUi {
        return $this->ui;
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
        $writer->writeObjectValue('disclosures', $this->getDisclosures());
        $writer->writeStringValue('fieldSetId', $this->getFieldSetId());
        $writer->writeObjectValue('legal', $this->getLegal());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('payment', $this->getPayment());
        $writer->writeObjectValue('postSubmit', $this->getPostSubmit());
        $writer->writeObjectValue('scheduling', $this->getScheduling());
        $writer->writeStringValue('slug', $this->getSlug());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeObjectValue('subscribe', $this->getSubscribe());
        $writer->writeObjectValue('ui', $this->getUi());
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
     * @param FormBrandInput|null $value Value to set for the brand property.
    */
    public function setBrand(?FormBrandInput $value): void {
        $this->brand = $value;
    }

    /**
     * Sets the chat property value. The chat property
     * @param FormChatInput|null $value Value to set for the chat property.
    */
    public function setChat(?FormChatInput $value): void {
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
     * Sets the disclosures property value. The disclosures property
     * @param FormDisclosuresInput|null $value Value to set for the disclosures property.
    */
    public function setDisclosures(?FormDisclosuresInput $value): void {
        $this->disclosures = $value;
    }

    /**
     * Sets the fieldSetId property value. FieldSet ID (lead forms only). Null clears the binding.
     * @param string|null $value Value to set for the fieldSetId property.
    */
    public function setFieldSetId(?string $value): void {
        $this->fieldSetId = $value;
    }

    /**
     * Sets the legal property value. The legal property
     * @param FormLegalInput|null $value Value to set for the legal property.
    */
    public function setLegal(?FormLegalInput $value): void {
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
     * Sets the payment property value. What a visitor pays when they send the form. Written whole; null asks for nothing.
     * @param CreateForm_payment|null $value Value to set for the payment property.
    */
    public function setPayment(?CreateForm_payment $value): void {
        $this->payment = $value;
    }

    /**
     * Sets the postSubmit property value. The postSubmit property
     * @param FormPostSubmit|null $value Value to set for the postSubmit property.
    */
    public function setPostSubmit(?FormPostSubmit $value): void {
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
     * Sets the slug property value. Unique slug within an organization (lowercase kebab-case)
     * @param string|null $value Value to set for the slug property.
    */
    public function setSlug(?string $value): void {
        $this->slug = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param CreateForm_status|null $value Value to set for the status property.
    */
    public function setStatus(?CreateForm_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the subscribe property value. The subscribe property
     * @param FormSubscribeInput|null $value Value to set for the subscribe property.
    */
    public function setSubscribe(?FormSubscribeInput $value): void {
        $this->subscribe = $value;
    }

    /**
     * Sets the ui property value. The ui property
     * @param FormUi|null $value Value to set for the ui property.
    */
    public function setUi(?FormUi $value): void {
        $this->ui = $value;
    }

}
