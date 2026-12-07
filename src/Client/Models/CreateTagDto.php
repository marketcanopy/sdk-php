<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateTagDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $color Color key or hex (e.g., "red" or "#FF5733")
    */
    private ?string $color = null;
    
    /**
     * @var string|null $description Optional description
    */
    private ?string $description = null;
    
    /**
     * @var bool|null $isGlobal When true, creates a global tag visible to all organizations; organizationId is ignored.
    */
    private ?bool $isGlobal = null;
    
    /**
     * @var string|null $name Display name for the tag
    */
    private ?string $name = null;
    
    /**
     * Instantiates a new CreateTagDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setIsGlobal(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateTagDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateTagDto {
        return new CreateTagDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the color property value. Color key or hex (e.g., "red" or "#FF5733")
     * @return string|null
    */
    public function getColor(): ?string {
        return $this->color;
    }

    /**
     * Gets the description property value. Optional description
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'color' => fn(ParseNode $n) => $o->setColor($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'isGlobal' => fn(ParseNode $n) => $o->setIsGlobal($n->getBooleanValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
        ];
    }

    /**
     * Gets the isGlobal property value. When true, creates a global tag visible to all organizations; organizationId is ignored.
     * @return bool|null
    */
    public function getIsGlobal(): ?bool {
        return $this->isGlobal;
    }

    /**
     * Gets the name property value. Display name for the tag
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('color', $this->getColor());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeBooleanValue('isGlobal', $this->getIsGlobal());
        $writer->writeStringValue('name', $this->getName());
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
     * Sets the color property value. Color key or hex (e.g., "red" or "#FF5733")
     * @param string|null $value Value to set for the color property.
    */
    public function setColor(?string $value): void {
        $this->color = $value;
    }

    /**
     * Sets the description property value. Optional description
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the isGlobal property value. When true, creates a global tag visible to all organizations; organizationId is ignored.
     * @param bool|null $value Value to set for the isGlobal property.
    */
    public function setIsGlobal(?bool $value): void {
        $this->isGlobal = $value;
    }

    /**
     * Sets the name property value. Display name for the tag
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

}
