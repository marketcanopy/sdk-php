<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class OutboundCallerIdInput implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $fallbackCallerId E.164 considered whenever matching is off, nothing matches, or the pool is empty. Presented only while it is an active, voice-capable number of this organization (ADR 0161); otherwise the pool presents nothing. Required for `number_pool`.
    */
    private ?string $fallbackCallerId = null;
    
    /**
     * @var bool|null $matchDestinationAreaCode Prefer a pool number whose area code matches the dialled destination. Only read for `number_pool`. Defaults to false.
    */
    private ?bool $matchDestinationAreaCode = null;
    
    /**
     * @var string|null $number E.164 number to present. Required for `existing_number` and `external_number`. Changing it clears the verified state (ADR 0161).
    */
    private ?string $number = null;
    
    /**
     * @var array<string>|null $poolNumberIds `PhoneNumber` ids this pool chooses from. Required and non-empty for `number_pool`, ignored for every other type. Accepts CSV or repeatable query params.
    */
    private ?array $poolNumberIds = null;
    
    /**
     * @var OutboundCallerIdInput_type|null $type Which kind of caller ID this configuration names
    */
    private ?OutboundCallerIdInput_type $type = null;
    
    /**
     * Instantiates a new OutboundCallerIdInput and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OutboundCallerIdInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OutboundCallerIdInput {
        return new OutboundCallerIdInput();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the fallbackCallerId property value. E.164 considered whenever matching is off, nothing matches, or the pool is empty. Presented only while it is an active, voice-capable number of this organization (ADR 0161); otherwise the pool presents nothing. Required for `number_pool`.
     * @return string|null
    */
    public function getFallbackCallerId(): ?string {
        return $this->fallbackCallerId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'fallbackCallerId' => fn(ParseNode $n) => $o->setFallbackCallerId($n->getStringValue()),
            'matchDestinationAreaCode' => fn(ParseNode $n) => $o->setMatchDestinationAreaCode($n->getBooleanValue()),
            'number' => fn(ParseNode $n) => $o->setNumber($n->getStringValue()),
            'poolNumberIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setPoolNumberIds($val);
            },
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(OutboundCallerIdInput_type::class)),
        ];
    }

    /**
     * Gets the matchDestinationAreaCode property value. Prefer a pool number whose area code matches the dialled destination. Only read for `number_pool`. Defaults to false.
     * @return bool|null
    */
    public function getMatchDestinationAreaCode(): ?bool {
        return $this->matchDestinationAreaCode;
    }

    /**
     * Gets the number property value. E.164 number to present. Required for `existing_number` and `external_number`. Changing it clears the verified state (ADR 0161).
     * @return string|null
    */
    public function getNumber(): ?string {
        return $this->number;
    }

    /**
     * Gets the poolNumberIds property value. `PhoneNumber` ids this pool chooses from. Required and non-empty for `number_pool`, ignored for every other type. Accepts CSV or repeatable query params.
     * @return array<string>|null
    */
    public function getPoolNumberIds(): ?array {
        return $this->poolNumberIds;
    }

    /**
     * Gets the type property value. Which kind of caller ID this configuration names
     * @return OutboundCallerIdInput_type|null
    */
    public function getType(): ?OutboundCallerIdInput_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('fallbackCallerId', $this->getFallbackCallerId());
        $writer->writeBooleanValue('matchDestinationAreaCode', $this->getMatchDestinationAreaCode());
        $writer->writeStringValue('number', $this->getNumber());
        $writer->writeCollectionOfPrimitiveValues('poolNumberIds', $this->getPoolNumberIds());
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
     * Sets the fallbackCallerId property value. E.164 considered whenever matching is off, nothing matches, or the pool is empty. Presented only while it is an active, voice-capable number of this organization (ADR 0161); otherwise the pool presents nothing. Required for `number_pool`.
     * @param string|null $value Value to set for the fallbackCallerId property.
    */
    public function setFallbackCallerId(?string $value): void {
        $this->fallbackCallerId = $value;
    }

    /**
     * Sets the matchDestinationAreaCode property value. Prefer a pool number whose area code matches the dialled destination. Only read for `number_pool`. Defaults to false.
     * @param bool|null $value Value to set for the matchDestinationAreaCode property.
    */
    public function setMatchDestinationAreaCode(?bool $value): void {
        $this->matchDestinationAreaCode = $value;
    }

    /**
     * Sets the number property value. E.164 number to present. Required for `existing_number` and `external_number`. Changing it clears the verified state (ADR 0161).
     * @param string|null $value Value to set for the number property.
    */
    public function setNumber(?string $value): void {
        $this->number = $value;
    }

    /**
     * Sets the poolNumberIds property value. `PhoneNumber` ids this pool chooses from. Required and non-empty for `number_pool`, ignored for every other type. Accepts CSV or repeatable query params.
     * @param array<string>|null $value Value to set for the poolNumberIds property.
    */
    public function setPoolNumberIds(?array $value): void {
        $this->poolNumberIds = $value;
    }

    /**
     * Sets the type property value. Which kind of caller ID this configuration names
     * @param OutboundCallerIdInput_type|null $value Value to set for the type property.
    */
    public function setType(?OutboundCallerIdInput_type $value): void {
        $this->type = $value;
    }

}
