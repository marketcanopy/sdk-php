<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PolicyRenewalEligibility implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $isEligible The isEligible property
    */
    private ?bool $isEligible = null;
    
    /**
     * @var DateTime|null $overriddenAt The overriddenAt property
    */
    private ?DateTime $overriddenAt = null;
    
    /**
     * @var ObjectId|null $overriddenBy The overriddenBy property
    */
    private ?ObjectId $overriddenBy = null;
    
    /**
     * @var string|null $overrideReason The overrideReason property
    */
    private ?string $overrideReason = null;
    
    /**
     * @var bool|null $productAutoRenew The productAutoRenew property
    */
    private ?bool $productAutoRenew = null;
    
    /**
     * @var bool|null $quoteAutoRenewOptIn The quoteAutoRenewOptIn property
    */
    private ?bool $quoteAutoRenewOptIn = null;
    
    /**
     * @var PolicyRenewalEligibility_source|null $source The source property
    */
    private ?PolicyRenewalEligibility_source $source = null;
    
    /**
     * Instantiates a new PolicyRenewalEligibility and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PolicyRenewalEligibility
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PolicyRenewalEligibility {
        return new PolicyRenewalEligibility();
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
            'isEligible' => fn(ParseNode $n) => $o->setIsEligible($n->getBooleanValue()),
            'overriddenAt' => fn(ParseNode $n) => $o->setOverriddenAt($n->getDateTimeValue()),
            'overriddenBy' => fn(ParseNode $n) => $o->setOverriddenBy($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'overrideReason' => fn(ParseNode $n) => $o->setOverrideReason($n->getStringValue()),
            'productAutoRenew' => fn(ParseNode $n) => $o->setProductAutoRenew($n->getBooleanValue()),
            'quoteAutoRenewOptIn' => fn(ParseNode $n) => $o->setQuoteAutoRenewOptIn($n->getBooleanValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(PolicyRenewalEligibility_source::class)),
        ];
    }

    /**
     * Gets the isEligible property value. The isEligible property
     * @return bool|null
    */
    public function getIsEligible(): ?bool {
        return $this->isEligible;
    }

    /**
     * Gets the overriddenAt property value. The overriddenAt property
     * @return DateTime|null
    */
    public function getOverriddenAt(): ?DateTime {
        return $this->overriddenAt;
    }

    /**
     * Gets the overriddenBy property value. The overriddenBy property
     * @return ObjectId|null
    */
    public function getOverriddenBy(): ?ObjectId {
        return $this->overriddenBy;
    }

    /**
     * Gets the overrideReason property value. The overrideReason property
     * @return string|null
    */
    public function getOverrideReason(): ?string {
        return $this->overrideReason;
    }

    /**
     * Gets the productAutoRenew property value. The productAutoRenew property
     * @return bool|null
    */
    public function getProductAutoRenew(): ?bool {
        return $this->productAutoRenew;
    }

    /**
     * Gets the quoteAutoRenewOptIn property value. The quoteAutoRenewOptIn property
     * @return bool|null
    */
    public function getQuoteAutoRenewOptIn(): ?bool {
        return $this->quoteAutoRenewOptIn;
    }

    /**
     * Gets the source property value. The source property
     * @return PolicyRenewalEligibility_source|null
    */
    public function getSource(): ?PolicyRenewalEligibility_source {
        return $this->source;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('isEligible', $this->getIsEligible());
        $writer->writeDateTimeValue('overriddenAt', $this->getOverriddenAt());
        $writer->writeObjectValue('overriddenBy', $this->getOverriddenBy());
        $writer->writeStringValue('overrideReason', $this->getOverrideReason());
        $writer->writeBooleanValue('productAutoRenew', $this->getProductAutoRenew());
        $writer->writeBooleanValue('quoteAutoRenewOptIn', $this->getQuoteAutoRenewOptIn());
        $writer->writeEnumValue('source', $this->getSource());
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
     * Sets the isEligible property value. The isEligible property
     * @param bool|null $value Value to set for the isEligible property.
    */
    public function setIsEligible(?bool $value): void {
        $this->isEligible = $value;
    }

    /**
     * Sets the overriddenAt property value. The overriddenAt property
     * @param DateTime|null $value Value to set for the overriddenAt property.
    */
    public function setOverriddenAt(?DateTime $value): void {
        $this->overriddenAt = $value;
    }

    /**
     * Sets the overriddenBy property value. The overriddenBy property
     * @param ObjectId|null $value Value to set for the overriddenBy property.
    */
    public function setOverriddenBy(?ObjectId $value): void {
        $this->overriddenBy = $value;
    }

    /**
     * Sets the overrideReason property value. The overrideReason property
     * @param string|null $value Value to set for the overrideReason property.
    */
    public function setOverrideReason(?string $value): void {
        $this->overrideReason = $value;
    }

    /**
     * Sets the productAutoRenew property value. The productAutoRenew property
     * @param bool|null $value Value to set for the productAutoRenew property.
    */
    public function setProductAutoRenew(?bool $value): void {
        $this->productAutoRenew = $value;
    }

    /**
     * Sets the quoteAutoRenewOptIn property value. The quoteAutoRenewOptIn property
     * @param bool|null $value Value to set for the quoteAutoRenewOptIn property.
    */
    public function setQuoteAutoRenewOptIn(?bool $value): void {
        $this->quoteAutoRenewOptIn = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param PolicyRenewalEligibility_source|null $value Value to set for the source property.
    */
    public function setSource(?PolicyRenewalEligibility_source $value): void {
        $this->source = $value;
    }

}
