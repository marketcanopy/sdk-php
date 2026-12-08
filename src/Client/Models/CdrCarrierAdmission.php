<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrCarrierAdmission implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $admissionId Identity carried on the bridge to each leg
    */
    private ?string $admissionId = null;
    
    /**
     * @var array<CdrCarrierAdmissionCandidate>|null $candidates Every candidate carrier, in failover order
    */
    private ?array $candidates = null;
    
    /**
     * @var DateTime|null $capturedAt When the terms were frozen
    */
    private ?DateTime $capturedAt = null;
    
    /**
     * @var string|null $destinationE164 Destination admitted to, E.164
    */
    private ?string $destinationE164 = null;
    
    /**
     * @var string|null $numberType Number class of the destination
    */
    private ?string $numberType = null;
    
    /**
     * @var string|null $rateTier Pooling tier of the first candidate that carried sell terms. Absent when no candidate did, which makes the leg unpriced rather than guessed.
    */
    private ?string $rateTier = null;
    
    /**
     * Instantiates a new CdrCarrierAdmission and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrCarrierAdmission
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrCarrierAdmission {
        return new CdrCarrierAdmission();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the admissionId property value. Identity carried on the bridge to each leg
     * @return string|null
    */
    public function getAdmissionId(): ?string {
        return $this->admissionId;
    }

    /**
     * Gets the candidates property value. Every candidate carrier, in failover order
     * @return array<CdrCarrierAdmissionCandidate>|null
    */
    public function getCandidates(): ?array {
        return $this->candidates;
    }

    /**
     * Gets the capturedAt property value. When the terms were frozen
     * @return DateTime|null
    */
    public function getCapturedAt(): ?DateTime {
        return $this->capturedAt;
    }

    /**
     * Gets the destinationE164 property value. Destination admitted to, E.164
     * @return string|null
    */
    public function getDestinationE164(): ?string {
        return $this->destinationE164;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'admissionId' => fn(ParseNode $n) => $o->setAdmissionId($n->getStringValue()),
            'candidates' => fn(ParseNode $n) => $o->setCandidates($n->getCollectionOfObjectValues([CdrCarrierAdmissionCandidate::class, 'createFromDiscriminatorValue'])),
            'capturedAt' => fn(ParseNode $n) => $o->setCapturedAt($n->getDateTimeValue()),
            'destinationE164' => fn(ParseNode $n) => $o->setDestinationE164($n->getStringValue()),
            'numberType' => fn(ParseNode $n) => $o->setNumberType($n->getStringValue()),
            'rateTier' => fn(ParseNode $n) => $o->setRateTier($n->getStringValue()),
        ];
    }

    /**
     * Gets the numberType property value. Number class of the destination
     * @return string|null
    */
    public function getNumberType(): ?string {
        return $this->numberType;
    }

    /**
     * Gets the rateTier property value. Pooling tier of the first candidate that carried sell terms. Absent when no candidate did, which makes the leg unpriced rather than guessed.
     * @return string|null
    */
    public function getRateTier(): ?string {
        return $this->rateTier;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('admissionId', $this->getAdmissionId());
        $writer->writeCollectionOfObjectValues('candidates', $this->getCandidates());
        $writer->writeDateTimeValue('capturedAt', $this->getCapturedAt());
        $writer->writeStringValue('destinationE164', $this->getDestinationE164());
        $writer->writeStringValue('numberType', $this->getNumberType());
        $writer->writeStringValue('rateTier', $this->getRateTier());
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
     * Sets the admissionId property value. Identity carried on the bridge to each leg
     * @param string|null $value Value to set for the admissionId property.
    */
    public function setAdmissionId(?string $value): void {
        $this->admissionId = $value;
    }

    /**
     * Sets the candidates property value. Every candidate carrier, in failover order
     * @param array<CdrCarrierAdmissionCandidate>|null $value Value to set for the candidates property.
    */
    public function setCandidates(?array $value): void {
        $this->candidates = $value;
    }

    /**
     * Sets the capturedAt property value. When the terms were frozen
     * @param DateTime|null $value Value to set for the capturedAt property.
    */
    public function setCapturedAt(?DateTime $value): void {
        $this->capturedAt = $value;
    }

    /**
     * Sets the destinationE164 property value. Destination admitted to, E.164
     * @param string|null $value Value to set for the destinationE164 property.
    */
    public function setDestinationE164(?string $value): void {
        $this->destinationE164 = $value;
    }

    /**
     * Sets the numberType property value. Number class of the destination
     * @param string|null $value Value to set for the numberType property.
    */
    public function setNumberType(?string $value): void {
        $this->numberType = $value;
    }

    /**
     * Sets the rateTier property value. Pooling tier of the first candidate that carried sell terms. Absent when no candidate did, which makes the leg unpriced rather than guessed.
     * @param string|null $value Value to set for the rateTier property.
    */
    public function setRateTier(?string $value): void {
        $this->rateTier = $value;
    }

}
