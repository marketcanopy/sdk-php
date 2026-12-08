<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrSessionParty implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $e164 E.164 formatted phone number (when applicable)
    */
    private ?string $e164 = null;
    
    /**
     * @var string|null $name Display name (if known)
    */
    private ?string $name = null;
    
    /**
     * @var string|null $providerPartyId Raw provider party identifier (for debugging)
    */
    private ?string $providerPartyId = null;
    
    /**
     * @var ObjectId|null $refId Referenced entity ID
    */
    private ?ObjectId $refId = null;
    
    /**
     * @var CdrSessionParty_refType|null $refType Referenced entity type (application-level; not Mongoose refPath)
    */
    private ?CdrSessionParty_refType $refType = null;
    
    /**
     * Instantiates a new CdrSessionParty and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrSessionParty
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrSessionParty {
        return new CdrSessionParty();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the e164 property value. E.164 formatted phone number (when applicable)
     * @return string|null
    */
    public function getE164(): ?string {
        return $this->e164;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'e164' => fn(ParseNode $n) => $o->setE164($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'providerPartyId' => fn(ParseNode $n) => $o->setProviderPartyId($n->getStringValue()),
            'refId' => fn(ParseNode $n) => $o->setRefId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'refType' => fn(ParseNode $n) => $o->setRefType($n->getEnumValue(CdrSessionParty_refType::class)),
        ];
    }

    /**
     * Gets the name property value. Display name (if known)
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the providerPartyId property value. Raw provider party identifier (for debugging)
     * @return string|null
    */
    public function getProviderPartyId(): ?string {
        return $this->providerPartyId;
    }

    /**
     * Gets the refId property value. Referenced entity ID
     * @return ObjectId|null
    */
    public function getRefId(): ?ObjectId {
        return $this->refId;
    }

    /**
     * Gets the refType property value. Referenced entity type (application-level; not Mongoose refPath)
     * @return CdrSessionParty_refType|null
    */
    public function getRefType(): ?CdrSessionParty_refType {
        return $this->refType;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('e164', $this->getE164());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('providerPartyId', $this->getProviderPartyId());
        $writer->writeObjectValue('refId', $this->getRefId());
        $writer->writeEnumValue('refType', $this->getRefType());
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
     * Sets the e164 property value. E.164 formatted phone number (when applicable)
     * @param string|null $value Value to set for the e164 property.
    */
    public function setE164(?string $value): void {
        $this->e164 = $value;
    }

    /**
     * Sets the name property value. Display name (if known)
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the providerPartyId property value. Raw provider party identifier (for debugging)
     * @param string|null $value Value to set for the providerPartyId property.
    */
    public function setProviderPartyId(?string $value): void {
        $this->providerPartyId = $value;
    }

    /**
     * Sets the refId property value. Referenced entity ID
     * @param ObjectId|null $value Value to set for the refId property.
    */
    public function setRefId(?ObjectId $value): void {
        $this->refId = $value;
    }

    /**
     * Sets the refType property value. Referenced entity type (application-level; not Mongoose refPath)
     * @param CdrSessionParty_refType|null $value Value to set for the refType property.
    */
    public function setRefType(?CdrSessionParty_refType $value): void {
        $this->refType = $value;
    }

}
