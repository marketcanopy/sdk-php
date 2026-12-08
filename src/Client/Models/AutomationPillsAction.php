<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AutomationPillsAction implements AdditionalDataHolder, Parsable 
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
     * @var AutomationPillsAction_ranking|null $ranking The ranking property
    */
    private ?AutomationPillsAction_ranking $ranking = null;
    
    /**
     * @var AutomationPillsAction_source|null $source The source property
    */
    private ?AutomationPillsAction_source $source = null;
    
    /**
     * @var array<AutomationPillVariant>|null $variants The variants property
    */
    private ?array $variants = null;
    
    /**
     * Instantiates a new AutomationPillsAction and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setRanking(new AutomationPillsAction_ranking('manual'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationPillsAction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationPillsAction {
        return new AutomationPillsAction();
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
            'ranking' => fn(ParseNode $n) => $o->setRanking($n->getEnumValue(AutomationPillsAction_ranking::class)),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(AutomationPillsAction_source::class)),
            'variants' => fn(ParseNode $n) => $o->setVariants($n->getCollectionOfObjectValues([AutomationPillVariant::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the ranking property value. The ranking property
     * @return AutomationPillsAction_ranking|null
    */
    public function getRanking(): ?AutomationPillsAction_ranking {
        return $this->ranking;
    }

    /**
     * Gets the source property value. The source property
     * @return AutomationPillsAction_source|null
    */
    public function getSource(): ?AutomationPillsAction_source {
        return $this->source;
    }

    /**
     * Gets the variants property value. The variants property
     * @return array<AutomationPillVariant>|null
    */
    public function getVariants(): ?array {
        return $this->variants;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('ai', $this->getAi());
        $writer->writeCollectionOfObjectValues('static', $this->getEscapedStatic());
        $writer->writeEnumValue('ranking', $this->getRanking());
        $writer->writeEnumValue('source', $this->getSource());
        $writer->writeCollectionOfObjectValues('variants', $this->getVariants());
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
     * Sets the ranking property value. The ranking property
     * @param AutomationPillsAction_ranking|null $value Value to set for the ranking property.
    */
    public function setRanking(?AutomationPillsAction_ranking $value): void {
        $this->ranking = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param AutomationPillsAction_source|null $value Value to set for the source property.
    */
    public function setSource(?AutomationPillsAction_source $value): void {
        $this->source = $value;
    }

    /**
     * Sets the variants property value. The variants property
     * @param array<AutomationPillVariant>|null $value Value to set for the variants property.
    */
    public function setVariants(?array $value): void {
        $this->variants = $value;
    }

}
