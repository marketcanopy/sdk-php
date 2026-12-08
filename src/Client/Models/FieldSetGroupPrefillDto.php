<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FieldSetGroupPrefillDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $enabled The enabled property
    */
    private ?bool $enabled = null;
    
    /**
     * @var FieldSetGroupPrefillDto_mapping|null $mapping Sub-field leaf-key to pre-fill rule: path string, path string[] (chain), { path }, or { literal }
    */
    private ?FieldSetGroupPrefillDto_mapping $mapping = null;
    
    /**
     * @var float|null $minRows The minRows property
    */
    private ?float $minRows = null;
    
    /**
     * Instantiates a new FieldSetGroupPrefillDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setEnabled(false);
        $this->setMinRows(1);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FieldSetGroupPrefillDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FieldSetGroupPrefillDto {
        return new FieldSetGroupPrefillDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the enabled property value. The enabled property
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'mapping' => fn(ParseNode $n) => $o->setMapping($n->getObjectValue([FieldSetGroupPrefillDto_mapping::class, 'createFromDiscriminatorValue'])),
            'minRows' => fn(ParseNode $n) => $o->setMinRows($n->getFloatValue()),
        ];
    }

    /**
     * Gets the mapping property value. Sub-field leaf-key to pre-fill rule: path string, path string[] (chain), { path }, or { literal }
     * @return FieldSetGroupPrefillDto_mapping|null
    */
    public function getMapping(): ?FieldSetGroupPrefillDto_mapping {
        return $this->mapping;
    }

    /**
     * Gets the minRows property value. The minRows property
     * @return float|null
    */
    public function getMinRows(): ?float {
        return $this->minRows;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeObjectValue('mapping', $this->getMapping());
        $writer->writeFloatValue('minRows', $this->getMinRows());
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
     * Sets the enabled property value. The enabled property
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the mapping property value. Sub-field leaf-key to pre-fill rule: path string, path string[] (chain), { path }, or { literal }
     * @param FieldSetGroupPrefillDto_mapping|null $value Value to set for the mapping property.
    */
    public function setMapping(?FieldSetGroupPrefillDto_mapping $value): void {
        $this->mapping = $value;
    }

    /**
     * Sets the minRows property value. The minRows property
     * @param float|null $value Value to set for the minRows property.
    */
    public function setMinRows(?float $value): void {
        $this->minRows = $value;
    }

}
