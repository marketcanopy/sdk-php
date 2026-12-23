<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class FormPayment implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var FormPayment_capture|null $capture `on_accept` holds the money until someone accepts it
    */
    private ?FormPayment_capture $capture = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var bool|null $discountCodes Accept the store's codes
    */
    private ?bool $discountCodes = null;
    
    /**
     * @var array<FormPaymentItem>|null $items For `price`, the one thing everyone pays for
    */
    private ?array $items = null;
    
    /**
     * @var FormPayment_kind|null $kind The kind property
    */
    private ?FormPayment_kind $kind = null;
    
    /**
     * @var string|null $label For `amount`: what the visitor pays for
    */
    private ?string $label = null;
    
    /**
     * @var float|null $minimumAmount The minimumAmount property
    */
    private ?float $minimumAmount = null;
    
    /**
     * @var array<FormPaymentProduct>|null $products The products property
    */
    private ?array $products = null;
    
    /**
     * @var array<float>|null $suggestedAmounts The suggestedAmounts property
    */
    private ?array $suggestedAmounts = null;
    
    /**
     * @var bool|null $tax Add sales tax at the store's rate
    */
    private ?bool $tax = null;
    
    /**
     * Instantiates a new FormPayment and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FormPayment
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FormPayment {
        return new FormPayment();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the capture property value. `on_accept` holds the money until someone accepts it
     * @return FormPayment_capture|null
    */
    public function getCapture(): ?FormPayment_capture {
        return $this->capture;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the discountCodes property value. Accept the store's codes
     * @return bool|null
    */
    public function getDiscountCodes(): ?bool {
        return $this->discountCodes;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'capture' => fn(ParseNode $n) => $o->setCapture($n->getEnumValue(FormPayment_capture::class)),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'discountCodes' => fn(ParseNode $n) => $o->setDiscountCodes($n->getBooleanValue()),
            'items' => fn(ParseNode $n) => $o->setItems($n->getCollectionOfObjectValues([FormPaymentItem::class, 'createFromDiscriminatorValue'])),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(FormPayment_kind::class)),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'minimumAmount' => fn(ParseNode $n) => $o->setMinimumAmount($n->getFloatValue()),
            'products' => fn(ParseNode $n) => $o->setProducts($n->getCollectionOfObjectValues([FormPaymentProduct::class, 'createFromDiscriminatorValue'])),
            'suggestedAmounts' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'float');
                }
                /** @var array<float>|null $val */
                $this->setSuggestedAmounts($val);
            },
            'tax' => fn(ParseNode $n) => $o->setTax($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the items property value. For `price`, the one thing everyone pays for
     * @return array<FormPaymentItem>|null
    */
    public function getItems(): ?array {
        return $this->items;
    }

    /**
     * Gets the kind property value. The kind property
     * @return FormPayment_kind|null
    */
    public function getKind(): ?FormPayment_kind {
        return $this->kind;
    }

    /**
     * Gets the label property value. For `amount`: what the visitor pays for
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the minimumAmount property value. The minimumAmount property
     * @return float|null
    */
    public function getMinimumAmount(): ?float {
        return $this->minimumAmount;
    }

    /**
     * Gets the products property value. The products property
     * @return array<FormPaymentProduct>|null
    */
    public function getProducts(): ?array {
        return $this->products;
    }

    /**
     * Gets the suggestedAmounts property value. The suggestedAmounts property
     * @return array<float>|null
    */
    public function getSuggestedAmounts(): ?array {
        return $this->suggestedAmounts;
    }

    /**
     * Gets the tax property value. Add sales tax at the store's rate
     * @return bool|null
    */
    public function getTax(): ?bool {
        return $this->tax;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('capture', $this->getCapture());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeBooleanValue('discountCodes', $this->getDiscountCodes());
        $writer->writeCollectionOfObjectValues('items', $this->getItems());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeFloatValue('minimumAmount', $this->getMinimumAmount());
        $writer->writeCollectionOfObjectValues('products', $this->getProducts());
        $writer->writeCollectionOfPrimitiveValues('suggestedAmounts', $this->getSuggestedAmounts());
        $writer->writeBooleanValue('tax', $this->getTax());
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
     * Sets the capture property value. `on_accept` holds the money until someone accepts it
     * @param FormPayment_capture|null $value Value to set for the capture property.
    */
    public function setCapture(?FormPayment_capture $value): void {
        $this->capture = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the discountCodes property value. Accept the store's codes
     * @param bool|null $value Value to set for the discountCodes property.
    */
    public function setDiscountCodes(?bool $value): void {
        $this->discountCodes = $value;
    }

    /**
     * Sets the items property value. For `price`, the one thing everyone pays for
     * @param array<FormPaymentItem>|null $value Value to set for the items property.
    */
    public function setItems(?array $value): void {
        $this->items = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param FormPayment_kind|null $value Value to set for the kind property.
    */
    public function setKind(?FormPayment_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the label property value. For `amount`: what the visitor pays for
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the minimumAmount property value. The minimumAmount property
     * @param float|null $value Value to set for the minimumAmount property.
    */
    public function setMinimumAmount(?float $value): void {
        $this->minimumAmount = $value;
    }

    /**
     * Sets the products property value. The products property
     * @param array<FormPaymentProduct>|null $value Value to set for the products property.
    */
    public function setProducts(?array $value): void {
        $this->products = $value;
    }

    /**
     * Sets the suggestedAmounts property value. The suggestedAmounts property
     * @param array<float>|null $value Value to set for the suggestedAmounts property.
    */
    public function setSuggestedAmounts(?array $value): void {
        $this->suggestedAmounts = $value;
    }

    /**
     * Sets the tax property value. Add sales tax at the store's rate
     * @param bool|null $value Value to set for the tax property.
    */
    public function setTax(?bool $value): void {
        $this->tax = $value;
    }

}
