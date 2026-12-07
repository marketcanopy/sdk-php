<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ChatUiBlockDoc implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<ChatUiFieldDoc>|null $fields The fields property
    */
    private ?array $fields = null;
    
    /**
     * @var array<ChatUiArticleLinkDoc>|null $items The items property
    */
    private ?array $items = null;
    
    /**
     * @var array<ChatUiLinkDoc>|null $links The links property
    */
    private ?array $links = null;
    
    /**
     * @var array<string>|null $options The options property
    */
    private ?array $options = null;
    
    /**
     * @var string|null $submitLabel The submitLabel property
    */
    private ?string $submitLabel = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * @var ChatUiBlockDoc_type|null $type The type property
    */
    private ?ChatUiBlockDoc_type $type = null;
    
    /**
     * Instantiates a new ChatUiBlockDoc and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChatUiBlockDoc
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChatUiBlockDoc {
        return new ChatUiBlockDoc();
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
            'fields' => fn(ParseNode $n) => $o->setFields($n->getCollectionOfObjectValues([ChatUiFieldDoc::class, 'createFromDiscriminatorValue'])),
            'items' => fn(ParseNode $n) => $o->setItems($n->getCollectionOfObjectValues([ChatUiArticleLinkDoc::class, 'createFromDiscriminatorValue'])),
            'links' => fn(ParseNode $n) => $o->setLinks($n->getCollectionOfObjectValues([ChatUiLinkDoc::class, 'createFromDiscriminatorValue'])),
            'options' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setOptions($val);
            },
            'submitLabel' => fn(ParseNode $n) => $o->setSubmitLabel($n->getStringValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(ChatUiBlockDoc_type::class)),
        ];
    }

    /**
     * Gets the fields property value. The fields property
     * @return array<ChatUiFieldDoc>|null
    */
    public function getFields(): ?array {
        return $this->fields;
    }

    /**
     * Gets the items property value. The items property
     * @return array<ChatUiArticleLinkDoc>|null
    */
    public function getItems(): ?array {
        return $this->items;
    }

    /**
     * Gets the links property value. The links property
     * @return array<ChatUiLinkDoc>|null
    */
    public function getLinks(): ?array {
        return $this->links;
    }

    /**
     * Gets the options property value. The options property
     * @return array<string>|null
    */
    public function getOptions(): ?array {
        return $this->options;
    }

    /**
     * Gets the submitLabel property value. The submitLabel property
     * @return string|null
    */
    public function getSubmitLabel(): ?string {
        return $this->submitLabel;
    }

    /**
     * Gets the title property value. The title property
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Gets the type property value. The type property
     * @return ChatUiBlockDoc_type|null
    */
    public function getType(): ?ChatUiBlockDoc_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('fields', $this->getFields());
        $writer->writeCollectionOfObjectValues('items', $this->getItems());
        $writer->writeCollectionOfObjectValues('links', $this->getLinks());
        $writer->writeCollectionOfPrimitiveValues('options', $this->getOptions());
        $writer->writeStringValue('submitLabel', $this->getSubmitLabel());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the fields property value. The fields property
     * @param array<ChatUiFieldDoc>|null $value Value to set for the fields property.
    */
    public function setFields(?array $value): void {
        $this->fields = $value;
    }

    /**
     * Sets the items property value. The items property
     * @param array<ChatUiArticleLinkDoc>|null $value Value to set for the items property.
    */
    public function setItems(?array $value): void {
        $this->items = $value;
    }

    /**
     * Sets the links property value. The links property
     * @param array<ChatUiLinkDoc>|null $value Value to set for the links property.
    */
    public function setLinks(?array $value): void {
        $this->links = $value;
    }

    /**
     * Sets the options property value. The options property
     * @param array<string>|null $value Value to set for the options property.
    */
    public function setOptions(?array $value): void {
        $this->options = $value;
    }

    /**
     * Sets the submitLabel property value. The submitLabel property
     * @param string|null $value Value to set for the submitLabel property.
    */
    public function setSubmitLabel(?string $value): void {
        $this->submitLabel = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param ChatUiBlockDoc_type|null $value Value to set for the type property.
    */
    public function setType(?ChatUiBlockDoc_type $value): void {
        $this->type = $value;
    }

}
