<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class QuoteDisplaySettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var QuoteDisplaySettings_carrierDisclosurePoint|null $carrierDisclosurePoint When to disclose the carrier name to the customer
    */
    private ?QuoteDisplaySettings_carrierDisclosurePoint $carrierDisclosurePoint = null;
    
    /**
     * @var string|null $defaultTerm Default term to pre-select (matches term name, e.g., "Annual"). Trimmed before persistence.
    */
    private ?string $defaultTerm = null;
    
    /**
     * @var QuoteDisplaySettings_displayMode|null $displayMode single_best shows only the best price option, carrier_list shows all carriers
    */
    private ?QuoteDisplaySettings_displayMode $displayMode = null;
    
    /**
     * @var bool|null $highlightBestValue Whether to highlight the best value option with a badge
    */
    private ?bool $highlightBestValue = null;
    
    /**
     * @var bool|null $showCarrierLogo Whether to show the carrier logo on quote cards
    */
    private ?bool $showCarrierLogo = null;
    
    /**
     * @var bool|null $showCarrierName Whether to show the carrier name on quote cards
    */
    private ?bool $showCarrierName = null;
    
    /**
     * @var bool|null $showCompare Whether to show the compare view for quote results
    */
    private ?bool $showCompare = null;
    
    /**
     * @var bool|null $showPriceBreakdown Whether to show premium and fees separately vs just total
    */
    private ?bool $showPriceBreakdown = null;
    
    /**
     * @var QuoteDisplaySettings_sortBy|null $sortBy How to sort quote results
    */
    private ?QuoteDisplaySettings_sortBy $sortBy = null;
    
    /**
     * @var QuoteDisplaySettings_termDisplayMode|null $termDisplayMode How to display term/payment options
    */
    private ?QuoteDisplaySettings_termDisplayMode $termDisplayMode = null;
    
    /**
     * Instantiates a new QuoteDisplaySettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setCarrierDisclosurePoint(new QuoteDisplaySettings_carrierDisclosurePoint('quote'));
        $this->setDisplayMode(new QuoteDisplaySettings_displayMode('carrier_list'));
        $this->setHighlightBestValue(true);
        $this->setShowCarrierLogo(false);
        $this->setShowCarrierName(true);
        $this->setShowCompare(false);
        $this->setShowPriceBreakdown(false);
        $this->setSortBy(new QuoteDisplaySettings_sortBy('price_low'));
        $this->setTermDisplayMode(new QuoteDisplaySettings_termDisplayMode('toggle_buttons'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return QuoteDisplaySettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): QuoteDisplaySettings {
        return new QuoteDisplaySettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the carrierDisclosurePoint property value. When to disclose the carrier name to the customer
     * @return QuoteDisplaySettings_carrierDisclosurePoint|null
    */
    public function getCarrierDisclosurePoint(): ?QuoteDisplaySettings_carrierDisclosurePoint {
        return $this->carrierDisclosurePoint;
    }

    /**
     * Gets the defaultTerm property value. Default term to pre-select (matches term name, e.g., "Annual"). Trimmed before persistence.
     * @return string|null
    */
    public function getDefaultTerm(): ?string {
        return $this->defaultTerm;
    }

    /**
     * Gets the displayMode property value. single_best shows only the best price option, carrier_list shows all carriers
     * @return QuoteDisplaySettings_displayMode|null
    */
    public function getDisplayMode(): ?QuoteDisplaySettings_displayMode {
        return $this->displayMode;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'carrierDisclosurePoint' => fn(ParseNode $n) => $o->setCarrierDisclosurePoint($n->getEnumValue(QuoteDisplaySettings_carrierDisclosurePoint::class)),
            'defaultTerm' => fn(ParseNode $n) => $o->setDefaultTerm($n->getStringValue()),
            'displayMode' => fn(ParseNode $n) => $o->setDisplayMode($n->getEnumValue(QuoteDisplaySettings_displayMode::class)),
            'highlightBestValue' => fn(ParseNode $n) => $o->setHighlightBestValue($n->getBooleanValue()),
            'showCarrierLogo' => fn(ParseNode $n) => $o->setShowCarrierLogo($n->getBooleanValue()),
            'showCarrierName' => fn(ParseNode $n) => $o->setShowCarrierName($n->getBooleanValue()),
            'showCompare' => fn(ParseNode $n) => $o->setShowCompare($n->getBooleanValue()),
            'showPriceBreakdown' => fn(ParseNode $n) => $o->setShowPriceBreakdown($n->getBooleanValue()),
            'sortBy' => fn(ParseNode $n) => $o->setSortBy($n->getEnumValue(QuoteDisplaySettings_sortBy::class)),
            'termDisplayMode' => fn(ParseNode $n) => $o->setTermDisplayMode($n->getEnumValue(QuoteDisplaySettings_termDisplayMode::class)),
        ];
    }

    /**
     * Gets the highlightBestValue property value. Whether to highlight the best value option with a badge
     * @return bool|null
    */
    public function getHighlightBestValue(): ?bool {
        return $this->highlightBestValue;
    }

    /**
     * Gets the showCarrierLogo property value. Whether to show the carrier logo on quote cards
     * @return bool|null
    */
    public function getShowCarrierLogo(): ?bool {
        return $this->showCarrierLogo;
    }

    /**
     * Gets the showCarrierName property value. Whether to show the carrier name on quote cards
     * @return bool|null
    */
    public function getShowCarrierName(): ?bool {
        return $this->showCarrierName;
    }

    /**
     * Gets the showCompare property value. Whether to show the compare view for quote results
     * @return bool|null
    */
    public function getShowCompare(): ?bool {
        return $this->showCompare;
    }

    /**
     * Gets the showPriceBreakdown property value. Whether to show premium and fees separately vs just total
     * @return bool|null
    */
    public function getShowPriceBreakdown(): ?bool {
        return $this->showPriceBreakdown;
    }

    /**
     * Gets the sortBy property value. How to sort quote results
     * @return QuoteDisplaySettings_sortBy|null
    */
    public function getSortBy(): ?QuoteDisplaySettings_sortBy {
        return $this->sortBy;
    }

    /**
     * Gets the termDisplayMode property value. How to display term/payment options
     * @return QuoteDisplaySettings_termDisplayMode|null
    */
    public function getTermDisplayMode(): ?QuoteDisplaySettings_termDisplayMode {
        return $this->termDisplayMode;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('carrierDisclosurePoint', $this->getCarrierDisclosurePoint());
        $writer->writeStringValue('defaultTerm', $this->getDefaultTerm());
        $writer->writeEnumValue('displayMode', $this->getDisplayMode());
        $writer->writeBooleanValue('highlightBestValue', $this->getHighlightBestValue());
        $writer->writeBooleanValue('showCarrierLogo', $this->getShowCarrierLogo());
        $writer->writeBooleanValue('showCarrierName', $this->getShowCarrierName());
        $writer->writeBooleanValue('showCompare', $this->getShowCompare());
        $writer->writeBooleanValue('showPriceBreakdown', $this->getShowPriceBreakdown());
        $writer->writeEnumValue('sortBy', $this->getSortBy());
        $writer->writeEnumValue('termDisplayMode', $this->getTermDisplayMode());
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
     * Sets the carrierDisclosurePoint property value. When to disclose the carrier name to the customer
     * @param QuoteDisplaySettings_carrierDisclosurePoint|null $value Value to set for the carrierDisclosurePoint property.
    */
    public function setCarrierDisclosurePoint(?QuoteDisplaySettings_carrierDisclosurePoint $value): void {
        $this->carrierDisclosurePoint = $value;
    }

    /**
     * Sets the defaultTerm property value. Default term to pre-select (matches term name, e.g., "Annual"). Trimmed before persistence.
     * @param string|null $value Value to set for the defaultTerm property.
    */
    public function setDefaultTerm(?string $value): void {
        $this->defaultTerm = $value;
    }

    /**
     * Sets the displayMode property value. single_best shows only the best price option, carrier_list shows all carriers
     * @param QuoteDisplaySettings_displayMode|null $value Value to set for the displayMode property.
    */
    public function setDisplayMode(?QuoteDisplaySettings_displayMode $value): void {
        $this->displayMode = $value;
    }

    /**
     * Sets the highlightBestValue property value. Whether to highlight the best value option with a badge
     * @param bool|null $value Value to set for the highlightBestValue property.
    */
    public function setHighlightBestValue(?bool $value): void {
        $this->highlightBestValue = $value;
    }

    /**
     * Sets the showCarrierLogo property value. Whether to show the carrier logo on quote cards
     * @param bool|null $value Value to set for the showCarrierLogo property.
    */
    public function setShowCarrierLogo(?bool $value): void {
        $this->showCarrierLogo = $value;
    }

    /**
     * Sets the showCarrierName property value. Whether to show the carrier name on quote cards
     * @param bool|null $value Value to set for the showCarrierName property.
    */
    public function setShowCarrierName(?bool $value): void {
        $this->showCarrierName = $value;
    }

    /**
     * Sets the showCompare property value. Whether to show the compare view for quote results
     * @param bool|null $value Value to set for the showCompare property.
    */
    public function setShowCompare(?bool $value): void {
        $this->showCompare = $value;
    }

    /**
     * Sets the showPriceBreakdown property value. Whether to show premium and fees separately vs just total
     * @param bool|null $value Value to set for the showPriceBreakdown property.
    */
    public function setShowPriceBreakdown(?bool $value): void {
        $this->showPriceBreakdown = $value;
    }

    /**
     * Sets the sortBy property value. How to sort quote results
     * @param QuoteDisplaySettings_sortBy|null $value Value to set for the sortBy property.
    */
    public function setSortBy(?QuoteDisplaySettings_sortBy $value): void {
        $this->sortBy = $value;
    }

    /**
     * Sets the termDisplayMode property value. How to display term/payment options
     * @param QuoteDisplaySettings_termDisplayMode|null $value Value to set for the termDisplayMode property.
    */
    public function setTermDisplayMode(?QuoteDisplaySettings_termDisplayMode $value): void {
        $this->termDisplayMode = $value;
    }

}
