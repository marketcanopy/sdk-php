<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PolicyFinancingSnapshotDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $apr The apr property
    */
    private ?float $apr = null;
    
    /**
     * @var float|null $downPaymentAmount The downPaymentAmount property
    */
    private ?float $downPaymentAmount = null;
    
    /**
     * @var float|null $downPaymentPercentage The downPaymentPercentage property
    */
    private ?float $downPaymentPercentage = null;
    
    /**
     * @var string|null $externalAccountId The externalAccountId property
    */
    private ?string $externalAccountId = null;
    
    /**
     * @var string|null $externalQuoteId The externalQuoteId property
    */
    private ?string $externalQuoteId = null;
    
    /**
     * @var string|null $financeCompanyId FinanceCompany providing the financing
    */
    private ?string $financeCompanyId = null;
    
    /**
     * @var float|null $financedAmount The financedAmount property
    */
    private ?float $financedAmount = null;
    
    /**
     * @var DateTime|null $firstInstallmentDueAt The firstInstallmentDueAt property
    */
    private ?DateTime $firstInstallmentDueAt = null;
    
    /**
     * @var float|null $installmentAmount The installmentAmount property
    */
    private ?float $installmentAmount = null;
    
    /**
     * @var array<TermFinancingInstallment>|null $installments The installments property
    */
    private ?array $installments = null;
    
    /**
     * @var float|null $numberOfInstallments The numberOfInstallments property
    */
    private ?float $numberOfInstallments = null;
    
    /**
     * @var float|null $totalFinancedAmount The totalFinancedAmount property
    */
    private ?float $totalFinancedAmount = null;
    
    /**
     * Instantiates a new PolicyFinancingSnapshotDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PolicyFinancingSnapshotDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PolicyFinancingSnapshotDto {
        return new PolicyFinancingSnapshotDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the apr property value. The apr property
     * @return float|null
    */
    public function getApr(): ?float {
        return $this->apr;
    }

    /**
     * Gets the downPaymentAmount property value. The downPaymentAmount property
     * @return float|null
    */
    public function getDownPaymentAmount(): ?float {
        return $this->downPaymentAmount;
    }

    /**
     * Gets the downPaymentPercentage property value. The downPaymentPercentage property
     * @return float|null
    */
    public function getDownPaymentPercentage(): ?float {
        return $this->downPaymentPercentage;
    }

    /**
     * Gets the externalAccountId property value. The externalAccountId property
     * @return string|null
    */
    public function getExternalAccountId(): ?string {
        return $this->externalAccountId;
    }

    /**
     * Gets the externalQuoteId property value. The externalQuoteId property
     * @return string|null
    */
    public function getExternalQuoteId(): ?string {
        return $this->externalQuoteId;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'apr' => fn(ParseNode $n) => $o->setApr($n->getFloatValue()),
            'downPaymentAmount' => fn(ParseNode $n) => $o->setDownPaymentAmount($n->getFloatValue()),
            'downPaymentPercentage' => fn(ParseNode $n) => $o->setDownPaymentPercentage($n->getFloatValue()),
            'externalAccountId' => fn(ParseNode $n) => $o->setExternalAccountId($n->getStringValue()),
            'externalQuoteId' => fn(ParseNode $n) => $o->setExternalQuoteId($n->getStringValue()),
            'financeCompanyId' => fn(ParseNode $n) => $o->setFinanceCompanyId($n->getStringValue()),
            'financedAmount' => fn(ParseNode $n) => $o->setFinancedAmount($n->getFloatValue()),
            'firstInstallmentDueAt' => fn(ParseNode $n) => $o->setFirstInstallmentDueAt($n->getDateTimeValue()),
            'installmentAmount' => fn(ParseNode $n) => $o->setInstallmentAmount($n->getFloatValue()),
            'installments' => fn(ParseNode $n) => $o->setInstallments($n->getCollectionOfObjectValues([TermFinancingInstallment::class, 'createFromDiscriminatorValue'])),
            'numberOfInstallments' => fn(ParseNode $n) => $o->setNumberOfInstallments($n->getFloatValue()),
            'totalFinancedAmount' => fn(ParseNode $n) => $o->setTotalFinancedAmount($n->getFloatValue()),
        ];
    }

    /**
     * Gets the financeCompanyId property value. FinanceCompany providing the financing
     * @return string|null
    */
    public function getFinanceCompanyId(): ?string {
        return $this->financeCompanyId;
    }

    /**
     * Gets the financedAmount property value. The financedAmount property
     * @return float|null
    */
    public function getFinancedAmount(): ?float {
        return $this->financedAmount;
    }

    /**
     * Gets the firstInstallmentDueAt property value. The firstInstallmentDueAt property
     * @return DateTime|null
    */
    public function getFirstInstallmentDueAt(): ?DateTime {
        return $this->firstInstallmentDueAt;
    }

    /**
     * Gets the installmentAmount property value. The installmentAmount property
     * @return float|null
    */
    public function getInstallmentAmount(): ?float {
        return $this->installmentAmount;
    }

    /**
     * Gets the installments property value. The installments property
     * @return array<TermFinancingInstallment>|null
    */
    public function getInstallments(): ?array {
        return $this->installments;
    }

    /**
     * Gets the numberOfInstallments property value. The numberOfInstallments property
     * @return float|null
    */
    public function getNumberOfInstallments(): ?float {
        return $this->numberOfInstallments;
    }

    /**
     * Gets the totalFinancedAmount property value. The totalFinancedAmount property
     * @return float|null
    */
    public function getTotalFinancedAmount(): ?float {
        return $this->totalFinancedAmount;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('apr', $this->getApr());
        $writer->writeFloatValue('downPaymentAmount', $this->getDownPaymentAmount());
        $writer->writeFloatValue('downPaymentPercentage', $this->getDownPaymentPercentage());
        $writer->writeStringValue('externalAccountId', $this->getExternalAccountId());
        $writer->writeStringValue('externalQuoteId', $this->getExternalQuoteId());
        $writer->writeStringValue('financeCompanyId', $this->getFinanceCompanyId());
        $writer->writeFloatValue('financedAmount', $this->getFinancedAmount());
        $writer->writeDateTimeValue('firstInstallmentDueAt', $this->getFirstInstallmentDueAt());
        $writer->writeFloatValue('installmentAmount', $this->getInstallmentAmount());
        $writer->writeCollectionOfObjectValues('installments', $this->getInstallments());
        $writer->writeFloatValue('numberOfInstallments', $this->getNumberOfInstallments());
        $writer->writeFloatValue('totalFinancedAmount', $this->getTotalFinancedAmount());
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
     * Sets the apr property value. The apr property
     * @param float|null $value Value to set for the apr property.
    */
    public function setApr(?float $value): void {
        $this->apr = $value;
    }

    /**
     * Sets the downPaymentAmount property value. The downPaymentAmount property
     * @param float|null $value Value to set for the downPaymentAmount property.
    */
    public function setDownPaymentAmount(?float $value): void {
        $this->downPaymentAmount = $value;
    }

    /**
     * Sets the downPaymentPercentage property value. The downPaymentPercentage property
     * @param float|null $value Value to set for the downPaymentPercentage property.
    */
    public function setDownPaymentPercentage(?float $value): void {
        $this->downPaymentPercentage = $value;
    }

    /**
     * Sets the externalAccountId property value. The externalAccountId property
     * @param string|null $value Value to set for the externalAccountId property.
    */
    public function setExternalAccountId(?string $value): void {
        $this->externalAccountId = $value;
    }

    /**
     * Sets the externalQuoteId property value. The externalQuoteId property
     * @param string|null $value Value to set for the externalQuoteId property.
    */
    public function setExternalQuoteId(?string $value): void {
        $this->externalQuoteId = $value;
    }

    /**
     * Sets the financeCompanyId property value. FinanceCompany providing the financing
     * @param string|null $value Value to set for the financeCompanyId property.
    */
    public function setFinanceCompanyId(?string $value): void {
        $this->financeCompanyId = $value;
    }

    /**
     * Sets the financedAmount property value. The financedAmount property
     * @param float|null $value Value to set for the financedAmount property.
    */
    public function setFinancedAmount(?float $value): void {
        $this->financedAmount = $value;
    }

    /**
     * Sets the firstInstallmentDueAt property value. The firstInstallmentDueAt property
     * @param DateTime|null $value Value to set for the firstInstallmentDueAt property.
    */
    public function setFirstInstallmentDueAt(?DateTime $value): void {
        $this->firstInstallmentDueAt = $value;
    }

    /**
     * Sets the installmentAmount property value. The installmentAmount property
     * @param float|null $value Value to set for the installmentAmount property.
    */
    public function setInstallmentAmount(?float $value): void {
        $this->installmentAmount = $value;
    }

    /**
     * Sets the installments property value. The installments property
     * @param array<TermFinancingInstallment>|null $value Value to set for the installments property.
    */
    public function setInstallments(?array $value): void {
        $this->installments = $value;
    }

    /**
     * Sets the numberOfInstallments property value. The numberOfInstallments property
     * @param float|null $value Value to set for the numberOfInstallments property.
    */
    public function setNumberOfInstallments(?float $value): void {
        $this->numberOfInstallments = $value;
    }

    /**
     * Sets the totalFinancedAmount property value. The totalFinancedAmount property
     * @param float|null $value Value to set for the totalFinancedAmount property.
    */
    public function setTotalFinancedAmount(?float $value): void {
        $this->totalFinancedAmount = $value;
    }

}
