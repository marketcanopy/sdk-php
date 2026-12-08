<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AutomationCollectInfoAction implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $autoOpen Auto-open the panel to the form; default false (passive nudge)
    */
    private ?bool $autoOpen = null;
    
    /**
     * @var AutomationCollectInfoAction_contactRequirement|null $contactRequirement Which contact fields the visitor must provide
    */
    private ?AutomationCollectInfoAction_contactRequirement $contactRequirement = null;
    
    /**
     * @var string|null $fieldSetId FieldSet that defines the form (ref: FieldSet)
    */
    private ?string $fieldSetId = null;
    
    /**
     * @var string|null $message Intro line shown with the form
    */
    private ?string $message = null;
    
    /**
     * @var bool|null $persistLead Persist the submission as a Lead when the org is entitled; default false
    */
    private ?bool $persistLead = null;
    
    /**
     * @var string|null $submitLabel Submit button label
    */
    private ?string $submitLabel = null;
    
    /**
     * @var string|null $title Heading shown above the form
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new AutomationCollectInfoAction and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setContactRequirement(new AutomationCollectInfoAction_contactRequirement('email_or_phone'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationCollectInfoAction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationCollectInfoAction {
        return new AutomationCollectInfoAction();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the autoOpen property value. Auto-open the panel to the form; default false (passive nudge)
     * @return bool|null
    */
    public function getAutoOpen(): ?bool {
        return $this->autoOpen;
    }

    /**
     * Gets the contactRequirement property value. Which contact fields the visitor must provide
     * @return AutomationCollectInfoAction_contactRequirement|null
    */
    public function getContactRequirement(): ?AutomationCollectInfoAction_contactRequirement {
        return $this->contactRequirement;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autoOpen' => fn(ParseNode $n) => $o->setAutoOpen($n->getBooleanValue()),
            'contactRequirement' => fn(ParseNode $n) => $o->setContactRequirement($n->getEnumValue(AutomationCollectInfoAction_contactRequirement::class)),
            'fieldSetId' => fn(ParseNode $n) => $o->setFieldSetId($n->getStringValue()),
            'message' => fn(ParseNode $n) => $o->setMessage($n->getStringValue()),
            'persistLead' => fn(ParseNode $n) => $o->setPersistLead($n->getBooleanValue()),
            'submitLabel' => fn(ParseNode $n) => $o->setSubmitLabel($n->getStringValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
        ];
    }

    /**
     * Gets the fieldSetId property value. FieldSet that defines the form (ref: FieldSet)
     * @return string|null
    */
    public function getFieldSetId(): ?string {
        return $this->fieldSetId;
    }

    /**
     * Gets the message property value. Intro line shown with the form
     * @return string|null
    */
    public function getMessage(): ?string {
        return $this->message;
    }

    /**
     * Gets the persistLead property value. Persist the submission as a Lead when the org is entitled; default false
     * @return bool|null
    */
    public function getPersistLead(): ?bool {
        return $this->persistLead;
    }

    /**
     * Gets the submitLabel property value. Submit button label
     * @return string|null
    */
    public function getSubmitLabel(): ?string {
        return $this->submitLabel;
    }

    /**
     * Gets the title property value. Heading shown above the form
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('autoOpen', $this->getAutoOpen());
        $writer->writeEnumValue('contactRequirement', $this->getContactRequirement());
        $writer->writeStringValue('fieldSetId', $this->getFieldSetId());
        $writer->writeStringValue('message', $this->getMessage());
        $writer->writeBooleanValue('persistLead', $this->getPersistLead());
        $writer->writeStringValue('submitLabel', $this->getSubmitLabel());
        $writer->writeStringValue('title', $this->getTitle());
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
     * Sets the autoOpen property value. Auto-open the panel to the form; default false (passive nudge)
     * @param bool|null $value Value to set for the autoOpen property.
    */
    public function setAutoOpen(?bool $value): void {
        $this->autoOpen = $value;
    }

    /**
     * Sets the contactRequirement property value. Which contact fields the visitor must provide
     * @param AutomationCollectInfoAction_contactRequirement|null $value Value to set for the contactRequirement property.
    */
    public function setContactRequirement(?AutomationCollectInfoAction_contactRequirement $value): void {
        $this->contactRequirement = $value;
    }

    /**
     * Sets the fieldSetId property value. FieldSet that defines the form (ref: FieldSet)
     * @param string|null $value Value to set for the fieldSetId property.
    */
    public function setFieldSetId(?string $value): void {
        $this->fieldSetId = $value;
    }

    /**
     * Sets the message property value. Intro line shown with the form
     * @param string|null $value Value to set for the message property.
    */
    public function setMessage(?string $value): void {
        $this->message = $value;
    }

    /**
     * Sets the persistLead property value. Persist the submission as a Lead when the org is entitled; default false
     * @param bool|null $value Value to set for the persistLead property.
    */
    public function setPersistLead(?bool $value): void {
        $this->persistLead = $value;
    }

    /**
     * Sets the submitLabel property value. Submit button label
     * @param string|null $value Value to set for the submitLabel property.
    */
    public function setSubmitLabel(?string $value): void {
        $this->submitLabel = $value;
    }

    /**
     * Sets the title property value. Heading shown above the form
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

}
