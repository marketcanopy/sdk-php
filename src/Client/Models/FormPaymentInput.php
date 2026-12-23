<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class FormPaymentInput implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var FormPaymentInput_capture|null $capture The capture property
    */
    private ?FormPaymentInput_capture $capture = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var bool|null $discountCodes The discountCodes property
    */
    private ?bool $discountCodes = null;
    
    /**
     * @var array<FormPaymentItemInput>|null $items For `price` (one) and `items`
    */
    private ?array $items = null;
    
    /**
     * @var FormPaymentInput_kind|null $kind The kind property
    */
    private ?FormPaymentInput_kind $kind = null;
    
    /**
     * @var string|null $label The label property
    */
    private ?string $label = null;
    
    /**
     * @var float|null $minimumAmount The minimumAmount property
    */
    private ?float $minimumAmount = null;
    
    /**
     * @var array<FormPaymentProductInput>|null $products For `products`
    */
    private ?array $products = null;
    
    /**
     * @var array<float>|null $suggestedAmounts The suggestedAmounts property
    */
    private ?array $suggestedAmounts = null;
    
    /**
     * @var bool|null $tax The tax property
    */
    private ?bool $tax = null;
    
    /**
     * Instantiates a new FormPaymentInput and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setCapture(new FormPaymentInput_capture('now'));
        $this->setCurrency('USD');
        $this->setDiscountCodes(false);
        $this->setTax(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FormPaymentInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FormPaymentInput {
        return new FormPaymentInput();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the capture property value. The capture property
     * @return FormPaymentInput_capture|null
    */
    public function getCapture(): ?FormPaymentInput_capture {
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
     * Gets the discountCodes property value. The discountCodes property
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
            'capture' => fn(ParseNode $n) => $o->setCapture($n->getEnumValue(FormPaymentInput_capture::class)),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'discountCodes' => fn(ParseNode $n) => $o->setDiscountCodes($n->getBooleanValue()),
            'items' => fn(ParseNode $n) => $o->setItems($n->getCollectionOfObjectValues([FormPaymentItemInput::class, 'createFromDiscriminatorValue'])),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(FormPaymentInput_kind::class)),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'minimumAmount' => fn(ParseNode $n) => $o->setMinimumAmount($n->getFloatValue()),
            'products' => fn(ParseNode $n) => $o->setProducts($n->getCollectionOfObjectValues([FormPaymentProductInput::class, 'createFromDiscriminatorValue'])),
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
     * Gets the items property value. For `price` (one) and `items`
     * @return array<FormPaymentItemInput>|null
    */
    public function getItems(): ?array {
        return $this->items;
    }

    /**
     * Gets the kind property value. The kind property
     * @return FormPaymentInput_kind|null
    */
    public function getKind(): ?FormPaymentInput_kind {
        return $this->kind;
    }

    /**
     * Gets the label property value. The label property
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
     * Gets the products property value. For `products`
     * @return array<FormPaymentProductInput>|null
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
     * Gets the tax property value. The tax property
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
     * Sets the capture property value. The capture property
     * @param FormPaymentInput_capture|null $value Value to set for the capture property.
    */
    public function setCapture(?FormPaymentInput_capture $value): void {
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
     * Sets the discountCodes property value. The discountCodes property
     * @param bool|null $value Value to set for the discountCodes property.
    */
    public function setDiscountCodes(?bool $value): void {
        $this->discountCodes = $value;
    }

    /**
     * Sets the items property value. For `price` (one) and `items`
     * @param array<FormPaymentItemInput>|null $value Value to set for the items property.
    */
    public function setItems(?array $value): void {
        $this->items = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param FormPaymentInput_kind|null $value Value to set for the kind property.
    */
    public function setKind(?FormPaymentInput_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the label property value. The label property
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
     * Sets the products property value. For `products`
     * @param array<FormPaymentProductInput>|null $value Value to set for the products property.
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
     * Sets the tax property value. The tax property
     * @param bool|null $value Value to set for the tax property.
    */
    public function setTax(?bool $value): void {
        $this->tax = $value;
    }

}
