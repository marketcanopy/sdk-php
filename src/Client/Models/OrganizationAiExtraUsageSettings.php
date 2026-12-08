<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationAiExtraUsageSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $enabled Whether the wallet pays for members' usage past their seats.
    */
    private ?bool $enabled = null;
    
    /**
     * @var float|null $memberDefaultMonthlyCapMinor What one member's extra usage may cost in a calendar month (UTC), in minor currency units, unless the member has their own limit. Absent means no limit.
    */
    private ?float $memberDefaultMonthlyCapMinor = null;
    
    /**
     * @var array<OrganizationAiExtraUsageMemberOverride>|null $memberOverrides The memberOverrides property
    */
    private ?array $memberOverrides = null;
    
    /**
     * @var float|null $organizationMonthlyCapMinor What all members' extra usage may cost in a calendar month (UTC), in minor currency units. Absent means no limit.
    */
    private ?float $organizationMonthlyCapMinor = null;
    
    /**
     * Instantiates a new OrganizationAiExtraUsageSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationAiExtraUsageSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationAiExtraUsageSettings {
        return new OrganizationAiExtraUsageSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the enabled property value. Whether the wallet pays for members' usage past their seats.
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        return $this->enabled;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'memberDefaultMonthlyCapMinor' => fn(ParseNode $n) => $o->setMemberDefaultMonthlyCapMinor($n->getFloatValue()),
            'memberOverrides' => fn(ParseNode $n) => $o->setMemberOverrides($n->getCollectionOfObjectValues([OrganizationAiExtraUsageMemberOverride::class, 'createFromDiscriminatorValue'])),
            'organizationMonthlyCapMinor' => fn(ParseNode $n) => $o->setOrganizationMonthlyCapMinor($n->getFloatValue()),
        ];
    }

    /**
     * Gets the memberDefaultMonthlyCapMinor property value. What one member's extra usage may cost in a calendar month (UTC), in minor currency units, unless the member has their own limit. Absent means no limit.
     * @return float|null
    */
    public function getMemberDefaultMonthlyCapMinor(): ?float {
        return $this->memberDefaultMonthlyCapMinor;
    }

    /**
     * Gets the memberOverrides property value. The memberOverrides property
     * @return array<OrganizationAiExtraUsageMemberOverride>|null
    */
    public function getMemberOverrides(): ?array {
        return $this->memberOverrides;
    }

    /**
     * Gets the organizationMonthlyCapMinor property value. What all members' extra usage may cost in a calendar month (UTC), in minor currency units. Absent means no limit.
     * @return float|null
    */
    public function getOrganizationMonthlyCapMinor(): ?float {
        return $this->organizationMonthlyCapMinor;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeFloatValue('memberDefaultMonthlyCapMinor', $this->getMemberDefaultMonthlyCapMinor());
        $writer->writeCollectionOfObjectValues('memberOverrides', $this->getMemberOverrides());
        $writer->writeFloatValue('organizationMonthlyCapMinor', $this->getOrganizationMonthlyCapMinor());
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
     * Sets the enabled property value. Whether the wallet pays for members' usage past their seats.
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->enabled = $value;
    }

    /**
     * Sets the memberDefaultMonthlyCapMinor property value. What one member's extra usage may cost in a calendar month (UTC), in minor currency units, unless the member has their own limit. Absent means no limit.
     * @param float|null $value Value to set for the memberDefaultMonthlyCapMinor property.
    */
    public function setMemberDefaultMonthlyCapMinor(?float $value): void {
        $this->memberDefaultMonthlyCapMinor = $value;
    }

    /**
     * Sets the memberOverrides property value. The memberOverrides property
     * @param array<OrganizationAiExtraUsageMemberOverride>|null $value Value to set for the memberOverrides property.
    */
    public function setMemberOverrides(?array $value): void {
        $this->memberOverrides = $value;
    }

    /**
     * Sets the organizationMonthlyCapMinor property value. What all members' extra usage may cost in a calendar month (UTC), in minor currency units. Absent means no limit.
     * @param float|null $value Value to set for the organizationMonthlyCapMinor property.
    */
    public function setOrganizationMonthlyCapMinor(?float $value): void {
        $this->organizationMonthlyCapMinor = $value;
    }

}
