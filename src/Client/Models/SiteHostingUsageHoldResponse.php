<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteHostingUsageHoldResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var SiteHostingUsageHoldResponse_reason|null $reason The reason property
    */
    private ?SiteHostingUsageHoldResponse_reason $reason = null;
    
    /**
     * @var DateTime|null $until The until property
    */
    private ?DateTime $until = null;
    
    /**
     * Instantiates a new SiteHostingUsageHoldResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteHostingUsageHoldResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteHostingUsageHoldResponse {
        return new SiteHostingUsageHoldResponse();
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
            'reason' => fn(ParseNode $n) => $o->setReason($n->getEnumValue(SiteHostingUsageHoldResponse_reason::class)),
            'until' => fn(ParseNode $n) => $o->setUntil($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the reason property value. The reason property
     * @return SiteHostingUsageHoldResponse_reason|null
    */
    public function getReason(): ?SiteHostingUsageHoldResponse_reason {
        return $this->reason;
    }

    /**
     * Gets the until property value. The until property
     * @return DateTime|null
    */
    public function getUntil(): ?DateTime {
        return $this->until;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('reason', $this->getReason());
        $writer->writeDateTimeValue('until', $this->getUntil());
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
     * Sets the reason property value. The reason property
     * @param SiteHostingUsageHoldResponse_reason|null $value Value to set for the reason property.
    */
    public function setReason(?SiteHostingUsageHoldResponse_reason $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the until property value. The until property
     * @param DateTime|null $value Value to set for the until property.
    */
    public function setUntil(?DateTime $value): void {
        $this->until = $value;
    }

}
