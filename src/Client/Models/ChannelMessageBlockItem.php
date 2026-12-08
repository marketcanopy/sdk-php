<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ChannelMessageBlockItem implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $block The block property
    */
    private ?string $block = null;
    
    /**
     * @var ChannelMessageBlockItem_props|null $props The props property
    */
    private ?ChannelMessageBlockItem_props $props = null;
    
    /**
     * @var ChannelMessageBlockItem_surface|null $surface The surface property
    */
    private ?ChannelMessageBlockItem_surface $surface = null;
    
    /**
     * Instantiates a new ChannelMessageBlockItem and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ChannelMessageBlockItem
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ChannelMessageBlockItem {
        return new ChannelMessageBlockItem();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the block property value. The block property
     * @return string|null
    */
    public function getBlock(): ?string {
        return $this->block;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'block' => fn(ParseNode $n) => $o->setBlock($n->getStringValue()),
            'props' => fn(ParseNode $n) => $o->setProps($n->getObjectValue([ChannelMessageBlockItem_props::class, 'createFromDiscriminatorValue'])),
            'surface' => fn(ParseNode $n) => $o->setSurface($n->getEnumValue(ChannelMessageBlockItem_surface::class)),
        ];
    }

    /**
     * Gets the props property value. The props property
     * @return ChannelMessageBlockItem_props|null
    */
    public function getProps(): ?ChannelMessageBlockItem_props {
        return $this->props;
    }

    /**
     * Gets the surface property value. The surface property
     * @return ChannelMessageBlockItem_surface|null
    */
    public function getSurface(): ?ChannelMessageBlockItem_surface {
        return $this->surface;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('block', $this->getBlock());
        $writer->writeObjectValue('props', $this->getProps());
        $writer->writeEnumValue('surface', $this->getSurface());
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
     * Sets the block property value. The block property
     * @param string|null $value Value to set for the block property.
    */
    public function setBlock(?string $value): void {
        $this->block = $value;
    }

    /**
     * Sets the props property value. The props property
     * @param ChannelMessageBlockItem_props|null $value Value to set for the props property.
    */
    public function setProps(?ChannelMessageBlockItem_props $value): void {
        $this->props = $value;
    }

    /**
     * Sets the surface property value. The surface property
     * @param ChannelMessageBlockItem_surface|null $value Value to set for the surface property.
    */
    public function setSurface(?ChannelMessageBlockItem_surface $value): void {
        $this->surface = $value;
    }

}
