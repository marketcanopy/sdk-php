<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationAiExtraUsageMemberOverride implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $monthlyCapMinor What the member's extra usage may cost in a calendar month (UTC), in minor currency units.
    */
    private ?float $monthlyCapMinor = null;
    
    /**
     * @var string|null $userId The member the limit is for
    */
    private ?string $userId = null;
    
    /**
     * Instantiates a new OrganizationAiExtraUsageMemberOverride and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationAiExtraUsageMemberOverride
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationAiExtraUsageMemberOverride {
        return new OrganizationAiExtraUsageMemberOverride();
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
            'monthlyCapMinor' => fn(ParseNode $n) => $o->setMonthlyCapMinor($n->getFloatValue()),
            'userId' => fn(ParseNode $n) => $o->setUserId($n->getStringValue()),
        ];
    }

    /**
     * Gets the monthlyCapMinor property value. What the member's extra usage may cost in a calendar month (UTC), in minor currency units.
     * @return float|null
    */
    public function getMonthlyCapMinor(): ?float {
        return $this->monthlyCapMinor;
    }

    /**
     * Gets the userId property value. The member the limit is for
     * @return string|null
    */
    public function getUserId(): ?string {
        return $this->userId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('monthlyCapMinor', $this->getMonthlyCapMinor());
        $writer->writeStringValue('userId', $this->getUserId());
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
     * Sets the monthlyCapMinor property value. What the member's extra usage may cost in a calendar month (UTC), in minor currency units.
     * @param float|null $value Value to set for the monthlyCapMinor property.
    */
    public function setMonthlyCapMinor(?float $value): void {
        $this->monthlyCapMinor = $value;
    }

    /**
     * Sets the userId property value. The member the limit is for
     * @param string|null $value Value to set for the userId property.
    */
    public function setUserId(?string $value): void {
        $this->userId = $value;
    }

}
