<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CancelOwnSchedulingBooking implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $keepPayment Keep what the visitor paid. Left out, a cancelled booking is refunded in full.
    */
    private ?bool $keepPayment = null;
    
    /**
     * @var string|null $reason Why the booking is being cancelled. Optional here, but Cal requires a reason, so one naming who cancelled is substituted when this is absent.
    */
    private ?string $reason = null;
    
    /**
     * Instantiates a new CancelOwnSchedulingBooking and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setKeepPayment(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CancelOwnSchedulingBooking
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CancelOwnSchedulingBooking {
        return new CancelOwnSchedulingBooking();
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
            'keepPayment' => fn(ParseNode $n) => $o->setKeepPayment($n->getBooleanValue()),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
        ];
    }

    /**
     * Gets the keepPayment property value. Keep what the visitor paid. Left out, a cancelled booking is refunded in full.
     * @return bool|null
    */
    public function getKeepPayment(): ?bool {
        return $this->keepPayment;
    }

    /**
     * Gets the reason property value. Why the booking is being cancelled. Optional here, but Cal requires a reason, so one naming who cancelled is substituted when this is absent.
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('keepPayment', $this->getKeepPayment());
        $writer->writeStringValue('reason', $this->getReason());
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
     * Sets the keepPayment property value. Keep what the visitor paid. Left out, a cancelled booking is refunded in full.
     * @param bool|null $value Value to set for the keepPayment property.
    */
    public function setKeepPayment(?bool $value): void {
        $this->keepPayment = $value;
    }

    /**
     * Sets the reason property value. Why the booking is being cancelled. Optional here, but Cal requires a reason, so one naming who cancelled is substituted when this is absent.
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

}
