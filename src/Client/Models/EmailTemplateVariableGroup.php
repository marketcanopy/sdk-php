<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class EmailTemplateVariableGroup implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $group The group property
    */
    private ?string $group = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var array<EmailTemplateVariableDefinition>|null $variables The variables property
    */
    private ?array $variables = null;
    
    /**
     * Instantiates a new EmailTemplateVariableGroup and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return EmailTemplateVariableGroup
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): EmailTemplateVariableGroup {
        return new EmailTemplateVariableGroup();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'group' => fn(ParseNode $n) => $o->setGroup($n->getStringValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'variables' => fn(ParseNode $n) => $o->setVariables($n->getCollectionOfObjectValues([EmailTemplateVariableDefinition::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the group property value. The group property
     * @return string|null
    */
    public function getGroup(): ?string {
        return $this->group;
    }

    /**
     * Gets the label property value. The label property
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the variables property value. The variables property
     * @return array<EmailTemplateVariableDefinition>|null
    */
    public function getVariables(): ?array {
        return $this->variables;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('group', $this->getGroup());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeCollectionOfObjectValues('variables', $this->getVariables());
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
     * Sets the group property value. The group property
     * @param string|null $value Value to set for the group property.
    */
    public function setGroup(?string $value): void {
        $this->group = $value;
    }

    /**
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the variables property value. The variables property
     * @param array<EmailTemplateVariableDefinition>|null $value Value to set for the variables property.
    */
    public function setVariables(?array $value): void {
        $this->variables = $value;
    }

}
