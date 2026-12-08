<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class QuoteFormulaSnapshot implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var QuoteFormulaSnapshot_inputs|null $inputs Validated numeric inputs used for rating
    */
    private ?QuoteFormulaSnapshot_inputs $inputs = null;
    
    /**
     * @var bool|null $instantBindable Whether instant bind is allowed for this rated amount
    */
    private ?bool $instantBindable = null;
    
    /**
     * @var float|null $matchedTierIndex Index into formula.basePremium.tiers for the matched tier
    */
    private ?float $matchedTierIndex = null;
    
    /**
     * @var float|null $ratedAmount Rated amount after formula.ratedAmount rules
    */
    private ?float $ratedAmount = null;
    
    /**
     * @var string|null $ratedAmountLabel Display label for the rated amount (from formula config)
    */
    private ?string $ratedAmountLabel = null;
    
    /**
     * Instantiates a new QuoteFormulaSnapshot and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return QuoteFormulaSnapshot
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): QuoteFormulaSnapshot {
        return new QuoteFormulaSnapshot();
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
            'inputs' => fn(ParseNode $n) => $o->setInputs($n->getObjectValue([QuoteFormulaSnapshot_inputs::class, 'createFromDiscriminatorValue'])),
            'instantBindable' => fn(ParseNode $n) => $o->setInstantBindable($n->getBooleanValue()),
            'matchedTierIndex' => fn(ParseNode $n) => $o->setMatchedTierIndex($n->getFloatValue()),
            'ratedAmount' => fn(ParseNode $n) => $o->setRatedAmount($n->getFloatValue()),
            'ratedAmountLabel' => fn(ParseNode $n) => $o->setRatedAmountLabel($n->getStringValue()),
        ];
    }

    /**
     * Gets the inputs property value. Validated numeric inputs used for rating
     * @return QuoteFormulaSnapshot_inputs|null
    */
    public function getInputs(): ?QuoteFormulaSnapshot_inputs {
        return $this->inputs;
    }

    /**
     * Gets the instantBindable property value. Whether instant bind is allowed for this rated amount
     * @return bool|null
    */
    public function getInstantBindable(): ?bool {
        return $this->instantBindable;
    }

    /**
     * Gets the matchedTierIndex property value. Index into formula.basePremium.tiers for the matched tier
     * @return float|null
    */
    public function getMatchedTierIndex(): ?float {
        return $this->matchedTierIndex;
    }

    /**
     * Gets the ratedAmount property value. Rated amount after formula.ratedAmount rules
     * @return float|null
    */
    public function getRatedAmount(): ?float {
        return $this->ratedAmount;
    }

    /**
     * Gets the ratedAmountLabel property value. Display label for the rated amount (from formula config)
     * @return string|null
    */
    public function getRatedAmountLabel(): ?string {
        return $this->ratedAmountLabel;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('inputs', $this->getInputs());
        $writer->writeBooleanValue('instantBindable', $this->getInstantBindable());
        $writer->writeFloatValue('matchedTierIndex', $this->getMatchedTierIndex());
        $writer->writeFloatValue('ratedAmount', $this->getRatedAmount());
        $writer->writeStringValue('ratedAmountLabel', $this->getRatedAmountLabel());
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
     * Sets the inputs property value. Validated numeric inputs used for rating
     * @param QuoteFormulaSnapshot_inputs|null $value Value to set for the inputs property.
    */
    public function setInputs(?QuoteFormulaSnapshot_inputs $value): void {
        $this->inputs = $value;
    }

    /**
     * Sets the instantBindable property value. Whether instant bind is allowed for this rated amount
     * @param bool|null $value Value to set for the instantBindable property.
    */
    public function setInstantBindable(?bool $value): void {
        $this->instantBindable = $value;
    }

    /**
     * Sets the matchedTierIndex property value. Index into formula.basePremium.tiers for the matched tier
     * @param float|null $value Value to set for the matchedTierIndex property.
    */
    public function setMatchedTierIndex(?float $value): void {
        $this->matchedTierIndex = $value;
    }

    /**
     * Sets the ratedAmount property value. Rated amount after formula.ratedAmount rules
     * @param float|null $value Value to set for the ratedAmount property.
    */
    public function setRatedAmount(?float $value): void {
        $this->ratedAmount = $value;
    }

    /**
     * Sets the ratedAmountLabel property value. Display label for the rated amount (from formula config)
     * @param string|null $value Value to set for the ratedAmountLabel property.
    */
    public function setRatedAmountLabel(?string $value): void {
        $this->ratedAmountLabel = $value;
    }

}
