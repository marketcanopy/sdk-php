<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrSessionParticipant implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $durationSeconds The durationSeconds property
    */
    private ?float $durationSeconds = null;
    
    /**
     * @var string|null $e164 E.164 formatted phone number (when applicable)
    */
    private ?string $e164 = null;
    
    /**
     * @var DateTime|null $joinedAt The joinedAt property
    */
    private ?DateTime $joinedAt = null;
    
    /**
     * @var DateTime|null $leftAt The leftAt property
    */
    private ?DateTime $leftAt = null;
    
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
     * @var CdrSessionParticipant_refType|null $refType Referenced entity type (application-level; not Mongoose refPath)
    */
    private ?CdrSessionParticipant_refType $refType = null;
    
    /**
     * @var CdrSessionParticipant_role|null $role The role property
    */
    private ?CdrSessionParticipant_role $role = null;
    
    /**
     * Instantiates a new CdrSessionParticipant and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrSessionParticipant
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrSessionParticipant {
        return new CdrSessionParticipant();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the durationSeconds property value. The durationSeconds property
     * @return float|null
    */
    public function getDurationSeconds(): ?float {
        return $this->durationSeconds;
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
            'durationSeconds' => fn(ParseNode $n) => $o->setDurationSeconds($n->getFloatValue()),
            'e164' => fn(ParseNode $n) => $o->setE164($n->getStringValue()),
            'joinedAt' => fn(ParseNode $n) => $o->setJoinedAt($n->getDateTimeValue()),
            'leftAt' => fn(ParseNode $n) => $o->setLeftAt($n->getDateTimeValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'providerPartyId' => fn(ParseNode $n) => $o->setProviderPartyId($n->getStringValue()),
            'refId' => fn(ParseNode $n) => $o->setRefId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'refType' => fn(ParseNode $n) => $o->setRefType($n->getEnumValue(CdrSessionParticipant_refType::class)),
            'role' => fn(ParseNode $n) => $o->setRole($n->getEnumValue(CdrSessionParticipant_role::class)),
        ];
    }

    /**
     * Gets the joinedAt property value. The joinedAt property
     * @return DateTime|null
    */
    public function getJoinedAt(): ?DateTime {
        return $this->joinedAt;
    }

    /**
     * Gets the leftAt property value. The leftAt property
     * @return DateTime|null
    */
    public function getLeftAt(): ?DateTime {
        return $this->leftAt;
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
     * @return CdrSessionParticipant_refType|null
    */
    public function getRefType(): ?CdrSessionParticipant_refType {
        return $this->refType;
    }

    /**
     * Gets the role property value. The role property
     * @return CdrSessionParticipant_role|null
    */
    public function getRole(): ?CdrSessionParticipant_role {
        return $this->role;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('durationSeconds', $this->getDurationSeconds());
        $writer->writeStringValue('e164', $this->getE164());
        $writer->writeDateTimeValue('joinedAt', $this->getJoinedAt());
        $writer->writeDateTimeValue('leftAt', $this->getLeftAt());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('providerPartyId', $this->getProviderPartyId());
        $writer->writeObjectValue('refId', $this->getRefId());
        $writer->writeEnumValue('refType', $this->getRefType());
        $writer->writeEnumValue('role', $this->getRole());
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
     * Sets the durationSeconds property value. The durationSeconds property
     * @param float|null $value Value to set for the durationSeconds property.
    */
    public function setDurationSeconds(?float $value): void {
        $this->durationSeconds = $value;
    }

    /**
     * Sets the e164 property value. E.164 formatted phone number (when applicable)
     * @param string|null $value Value to set for the e164 property.
    */
    public function setE164(?string $value): void {
        $this->e164 = $value;
    }

    /**
     * Sets the joinedAt property value. The joinedAt property
     * @param DateTime|null $value Value to set for the joinedAt property.
    */
    public function setJoinedAt(?DateTime $value): void {
        $this->joinedAt = $value;
    }

    /**
     * Sets the leftAt property value. The leftAt property
     * @param DateTime|null $value Value to set for the leftAt property.
    */
    public function setLeftAt(?DateTime $value): void {
        $this->leftAt = $value;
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
     * @param CdrSessionParticipant_refType|null $value Value to set for the refType property.
    */
    public function setRefType(?CdrSessionParticipant_refType $value): void {
        $this->refType = $value;
    }

    /**
     * Sets the role property value. The role property
     * @param CdrSessionParticipant_role|null $value Value to set for the role property.
    */
    public function setRole(?CdrSessionParticipant_role $value): void {
        $this->role = $value;
    }

}
