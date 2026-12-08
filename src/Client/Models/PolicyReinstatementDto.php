<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PolicyReinstatementDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $originalCancellationDate The originalCancellationDate property
    */
    private ?DateTime $originalCancellationDate = null;
    
    /**
     * @var DateTime|null $reinstatedAt The reinstatedAt property
    */
    private ?DateTime $reinstatedAt = null;
    
    /**
     * @var string|null $reinstatedBy User id who reinstated
    */
    private ?string $reinstatedBy = null;
    
    /**
     * @var string|null $source Source: 'admin' | 'carrier_api' | 'system'
    */
    private ?string $source = null;
    
    /**
     * Instantiates a new PolicyReinstatementDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PolicyReinstatementDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PolicyReinstatementDto {
        return new PolicyReinstatementDto();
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
            'originalCancellationDate' => fn(ParseNode $n) => $o->setOriginalCancellationDate($n->getDateTimeValue()),
            'reinstatedAt' => fn(ParseNode $n) => $o->setReinstatedAt($n->getDateTimeValue()),
            'reinstatedBy' => fn(ParseNode $n) => $o->setReinstatedBy($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getStringValue()),
        ];
    }

    /**
     * Gets the originalCancellationDate property value. The originalCancellationDate property
     * @return DateTime|null
    */
    public function getOriginalCancellationDate(): ?DateTime {
        return $this->originalCancellationDate;
    }

    /**
     * Gets the reinstatedAt property value. The reinstatedAt property
     * @return DateTime|null
    */
    public function getReinstatedAt(): ?DateTime {
        return $this->reinstatedAt;
    }

    /**
     * Gets the reinstatedBy property value. User id who reinstated
     * @return string|null
    */
    public function getReinstatedBy(): ?string {
        return $this->reinstatedBy;
    }

    /**
     * Gets the source property value. Source: 'admin' | 'carrier_api' | 'system'
     * @return string|null
    */
    public function getSource(): ?string {
        return $this->source;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('originalCancellationDate', $this->getOriginalCancellationDate());
        $writer->writeDateTimeValue('reinstatedAt', $this->getReinstatedAt());
        $writer->writeStringValue('reinstatedBy', $this->getReinstatedBy());
        $writer->writeStringValue('source', $this->getSource());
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
     * Sets the originalCancellationDate property value. The originalCancellationDate property
     * @param DateTime|null $value Value to set for the originalCancellationDate property.
    */
    public function setOriginalCancellationDate(?DateTime $value): void {
        $this->originalCancellationDate = $value;
    }

    /**
     * Sets the reinstatedAt property value. The reinstatedAt property
     * @param DateTime|null $value Value to set for the reinstatedAt property.
    */
    public function setReinstatedAt(?DateTime $value): void {
        $this->reinstatedAt = $value;
    }

    /**
     * Sets the reinstatedBy property value. User id who reinstated
     * @param string|null $value Value to set for the reinstatedBy property.
    */
    public function setReinstatedBy(?string $value): void {
        $this->reinstatedBy = $value;
    }

    /**
     * Sets the source property value. Source: 'admin' | 'carrier_api' | 'system'
     * @param string|null $value Value to set for the source property.
    */
    public function setSource(?string $value): void {
        $this->source = $value;
    }

}
