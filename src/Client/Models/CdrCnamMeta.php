<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrCnamMeta implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $carrierName Carrier or network the number belongs to, as the lookup reported it
    */
    private ?string $carrierName = null;
    
    /**
     * @var string|null $countryCode ISO 3166-1 alpha-2 country the number is registered in
    */
    private ?string $countryCode = null;
    
    /**
     * @var CdrCnamMeta_funding|null $funding The funding property
    */
    private ?CdrCnamMeta_funding $funding = null;
    
    /**
     * @var CdrCnamMeta_lineType|null $lineType The lineType property
    */
    private ?CdrCnamMeta_lineType $lineType = null;
    
    /**
     * @var DateTime|null $lookedUpAt When the lookup completed
    */
    private ?DateTime $lookedUpAt = null;
    
    /**
     * @var string|null $name Normalized caller name the lookup resolved
    */
    private ?string $name = null;
    
    /**
     * @var CdrCnamPortability|null $portability Portability facts, stored for later analysis and not shown
    */
    private ?CdrCnamPortability $portability = null;
    
    /**
     * @var string|null $provider Provider adapter key (e.g. telnyx)
    */
    private ?string $provider = null;
    
    /**
     * @var CdrCnamMeta_status|null $status The status property
    */
    private ?CdrCnamMeta_status $status = null;
    
    /**
     * Instantiates a new CdrCnamMeta and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrCnamMeta
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrCnamMeta {
        return new CdrCnamMeta();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the carrierName property value. Carrier or network the number belongs to, as the lookup reported it
     * @return string|null
    */
    public function getCarrierName(): ?string {
        return $this->carrierName;
    }

    /**
     * Gets the countryCode property value. ISO 3166-1 alpha-2 country the number is registered in
     * @return string|null
    */
    public function getCountryCode(): ?string {
        return $this->countryCode;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'carrierName' => fn(ParseNode $n) => $o->setCarrierName($n->getStringValue()),
            'countryCode' => fn(ParseNode $n) => $o->setCountryCode($n->getStringValue()),
            'funding' => fn(ParseNode $n) => $o->setFunding($n->getEnumValue(CdrCnamMeta_funding::class)),
            'lineType' => fn(ParseNode $n) => $o->setLineType($n->getEnumValue(CdrCnamMeta_lineType::class)),
            'lookedUpAt' => fn(ParseNode $n) => $o->setLookedUpAt($n->getDateTimeValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'portability' => fn(ParseNode $n) => $o->setPortability($n->getObjectValue([CdrCnamPortability::class, 'createFromDiscriminatorValue'])),
            'provider' => fn(ParseNode $n) => $o->setProvider($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(CdrCnamMeta_status::class)),
        ];
    }

    /**
     * Gets the funding property value. The funding property
     * @return CdrCnamMeta_funding|null
    */
    public function getFunding(): ?CdrCnamMeta_funding {
        return $this->funding;
    }

    /**
     * Gets the lineType property value. The lineType property
     * @return CdrCnamMeta_lineType|null
    */
    public function getLineType(): ?CdrCnamMeta_lineType {
        return $this->lineType;
    }

    /**
     * Gets the lookedUpAt property value. When the lookup completed
     * @return DateTime|null
    */
    public function getLookedUpAt(): ?DateTime {
        return $this->lookedUpAt;
    }

    /**
     * Gets the name property value. Normalized caller name the lookup resolved
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the portability property value. Portability facts, stored for later analysis and not shown
     * @return CdrCnamPortability|null
    */
    public function getPortability(): ?CdrCnamPortability {
        return $this->portability;
    }

    /**
     * Gets the provider property value. Provider adapter key (e.g. telnyx)
     * @return string|null
    */
    public function getProvider(): ?string {
        return $this->provider;
    }

    /**
     * Gets the status property value. The status property
     * @return CdrCnamMeta_status|null
    */
    public function getStatus(): ?CdrCnamMeta_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('carrierName', $this->getCarrierName());
        $writer->writeStringValue('countryCode', $this->getCountryCode());
        $writer->writeEnumValue('funding', $this->getFunding());
        $writer->writeEnumValue('lineType', $this->getLineType());
        $writer->writeDateTimeValue('lookedUpAt', $this->getLookedUpAt());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('portability', $this->getPortability());
        $writer->writeStringValue('provider', $this->getProvider());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the carrierName property value. Carrier or network the number belongs to, as the lookup reported it
     * @param string|null $value Value to set for the carrierName property.
    */
    public function setCarrierName(?string $value): void {
        $this->carrierName = $value;
    }

    /**
     * Sets the countryCode property value. ISO 3166-1 alpha-2 country the number is registered in
     * @param string|null $value Value to set for the countryCode property.
    */
    public function setCountryCode(?string $value): void {
        $this->countryCode = $value;
    }

    /**
     * Sets the funding property value. The funding property
     * @param CdrCnamMeta_funding|null $value Value to set for the funding property.
    */
    public function setFunding(?CdrCnamMeta_funding $value): void {
        $this->funding = $value;
    }

    /**
     * Sets the lineType property value. The lineType property
     * @param CdrCnamMeta_lineType|null $value Value to set for the lineType property.
    */
    public function setLineType(?CdrCnamMeta_lineType $value): void {
        $this->lineType = $value;
    }

    /**
     * Sets the lookedUpAt property value. When the lookup completed
     * @param DateTime|null $value Value to set for the lookedUpAt property.
    */
    public function setLookedUpAt(?DateTime $value): void {
        $this->lookedUpAt = $value;
    }

    /**
     * Sets the name property value. Normalized caller name the lookup resolved
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the portability property value. Portability facts, stored for later analysis and not shown
     * @param CdrCnamPortability|null $value Value to set for the portability property.
    */
    public function setPortability(?CdrCnamPortability $value): void {
        $this->portability = $value;
    }

    /**
     * Sets the provider property value. Provider adapter key (e.g. telnyx)
     * @param string|null $value Value to set for the provider property.
    */
    public function setProvider(?string $value): void {
        $this->provider = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param CdrCnamMeta_status|null $value Value to set for the status property.
    */
    public function setStatus(?CdrCnamMeta_status $value): void {
        $this->status = $value;
    }

}
