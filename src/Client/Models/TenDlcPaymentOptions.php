<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TenDlcPaymentOptions implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $canAddCard Whether the caller can save a new card for this organization: only for their own active organization
    */
    private ?bool $canAddCard = null;
    
    /**
     * @var float|null $creditBalanceCents Prepaid account credit, in cents
    */
    private ?float $creditBalanceCents = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $organizationId The organization these options are for
    */
    private ?string $organizationId = null;
    
    /**
     * @var array<TenDlcSavedPaymentMethod>|null $paymentMethods The paymentMethods property
    */
    private ?array $paymentMethods = null;
    
    /**
     * @var string|null $sellerOrganizationId The merchant the cards are saved with. Pass it as `sellingOrganizationRef` when adding a card.
    */
    private ?string $sellerOrganizationId = null;
    
    /**
     * Instantiates a new TenDlcPaymentOptions and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TenDlcPaymentOptions
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TenDlcPaymentOptions {
        return new TenDlcPaymentOptions();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the canAddCard property value. Whether the caller can save a new card for this organization: only for their own active organization
     * @return bool|null
    */
    public function getCanAddCard(): ?bool {
        return $this->canAddCard;
    }

    /**
     * Gets the creditBalanceCents property value. Prepaid account credit, in cents
     * @return float|null
    */
    public function getCreditBalanceCents(): ?float {
        return $this->creditBalanceCents;
    }

    /**
     * Gets the currency property value. The currency property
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
            'canAddCard' => fn(ParseNode $n) => $o->setCanAddCard($n->getBooleanValue()),
            'creditBalanceCents' => fn(ParseNode $n) => $o->setCreditBalanceCents($n->getFloatValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'paymentMethods' => fn(ParseNode $n) => $o->setPaymentMethods($n->getCollectionOfObjectValues([TenDlcSavedPaymentMethod::class, 'createFromDiscriminatorValue'])),
            'sellerOrganizationId' => fn(ParseNode $n) => $o->setSellerOrganizationId($n->getStringValue()),
        ];
    }

    /**
     * Gets the organizationId property value. The organization these options are for
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the paymentMethods property value. The paymentMethods property
     * @return array<TenDlcSavedPaymentMethod>|null
    */
    public function getPaymentMethods(): ?array {
        return $this->paymentMethods;
    }

    /**
     * Gets the sellerOrganizationId property value. The merchant the cards are saved with. Pass it as `sellingOrganizationRef` when adding a card.
     * @return string|null
    */
    public function getSellerOrganizationId(): ?string {
        return $this->sellerOrganizationId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('canAddCard', $this->getCanAddCard());
        $writer->writeFloatValue('creditBalanceCents', $this->getCreditBalanceCents());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeCollectionOfObjectValues('paymentMethods', $this->getPaymentMethods());
        $writer->writeStringValue('sellerOrganizationId', $this->getSellerOrganizationId());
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
     * Sets the canAddCard property value. Whether the caller can save a new card for this organization: only for their own active organization
     * @param bool|null $value Value to set for the canAddCard property.
    */
    public function setCanAddCard(?bool $value): void {
        $this->canAddCard = $value;
    }

    /**
     * Sets the creditBalanceCents property value. Prepaid account credit, in cents
     * @param float|null $value Value to set for the creditBalanceCents property.
    */
    public function setCreditBalanceCents(?float $value): void {
        $this->creditBalanceCents = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the organizationId property value. The organization these options are for
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the paymentMethods property value. The paymentMethods property
     * @param array<TenDlcSavedPaymentMethod>|null $value Value to set for the paymentMethods property.
    */
    public function setPaymentMethods(?array $value): void {
        $this->paymentMethods = $value;
    }

    /**
     * Sets the sellerOrganizationId property value. The merchant the cards are saved with. Pass it as `sellingOrganizationRef` when adding a card.
     * @param string|null $value Value to set for the sellerOrganizationId property.
    */
    public function setSellerOrganizationId(?string $value): void {
        $this->sellerOrganizationId = $value;
    }

}
