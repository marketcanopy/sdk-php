<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AutomationPillVariant implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var AutomationAiPillConfig|null $ai The ai property
    */
    private ?AutomationAiPillConfig $ai = null;
    
    /**
     * @var array<AutomationStaticPill>|null $escapedStatic The static property
    */
    private ?array $escapedStatic = null;
    
    /**
     * @var string|null $key Stable arm key, unique within the rule
    */
    private ?string $key = null;
    
    /**
     * @var AutomationPillVariant_source|null $source The source property
    */
    private ?AutomationPillVariant_source $source = null;
    
    /**
     * @var float|null $weight Relative traffic weight (default 1)
    */
    private ?float $weight = null;
    
    /**
     * Instantiates a new AutomationPillVariant and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationPillVariant
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationPillVariant {
        return new AutomationPillVariant();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the ai property value. The ai property
     * @return AutomationAiPillConfig|null
    */
    public function getAi(): ?AutomationAiPillConfig {
        return $this->ai;
    }

    /**
     * Gets the static property value. The static property
     * @return array<AutomationStaticPill>|null
    */
    public function getEscapedStatic(): ?array {
        return $this->escapedStatic;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'ai' => fn(ParseNode $n) => $o->setAi($n->getObjectValue([AutomationAiPillConfig::class, 'createFromDiscriminatorValue'])),
            'static' => fn(ParseNode $n) => $o->setEscapedStatic($n->getCollectionOfObjectValues([AutomationStaticPill::class, 'createFromDiscriminatorValue'])),
            'key' => fn(ParseNode $n) => $o->setKey($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(AutomationPillVariant_source::class)),
            'weight' => fn(ParseNode $n) => $o->setWeight($n->getFloatValue()),
        ];
    }

    /**
     * Gets the key property value. Stable arm key, unique within the rule
     * @return string|null
    */
    public function getKey(): ?string {
        return $this->key;
    }

    /**
     * Gets the source property value. The source property
     * @return AutomationPillVariant_source|null
    */
    public function getSource(): ?AutomationPillVariant_source {
        return $this->source;
    }

    /**
     * Gets the weight property value. Relative traffic weight (default 1)
     * @return float|null
    */
    public function getWeight(): ?float {
        return $this->weight;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('ai', $this->getAi());
        $writer->writeCollectionOfObjectValues('static', $this->getEscapedStatic());
        $writer->writeStringValue('key', $this->getKey());
        $writer->writeEnumValue('source', $this->getSource());
        $writer->writeFloatValue('weight', $this->getWeight());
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
     * Sets the ai property value. The ai property
     * @param AutomationAiPillConfig|null $value Value to set for the ai property.
    */
    public function setAi(?AutomationAiPillConfig $value): void {
        $this->ai = $value;
    }

    /**
     * Sets the static property value. The static property
     * @param array<AutomationStaticPill>|null $value Value to set for the static property.
    */
    public function setEscapedStatic(?array $value): void {
        $this->escapedStatic = $value;
    }

    /**
     * Sets the key property value. Stable arm key, unique within the rule
     * @param string|null $value Value to set for the key property.
    */
    public function setKey(?string $value): void {
        $this->key = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param AutomationPillVariant_source|null $value Value to set for the source property.
    */
    public function setSource(?AutomationPillVariant_source $value): void {
        $this->source = $value;
    }

    /**
     * Sets the weight property value. Relative traffic weight (default 1)
     * @param float|null $value Value to set for the weight property.
    */
    public function setWeight(?float $value): void {
        $this->weight = $value;
    }

}
