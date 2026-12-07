<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DomainVerificationRecordDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $expectedValue Value the record must hold (or contain, per matchMode)
    */
    private ?string $expectedValue = null;
    
    /**
     * @var DomainVerificationRecordDto_matchMode|null $matchMode The matchMode property
    */
    private ?DomainVerificationRecordDto_matchMode $matchMode = null;
    
    /**
     * @var string|null $name FQDN the customer must create
    */
    private ?string $name = null;
    
    /**
     * @var string|null $observedValue Last value observed in DNS
    */
    private ?string $observedValue = null;
    
    /**
     * @var DomainVerificationRecordDto_recordType|null $recordType The recordType property
    */
    private ?DomainVerificationRecordDto_recordType $recordType = null;
    
    /**
     * @var DomainVerificationRecordDto_role|null $role The role property
    */
    private ?DomainVerificationRecordDto_role $role = null;
    
    /**
     * @var bool|null $verified Whether this record currently matches
    */
    private ?bool $verified = null;
    
    /**
     * Instantiates a new DomainVerificationRecordDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DomainVerificationRecordDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DomainVerificationRecordDto {
        return new DomainVerificationRecordDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the expectedValue property value. Value the record must hold (or contain, per matchMode)
     * @return string|null
    */
    public function getExpectedValue(): ?string {
        return $this->expectedValue;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'expectedValue' => fn(ParseNode $n) => $o->setExpectedValue($n->getStringValue()),
            'matchMode' => fn(ParseNode $n) => $o->setMatchMode($n->getEnumValue(DomainVerificationRecordDto_matchMode::class)),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'observedValue' => fn(ParseNode $n) => $o->setObservedValue($n->getStringValue()),
            'recordType' => fn(ParseNode $n) => $o->setRecordType($n->getEnumValue(DomainVerificationRecordDto_recordType::class)),
            'role' => fn(ParseNode $n) => $o->setRole($n->getEnumValue(DomainVerificationRecordDto_role::class)),
            'verified' => fn(ParseNode $n) => $o->setVerified($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the matchMode property value. The matchMode property
     * @return DomainVerificationRecordDto_matchMode|null
    */
    public function getMatchMode(): ?DomainVerificationRecordDto_matchMode {
        return $this->matchMode;
    }

    /**
     * Gets the name property value. FQDN the customer must create
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the observedValue property value. Last value observed in DNS
     * @return string|null
    */
    public function getObservedValue(): ?string {
        return $this->observedValue;
    }

    /**
     * Gets the recordType property value. The recordType property
     * @return DomainVerificationRecordDto_recordType|null
    */
    public function getRecordType(): ?DomainVerificationRecordDto_recordType {
        return $this->recordType;
    }

    /**
     * Gets the role property value. The role property
     * @return DomainVerificationRecordDto_role|null
    */
    public function getRole(): ?DomainVerificationRecordDto_role {
        return $this->role;
    }

    /**
     * Gets the verified property value. Whether this record currently matches
     * @return bool|null
    */
    public function getVerified(): ?bool {
        return $this->verified;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('expectedValue', $this->getExpectedValue());
        $writer->writeEnumValue('matchMode', $this->getMatchMode());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('observedValue', $this->getObservedValue());
        $writer->writeEnumValue('recordType', $this->getRecordType());
        $writer->writeEnumValue('role', $this->getRole());
        $writer->writeBooleanValue('verified', $this->getVerified());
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
     * Sets the expectedValue property value. Value the record must hold (or contain, per matchMode)
     * @param string|null $value Value to set for the expectedValue property.
    */
    public function setExpectedValue(?string $value): void {
        $this->expectedValue = $value;
    }

    /**
     * Sets the matchMode property value. The matchMode property
     * @param DomainVerificationRecordDto_matchMode|null $value Value to set for the matchMode property.
    */
    public function setMatchMode(?DomainVerificationRecordDto_matchMode $value): void {
        $this->matchMode = $value;
    }

    /**
     * Sets the name property value. FQDN the customer must create
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the observedValue property value. Last value observed in DNS
     * @param string|null $value Value to set for the observedValue property.
    */
    public function setObservedValue(?string $value): void {
        $this->observedValue = $value;
    }

    /**
     * Sets the recordType property value. The recordType property
     * @param DomainVerificationRecordDto_recordType|null $value Value to set for the recordType property.
    */
    public function setRecordType(?DomainVerificationRecordDto_recordType $value): void {
        $this->recordType = $value;
    }

    /**
     * Sets the role property value. The role property
     * @param DomainVerificationRecordDto_role|null $value Value to set for the role property.
    */
    public function setRole(?DomainVerificationRecordDto_role $value): void {
        $this->role = $value;
    }

    /**
     * Sets the verified property value. Whether this record currently matches
     * @param bool|null $value Value to set for the verified property.
    */
    public function setVerified(?bool $value): void {
        $this->verified = $value;
    }

}
