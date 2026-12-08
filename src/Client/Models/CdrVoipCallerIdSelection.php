<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrVoipCallerIdSelection implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $matchedAreaCode `number_pool` only: true when a pool member local to the destination was presented, false when the fallback was. Left UNSET for every other type, so "not a pool" and "a pool that fell back" stay distinct — a default of false would merge them.
    */
    private ?bool $matchedAreaCode = null;
    
    /**
     * @var CdrVoipCallerIdSelection_origin|null $origin Which configuration won the precedence chain
    */
    private ?CdrVoipCallerIdSelection_origin $origin = null;
    
    /**
     * @var CdrVoipCallerIdSelection_source|null $source The stored caller-ID contract type that produced the number. Unset when the number came from somewhere that is not a stored contract (an assigned work number, a platform DID) or when nothing resolved.
    */
    private ?CdrVoipCallerIdSelection_source $source = null;
    
    /**
     * Instantiates a new CdrVoipCallerIdSelection and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrVoipCallerIdSelection
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrVoipCallerIdSelection {
        return new CdrVoipCallerIdSelection();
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
            'matchedAreaCode' => fn(ParseNode $n) => $o->setMatchedAreaCode($n->getBooleanValue()),
            'origin' => fn(ParseNode $n) => $o->setOrigin($n->getEnumValue(CdrVoipCallerIdSelection_origin::class)),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(CdrVoipCallerIdSelection_source::class)),
        ];
    }

    /**
     * Gets the matchedAreaCode property value. `number_pool` only: true when a pool member local to the destination was presented, false when the fallback was. Left UNSET for every other type, so "not a pool" and "a pool that fell back" stay distinct — a default of false would merge them.
     * @return bool|null
    */
    public function getMatchedAreaCode(): ?bool {
        return $this->matchedAreaCode;
    }

    /**
     * Gets the origin property value. Which configuration won the precedence chain
     * @return CdrVoipCallerIdSelection_origin|null
    */
    public function getOrigin(): ?CdrVoipCallerIdSelection_origin {
        return $this->origin;
    }

    /**
     * Gets the source property value. The stored caller-ID contract type that produced the number. Unset when the number came from somewhere that is not a stored contract (an assigned work number, a platform DID) or when nothing resolved.
     * @return CdrVoipCallerIdSelection_source|null
    */
    public function getSource(): ?CdrVoipCallerIdSelection_source {
        return $this->source;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('matchedAreaCode', $this->getMatchedAreaCode());
        $writer->writeEnumValue('origin', $this->getOrigin());
        $writer->writeEnumValue('source', $this->getSource());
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
     * Sets the matchedAreaCode property value. `number_pool` only: true when a pool member local to the destination was presented, false when the fallback was. Left UNSET for every other type, so "not a pool" and "a pool that fell back" stay distinct — a default of false would merge them.
     * @param bool|null $value Value to set for the matchedAreaCode property.
    */
    public function setMatchedAreaCode(?bool $value): void {
        $this->matchedAreaCode = $value;
    }

    /**
     * Sets the origin property value. Which configuration won the precedence chain
     * @param CdrVoipCallerIdSelection_origin|null $value Value to set for the origin property.
    */
    public function setOrigin(?CdrVoipCallerIdSelection_origin $value): void {
        $this->origin = $value;
    }

    /**
     * Sets the source property value. The stored caller-ID contract type that produced the number. Unset when the number came from somewhere that is not a stored contract (an assigned work number, a platform DID) or when nothing resolved.
     * @param CdrVoipCallerIdSelection_source|null $value Value to set for the source property.
    */
    public function setSource(?CdrVoipCallerIdSelection_source $value): void {
        $this->source = $value;
    }

}
