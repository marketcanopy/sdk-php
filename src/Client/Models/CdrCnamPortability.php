<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrCnamPortability implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $altSpid The altSpid property
    */
    private ?string $altSpid = null;
    
    /**
     * @var string|null $altSpidCarrierName The altSpidCarrierName property
    */
    private ?string $altSpidCarrierName = null;
    
    /**
     * @var string|null $altSpidCarrierType The altSpidCarrierType property
    */
    private ?string $altSpidCarrierType = null;
    
    /**
     * @var string|null $city The city property
    */
    private ?string $city = null;
    
    /**
     * @var string|null $lineType The lineType property
    */
    private ?string $lineType = null;
    
    /**
     * @var string|null $lrn The lrn property
    */
    private ?string $lrn = null;
    
    /**
     * @var string|null $ocn The ocn property
    */
    private ?string $ocn = null;
    
    /**
     * @var string|null $portedDate The portedDate property
    */
    private ?string $portedDate = null;
    
    /**
     * @var string|null $portedStatus The portedStatus property
    */
    private ?string $portedStatus = null;
    
    /**
     * @var string|null $spid The spid property
    */
    private ?string $spid = null;
    
    /**
     * @var string|null $spidCarrierName The spidCarrierName property
    */
    private ?string $spidCarrierName = null;
    
    /**
     * @var string|null $spidCarrierType The spidCarrierType property
    */
    private ?string $spidCarrierType = null;
    
    /**
     * @var string|null $state The state property
    */
    private ?string $state = null;
    
    /**
     * Instantiates a new CdrCnamPortability and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrCnamPortability
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrCnamPortability {
        return new CdrCnamPortability();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the altSpid property value. The altSpid property
     * @return string|null
    */
    public function getAltSpid(): ?string {
        return $this->altSpid;
    }

    /**
     * Gets the altSpidCarrierName property value. The altSpidCarrierName property
     * @return string|null
    */
    public function getAltSpidCarrierName(): ?string {
        return $this->altSpidCarrierName;
    }

    /**
     * Gets the altSpidCarrierType property value. The altSpidCarrierType property
     * @return string|null
    */
    public function getAltSpidCarrierType(): ?string {
        return $this->altSpidCarrierType;
    }

    /**
     * Gets the city property value. The city property
     * @return string|null
    */
    public function getCity(): ?string {
        return $this->city;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'altSpid' => fn(ParseNode $n) => $o->setAltSpid($n->getStringValue()),
            'altSpidCarrierName' => fn(ParseNode $n) => $o->setAltSpidCarrierName($n->getStringValue()),
            'altSpidCarrierType' => fn(ParseNode $n) => $o->setAltSpidCarrierType($n->getStringValue()),
            'city' => fn(ParseNode $n) => $o->setCity($n->getStringValue()),
            'lineType' => fn(ParseNode $n) => $o->setLineType($n->getStringValue()),
            'lrn' => fn(ParseNode $n) => $o->setLrn($n->getStringValue()),
            'ocn' => fn(ParseNode $n) => $o->setOcn($n->getStringValue()),
            'portedDate' => fn(ParseNode $n) => $o->setPortedDate($n->getStringValue()),
            'portedStatus' => fn(ParseNode $n) => $o->setPortedStatus($n->getStringValue()),
            'spid' => fn(ParseNode $n) => $o->setSpid($n->getStringValue()),
            'spidCarrierName' => fn(ParseNode $n) => $o->setSpidCarrierName($n->getStringValue()),
            'spidCarrierType' => fn(ParseNode $n) => $o->setSpidCarrierType($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getStringValue()),
        ];
    }

    /**
     * Gets the lineType property value. The lineType property
     * @return string|null
    */
    public function getLineType(): ?string {
        return $this->lineType;
    }

    /**
     * Gets the lrn property value. The lrn property
     * @return string|null
    */
    public function getLrn(): ?string {
        return $this->lrn;
    }

    /**
     * Gets the ocn property value. The ocn property
     * @return string|null
    */
    public function getOcn(): ?string {
        return $this->ocn;
    }

    /**
     * Gets the portedDate property value. The portedDate property
     * @return string|null
    */
    public function getPortedDate(): ?string {
        return $this->portedDate;
    }

    /**
     * Gets the portedStatus property value. The portedStatus property
     * @return string|null
    */
    public function getPortedStatus(): ?string {
        return $this->portedStatus;
    }

    /**
     * Gets the spid property value. The spid property
     * @return string|null
    */
    public function getSpid(): ?string {
        return $this->spid;
    }

    /**
     * Gets the spidCarrierName property value. The spidCarrierName property
     * @return string|null
    */
    public function getSpidCarrierName(): ?string {
        return $this->spidCarrierName;
    }

    /**
     * Gets the spidCarrierType property value. The spidCarrierType property
     * @return string|null
    */
    public function getSpidCarrierType(): ?string {
        return $this->spidCarrierType;
    }

    /**
     * Gets the state property value. The state property
     * @return string|null
    */
    public function getState(): ?string {
        return $this->state;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('altSpid', $this->getAltSpid());
        $writer->writeStringValue('altSpidCarrierName', $this->getAltSpidCarrierName());
        $writer->writeStringValue('altSpidCarrierType', $this->getAltSpidCarrierType());
        $writer->writeStringValue('city', $this->getCity());
        $writer->writeStringValue('lineType', $this->getLineType());
        $writer->writeStringValue('lrn', $this->getLrn());
        $writer->writeStringValue('ocn', $this->getOcn());
        $writer->writeStringValue('portedDate', $this->getPortedDate());
        $writer->writeStringValue('portedStatus', $this->getPortedStatus());
        $writer->writeStringValue('spid', $this->getSpid());
        $writer->writeStringValue('spidCarrierName', $this->getSpidCarrierName());
        $writer->writeStringValue('spidCarrierType', $this->getSpidCarrierType());
        $writer->writeStringValue('state', $this->getState());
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
     * Sets the altSpid property value. The altSpid property
     * @param string|null $value Value to set for the altSpid property.
    */
    public function setAltSpid(?string $value): void {
        $this->altSpid = $value;
    }

    /**
     * Sets the altSpidCarrierName property value. The altSpidCarrierName property
     * @param string|null $value Value to set for the altSpidCarrierName property.
    */
    public function setAltSpidCarrierName(?string $value): void {
        $this->altSpidCarrierName = $value;
    }

    /**
     * Sets the altSpidCarrierType property value. The altSpidCarrierType property
     * @param string|null $value Value to set for the altSpidCarrierType property.
    */
    public function setAltSpidCarrierType(?string $value): void {
        $this->altSpidCarrierType = $value;
    }

    /**
     * Sets the city property value. The city property
     * @param string|null $value Value to set for the city property.
    */
    public function setCity(?string $value): void {
        $this->city = $value;
    }

    /**
     * Sets the lineType property value. The lineType property
     * @param string|null $value Value to set for the lineType property.
    */
    public function setLineType(?string $value): void {
        $this->lineType = $value;
    }

    /**
     * Sets the lrn property value. The lrn property
     * @param string|null $value Value to set for the lrn property.
    */
    public function setLrn(?string $value): void {
        $this->lrn = $value;
    }

    /**
     * Sets the ocn property value. The ocn property
     * @param string|null $value Value to set for the ocn property.
    */
    public function setOcn(?string $value): void {
        $this->ocn = $value;
    }

    /**
     * Sets the portedDate property value. The portedDate property
     * @param string|null $value Value to set for the portedDate property.
    */
    public function setPortedDate(?string $value): void {
        $this->portedDate = $value;
    }

    /**
     * Sets the portedStatus property value. The portedStatus property
     * @param string|null $value Value to set for the portedStatus property.
    */
    public function setPortedStatus(?string $value): void {
        $this->portedStatus = $value;
    }

    /**
     * Sets the spid property value. The spid property
     * @param string|null $value Value to set for the spid property.
    */
    public function setSpid(?string $value): void {
        $this->spid = $value;
    }

    /**
     * Sets the spidCarrierName property value. The spidCarrierName property
     * @param string|null $value Value to set for the spidCarrierName property.
    */
    public function setSpidCarrierName(?string $value): void {
        $this->spidCarrierName = $value;
    }

    /**
     * Sets the spidCarrierType property value. The spidCarrierType property
     * @param string|null $value Value to set for the spidCarrierType property.
    */
    public function setSpidCarrierType(?string $value): void {
        $this->spidCarrierType = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param string|null $value Value to set for the state property.
    */
    public function setState(?string $value): void {
        $this->state = $value;
    }

}
