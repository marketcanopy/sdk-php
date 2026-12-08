<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TermFinancing implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $apr Annual percentage rate
    */
    private ?float $apr = null;
    
    /**
     * @var float|null $commissionPercent Producing-agent commission percent that was sent to the finance provider for this quote (resolved from the per-quote override or the carrier appointment default). Persisted so the UI can confirm what was set on the PFA.
    */
    private ?float $commissionPercent = null;
    
    /**
     * @var float|null $downPaymentAmount Down payment amount in monetary units
    */
    private ?float $downPaymentAmount = null;
    
    /**
     * @var TermFinancing_downPaymentCollectedBy|null $downPaymentCollectedBy Who collects the down payment on bind. 'provider' = finance company hosts it; 'us' = platform charges via Stripe and reports back to the provider.
    */
    private ?TermFinancing_downPaymentCollectedBy $downPaymentCollectedBy = null;
    
    /**
     * @var float|null $downPaymentPercentage Down payment percentage entered by admin for audit and parity with provider paperwork
    */
    private ?float $downPaymentPercentage = null;
    
    /**
     * @var TermFinancingEsign|null $esign Provider-agnostic eSign state (URLs, signing order, signed timestamps). Populated when a provider quote is generated and updated as parties sign.
    */
    private ?TermFinancingEsign $esign = null;
    
    /**
     * @var string|null $externalAccountId Finance-company account, loan, or policy reference entered by admin
    */
    private ?string $externalAccountId = null;
    
    /**
     * @var string|null $externalQuoteId Finance-company quote reference for this specific financed term option
    */
    private ?string $externalQuoteId = null;
    
    /**
     * @var string|null $financeCompanyId FinanceCompany providing the financing
    */
    private ?string $financeCompanyId = null;
    
    /**
     * @var float|null $financedAmount Financed principal amount in monetary units
    */
    private ?float $financedAmount = null;
    
    /**
     * @var DateTime|null $firstInstallmentDueAt Date the first installment becomes due
    */
    private ?DateTime $firstInstallmentDueAt = null;
    
    /**
     * @var float|null $installmentAmount Installment amount when installments are equal. Required when `installments[]` is omitted.
    */
    private ?float $installmentAmount = null;
    
    /**
     * @var array<TermFinancingInstallment>|null $installments Optional explicit installment schedule. When present, length must equal `numberOfInstallments`.
    */
    private ?array $installments = null;
    
    /**
     * @var bool|null $isEstimate True when the financing terms are a calculator estimate rather than a confirmed provider quote. Estimated terms cannot be purchased; generating a provider quote clears this flag.
    */
    private ?bool $isEstimate = null;
    
    /**
     * @var float|null $numberOfInstallments Number of installments after the down payment
    */
    private ?float $numberOfInstallments = null;
    
    /**
     * @var float|null $totalFinancedAmount Grand total the customer pays across the down payment and all installments
    */
    private ?float $totalFinancedAmount = null;
    
    /**
     * Instantiates a new TermFinancing and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TermFinancing
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TermFinancing {
        return new TermFinancing();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the apr property value. Annual percentage rate
     * @return float|null
    */
    public function getApr(): ?float {
        return $this->apr;
    }

    /**
     * Gets the commissionPercent property value. Producing-agent commission percent that was sent to the finance provider for this quote (resolved from the per-quote override or the carrier appointment default). Persisted so the UI can confirm what was set on the PFA.
     * @return float|null
    */
    public function getCommissionPercent(): ?float {
        return $this->commissionPercent;
    }

    /**
     * Gets the downPaymentAmount property value. Down payment amount in monetary units
     * @return float|null
    */
    public function getDownPaymentAmount(): ?float {
        return $this->downPaymentAmount;
    }

    /**
     * Gets the downPaymentCollectedBy property value. Who collects the down payment on bind. 'provider' = finance company hosts it; 'us' = platform charges via Stripe and reports back to the provider.
     * @return TermFinancing_downPaymentCollectedBy|null
    */
    public function getDownPaymentCollectedBy(): ?TermFinancing_downPaymentCollectedBy {
        return $this->downPaymentCollectedBy;
    }

    /**
     * Gets the downPaymentPercentage property value. Down payment percentage entered by admin for audit and parity with provider paperwork
     * @return float|null
    */
    public function getDownPaymentPercentage(): ?float {
        return $this->downPaymentPercentage;
    }

    /**
     * Gets the esign property value. Provider-agnostic eSign state (URLs, signing order, signed timestamps). Populated when a provider quote is generated and updated as parties sign.
     * @return TermFinancingEsign|null
    */
    public function getEsign(): ?TermFinancingEsign {
        return $this->esign;
    }

    /**
     * Gets the externalAccountId property value. Finance-company account, loan, or policy reference entered by admin
     * @return string|null
    */
    public function getExternalAccountId(): ?string {
        return $this->externalAccountId;
    }

    /**
     * Gets the externalQuoteId property value. Finance-company quote reference for this specific financed term option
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
            'commissionPercent' => fn(ParseNode $n) => $o->setCommissionPercent($n->getFloatValue()),
            'downPaymentAmount' => fn(ParseNode $n) => $o->setDownPaymentAmount($n->getFloatValue()),
            'downPaymentCollectedBy' => fn(ParseNode $n) => $o->setDownPaymentCollectedBy($n->getEnumValue(TermFinancing_downPaymentCollectedBy::class)),
            'downPaymentPercentage' => fn(ParseNode $n) => $o->setDownPaymentPercentage($n->getFloatValue()),
            'esign' => fn(ParseNode $n) => $o->setEsign($n->getObjectValue([TermFinancingEsign::class, 'createFromDiscriminatorValue'])),
            'externalAccountId' => fn(ParseNode $n) => $o->setExternalAccountId($n->getStringValue()),
            'externalQuoteId' => fn(ParseNode $n) => $o->setExternalQuoteId($n->getStringValue()),
            'financeCompanyId' => fn(ParseNode $n) => $o->setFinanceCompanyId($n->getStringValue()),
            'financedAmount' => fn(ParseNode $n) => $o->setFinancedAmount($n->getFloatValue()),
            'firstInstallmentDueAt' => fn(ParseNode $n) => $o->setFirstInstallmentDueAt($n->getDateTimeValue()),
            'installmentAmount' => fn(ParseNode $n) => $o->setInstallmentAmount($n->getFloatValue()),
            'installments' => fn(ParseNode $n) => $o->setInstallments($n->getCollectionOfObjectValues([TermFinancingInstallment::class, 'createFromDiscriminatorValue'])),
            'isEstimate' => fn(ParseNode $n) => $o->setIsEstimate($n->getBooleanValue()),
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
     * Gets the financedAmount property value. Financed principal amount in monetary units
     * @return float|null
    */
    public function getFinancedAmount(): ?float {
        return $this->financedAmount;
    }

    /**
     * Gets the firstInstallmentDueAt property value. Date the first installment becomes due
     * @return DateTime|null
    */
    public function getFirstInstallmentDueAt(): ?DateTime {
        return $this->firstInstallmentDueAt;
    }

    /**
     * Gets the installmentAmount property value. Installment amount when installments are equal. Required when `installments[]` is omitted.
     * @return float|null
    */
    public function getInstallmentAmount(): ?float {
        return $this->installmentAmount;
    }

    /**
     * Gets the installments property value. Optional explicit installment schedule. When present, length must equal `numberOfInstallments`.
     * @return array<TermFinancingInstallment>|null
    */
    public function getInstallments(): ?array {
        return $this->installments;
    }

    /**
     * Gets the isEstimate property value. True when the financing terms are a calculator estimate rather than a confirmed provider quote. Estimated terms cannot be purchased; generating a provider quote clears this flag.
     * @return bool|null
    */
    public function getIsEstimate(): ?bool {
        return $this->isEstimate;
    }

    /**
     * Gets the numberOfInstallments property value. Number of installments after the down payment
     * @return float|null
    */
    public function getNumberOfInstallments(): ?float {
        return $this->numberOfInstallments;
    }

    /**
     * Gets the totalFinancedAmount property value. Grand total the customer pays across the down payment and all installments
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
        $writer->writeFloatValue('commissionPercent', $this->getCommissionPercent());
        $writer->writeFloatValue('downPaymentAmount', $this->getDownPaymentAmount());
        $writer->writeEnumValue('downPaymentCollectedBy', $this->getDownPaymentCollectedBy());
        $writer->writeFloatValue('downPaymentPercentage', $this->getDownPaymentPercentage());
        $writer->writeObjectValue('esign', $this->getEsign());
        $writer->writeStringValue('externalAccountId', $this->getExternalAccountId());
        $writer->writeStringValue('externalQuoteId', $this->getExternalQuoteId());
        $writer->writeStringValue('financeCompanyId', $this->getFinanceCompanyId());
        $writer->writeFloatValue('financedAmount', $this->getFinancedAmount());
        $writer->writeDateTimeValue('firstInstallmentDueAt', $this->getFirstInstallmentDueAt());
        $writer->writeFloatValue('installmentAmount', $this->getInstallmentAmount());
        $writer->writeCollectionOfObjectValues('installments', $this->getInstallments());
        $writer->writeBooleanValue('isEstimate', $this->getIsEstimate());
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
     * Sets the apr property value. Annual percentage rate
     * @param float|null $value Value to set for the apr property.
    */
    public function setApr(?float $value): void {
        $this->apr = $value;
    }

    /**
     * Sets the commissionPercent property value. Producing-agent commission percent that was sent to the finance provider for this quote (resolved from the per-quote override or the carrier appointment default). Persisted so the UI can confirm what was set on the PFA.
     * @param float|null $value Value to set for the commissionPercent property.
    */
    public function setCommissionPercent(?float $value): void {
        $this->commissionPercent = $value;
    }

    /**
     * Sets the downPaymentAmount property value. Down payment amount in monetary units
     * @param float|null $value Value to set for the downPaymentAmount property.
    */
    public function setDownPaymentAmount(?float $value): void {
        $this->downPaymentAmount = $value;
    }

    /**
     * Sets the downPaymentCollectedBy property value. Who collects the down payment on bind. 'provider' = finance company hosts it; 'us' = platform charges via Stripe and reports back to the provider.
     * @param TermFinancing_downPaymentCollectedBy|null $value Value to set for the downPaymentCollectedBy property.
    */
    public function setDownPaymentCollectedBy(?TermFinancing_downPaymentCollectedBy $value): void {
        $this->downPaymentCollectedBy = $value;
    }

    /**
     * Sets the downPaymentPercentage property value. Down payment percentage entered by admin for audit and parity with provider paperwork
     * @param float|null $value Value to set for the downPaymentPercentage property.
    */
    public function setDownPaymentPercentage(?float $value): void {
        $this->downPaymentPercentage = $value;
    }

    /**
     * Sets the esign property value. Provider-agnostic eSign state (URLs, signing order, signed timestamps). Populated when a provider quote is generated and updated as parties sign.
     * @param TermFinancingEsign|null $value Value to set for the esign property.
    */
    public function setEsign(?TermFinancingEsign $value): void {
        $this->esign = $value;
    }

    /**
     * Sets the externalAccountId property value. Finance-company account, loan, or policy reference entered by admin
     * @param string|null $value Value to set for the externalAccountId property.
    */
    public function setExternalAccountId(?string $value): void {
        $this->externalAccountId = $value;
    }

    /**
     * Sets the externalQuoteId property value. Finance-company quote reference for this specific financed term option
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
     * Sets the financedAmount property value. Financed principal amount in monetary units
     * @param float|null $value Value to set for the financedAmount property.
    */
    public function setFinancedAmount(?float $value): void {
        $this->financedAmount = $value;
    }

    /**
     * Sets the firstInstallmentDueAt property value. Date the first installment becomes due
     * @param DateTime|null $value Value to set for the firstInstallmentDueAt property.
    */
    public function setFirstInstallmentDueAt(?DateTime $value): void {
        $this->firstInstallmentDueAt = $value;
    }

    /**
     * Sets the installmentAmount property value. Installment amount when installments are equal. Required when `installments[]` is omitted.
     * @param float|null $value Value to set for the installmentAmount property.
    */
    public function setInstallmentAmount(?float $value): void {
        $this->installmentAmount = $value;
    }

    /**
     * Sets the installments property value. Optional explicit installment schedule. When present, length must equal `numberOfInstallments`.
     * @param array<TermFinancingInstallment>|null $value Value to set for the installments property.
    */
    public function setInstallments(?array $value): void {
        $this->installments = $value;
    }

    /**
     * Sets the isEstimate property value. True when the financing terms are a calculator estimate rather than a confirmed provider quote. Estimated terms cannot be purchased; generating a provider quote clears this flag.
     * @param bool|null $value Value to set for the isEstimate property.
    */
    public function setIsEstimate(?bool $value): void {
        $this->isEstimate = $value;
    }

    /**
     * Sets the numberOfInstallments property value. Number of installments after the down payment
     * @param float|null $value Value to set for the numberOfInstallments property.
    */
    public function setNumberOfInstallments(?float $value): void {
        $this->numberOfInstallments = $value;
    }

    /**
     * Sets the totalFinancedAmount property value. Grand total the customer pays across the down payment and all installments
     * @param float|null $value Value to set for the totalFinancedAmount property.
    */
    public function setTotalFinancedAmount(?float $value): void {
        $this->totalFinancedAmount = $value;
    }

}
