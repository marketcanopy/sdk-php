<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ChatUiFieldDoc implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $key The key property
    */
    private ?string $key = null;
    
    /**
     * @var ChatUiFieldDoc_kind|null $kind The kind property
    */
    private ?ChatUiFieldDoc_kind $kind = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var array<string>|null $options The options property
    */
    private ?array $options = null;
    
    /**
     * @var string|null $placeholder The placeholder property
    */
    private ?string $placeholder = null;
    
    /**
     * @var bool|null $required The required property
    */
    private ?bool $required = null;
    
    /**
     * Instantiates a new ChatUiFieldDoc and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChatUiFieldDoc
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChatUiFieldDoc {
        return new ChatUiFieldDoc();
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
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(ChatUiFieldDoc_kind::class)),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'options' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setOptions($val);
            },
            'placeholder' => fn(ParseNode $n) => $o->setPlaceholder($n->getStringValue()),
            'required' => fn(ParseNode $n) => $o->setRequired($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the key property value. The key property
     * @return string|null
    */
    public function getKey(): ?string {
        return $this->key;
    }

    /**
     * Gets the kind property value. The kind property
     * @return ChatUiFieldDoc_kind|null
    */
    public function getKind(): ?ChatUiFieldDoc_kind {
        return $this->kind;
    }

    /**
     * Gets the label property value. The label property
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the options property value. The options property
     * @return array<string>|null
    */
    public function getOptions(): ?array {
        return $this->options;
    }

    /**
     * Gets the placeholder property value. The placeholder property
     * @return string|null
    */
    public function getPlaceholder(): ?string {
        return $this->placeholder;
    }

    /**
     * Gets the required property value. The required property
     * @return bool|null
    */
    public function getRequired(): ?bool {
        return $this->required;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeCollectionOfPrimitiveValues('options', $this->getOptions());
        $writer->writeStringValue('placeholder', $this->getPlaceholder());
        $writer->writeBooleanValue('required', $this->getRequired());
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
     * Sets the key property value. The key property
     * @param string|null $value Value to set for the key property.
    */
    public function setKey(?string $value): void {
        $this->key = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param ChatUiFieldDoc_kind|null $value Value to set for the kind property.
    */
    public function setKind(?ChatUiFieldDoc_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the label property value. The label property
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the options property value. The options property
     * @param array<string>|null $value Value to set for the options property.
    */
    public function setOptions(?array $value): void {
        $this->options = $value;
    }

    /**
     * Sets the placeholder property value. The placeholder property
     * @param string|null $value Value to set for the placeholder property.
    */
    public function setPlaceholder(?string $value): void {
        $this->placeholder = $value;
    }

    /**
     * Sets the required property value. The required property
     * @param bool|null $value Value to set for the required property.
    */
    public function setRequired(?bool $value): void {
        $this->required = $value;
    }

}
