<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ProductListingSummaryDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<float>|null $bondAmounts Available bond/coverage amounts in dollars
    */
    private ?array $bondAmounts = null;
    
    /**
     * @var string|null $currency Currency code
    */
    private ?string $currency = null;
    
    /**
     * @var bool|null $instantIssue Whether this bond is eligible for instant issue (auto-approved, no manual underwriting)
    */
    private ?bool $instantIssue = null;
    
    /**
     * @var ProductListingSummaryDto_premiumType|null $premiumType How premium is determined for display purposes
    */
    private ?ProductListingSummaryDto_premiumType $premiumType = null;
    
    /**
     * @var float|null $startingPremium Lowest available premium in dollars (present only when premiumType is fixed or formula)
    */
    private ?float $startingPremium = null;
    
    /**
     * @var string|null $termName Term length description for the starting premium (e.g. "4-Year", "Annual")
    */
    private ?string $termName = null;
    
    /**
     * Instantiates a new ProductListingSummaryDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setCurrency('USD');
        $this->setInstantIssue(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ProductListingSummaryDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ProductListingSummaryDto {
        return new ProductListingSummaryDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the bondAmounts property value. Available bond/coverage amounts in dollars
     * @return array<float>|null
    */
    public function getBondAmounts(): ?array {
        return $this->bondAmounts;
    }

    /**
     * Gets the currency property value. Currency code
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'bondAmounts' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setBondAmounts($val);
            },
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'instantIssue' => fn(ParseNode $n) => $o->setInstantIssue($n->getBooleanValue()),
            'premiumType' => fn(ParseNode $n) => $o->setPremiumType($n->getEnumValue(ProductListingSummaryDto_premiumType::class)),
            'startingPremium' => fn(ParseNode $n) => $o->setStartingPremium($n->getFloatValue()),
            'termName' => fn(ParseNode $n) => $o->setTermName($n->getStringValue()),
        ];
    }

    /**
     * Gets the instantIssue property value. Whether this bond is eligible for instant issue (auto-approved, no manual underwriting)
     * @return bool|null
    */
    public function getInstantIssue(): ?bool {
        return $this->instantIssue;
    }

    /**
     * Gets the premiumType property value. How premium is determined for display purposes
     * @return ProductListingSummaryDto_premiumType|null
    */
    public function getPremiumType(): ?ProductListingSummaryDto_premiumType {
        return $this->premiumType;
    }

    /**
     * Gets the startingPremium property value. Lowest available premium in dollars (present only when premiumType is fixed or formula)
     * @return float|null
    */
    public function getStartingPremium(): ?float {
        return $this->startingPremium;
    }

    /**
     * Gets the termName property value. Term length description for the starting premium (e.g. "4-Year", "Annual")
     * @return string|null
    */
    public function getTermName(): ?string {
        return $this->termName;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('bondAmounts', $this->getBondAmounts());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeBooleanValue('instantIssue', $this->getInstantIssue());
        $writer->writeEnumValue('premiumType', $this->getPremiumType());
        $writer->writeFloatValue('startingPremium', $this->getStartingPremium());
        $writer->writeStringValue('termName', $this->getTermName());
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
     * Sets the bondAmounts property value. Available bond/coverage amounts in dollars
     * @param array<float>|null $value Value to set for the bondAmounts property.
    */
    public function setBondAmounts(?array $value): void {
        $this->bondAmounts = $value;
    }

    /**
     * Sets the currency property value. Currency code
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the instantIssue property value. Whether this bond is eligible for instant issue (auto-approved, no manual underwriting)
     * @param bool|null $value Value to set for the instantIssue property.
    */
    public function setInstantIssue(?bool $value): void {
        $this->instantIssue = $value;
    }

    /**
     * Sets the premiumType property value. How premium is determined for display purposes
     * @param ProductListingSummaryDto_premiumType|null $value Value to set for the premiumType property.
    */
    public function setPremiumType(?ProductListingSummaryDto_premiumType $value): void {
        $this->premiumType = $value;
    }

    /**
     * Sets the startingPremium property value. Lowest available premium in dollars (present only when premiumType is fixed or formula)
     * @param float|null $value Value to set for the startingPremium property.
    */
    public function setStartingPremium(?float $value): void {
        $this->startingPremium = $value;
    }

    /**
     * Sets the termName property value. Term length description for the starting premium (e.g. "4-Year", "Annual")
     * @param string|null $value Value to set for the termName property.
    */
    public function setTermName(?string $value): void {
        $this->termName = $value;
    }

}
