<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TenDlcCarrierReview implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var TenDlcCarrierReview_carrier|null $carrier The carrier property
    */
    private ?TenDlcCarrierReview_carrier $carrier = null;
    
    /**
     * @var TenDlcCarrierReview_decision|null $decision The decision property
    */
    private ?TenDlcCarrierReview_decision $decision = null;
    
    /**
     * @var string|null $updatedAt The updatedAt property
    */
    private ?string $updatedAt = null;
    
    /**
     * Instantiates a new TenDlcCarrierReview and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TenDlcCarrierReview
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TenDlcCarrierReview {
        return new TenDlcCarrierReview();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the carrier property value. The carrier property
     * @return TenDlcCarrierReview_carrier|null
    */
    public function getCarrier(): ?TenDlcCarrierReview_carrier {
        return $this->carrier;
    }

    /**
     * Gets the decision property value. The decision property
     * @return TenDlcCarrierReview_decision|null
    */
    public function getDecision(): ?TenDlcCarrierReview_decision {
        return $this->decision;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'carrier' => fn(ParseNode $n) => $o->setCarrier($n->getEnumValue(TenDlcCarrierReview_carrier::class)),
            'decision' => fn(ParseNode $n) => $o->setDecision($n->getEnumValue(TenDlcCarrierReview_decision::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getStringValue()),
        ];
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return string|null
    */
    public function getUpdatedAt(): ?string {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('carrier', $this->getCarrier());
        $writer->writeEnumValue('decision', $this->getDecision());
        $writer->writeStringValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the carrier property value. The carrier property
     * @param TenDlcCarrierReview_carrier|null $value Value to set for the carrier property.
    */
    public function setCarrier(?TenDlcCarrierReview_carrier $value): void {
        $this->carrier = $value;
    }

    /**
     * Sets the decision property value. The decision property
     * @param TenDlcCarrierReview_decision|null $value Value to set for the decision property.
    */
    public function setDecision(?TenDlcCarrierReview_decision $value): void {
        $this->decision = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param string|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?string $value): void {
        $this->updatedAt = $value;
    }

}
