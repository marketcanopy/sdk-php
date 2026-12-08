<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AutomationTrigger implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var AutomationTrigger_audience|null $audience The audience property
    */
    private ?AutomationTrigger_audience $audience = null;
    
    /**
     * @var bool|null $businessHoursOnly The businessHoursOnly property
    */
    private ?bool $businessHoursOnly = null;
    
    /**
     * @var float|null $minPagesViewed The minPagesViewed property
    */
    private ?float $minPagesViewed = null;
    
    /**
     * @var float|null $minTimeOnPageMs The minTimeOnPageMs property
    */
    private ?float $minTimeOnPageMs = null;
    
    /**
     * @var AutomationPageMatch|null $pageMatch The pageMatch property
    */
    private ?AutomationPageMatch $pageMatch = null;
    
    /**
     * @var AutomationUtmMatch|null $utm The utm property
    */
    private ?AutomationUtmMatch $utm = null;
    
    /**
     * Instantiates a new AutomationTrigger and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationTrigger
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationTrigger {
        return new AutomationTrigger();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the audience property value. The audience property
     * @return AutomationTrigger_audience|null
    */
    public function getAudience(): ?AutomationTrigger_audience {
        return $this->audience;
    }

    /**
     * Gets the businessHoursOnly property value. The businessHoursOnly property
     * @return bool|null
    */
    public function getBusinessHoursOnly(): ?bool {
        return $this->businessHoursOnly;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'audience' => fn(ParseNode $n) => $o->setAudience($n->getEnumValue(AutomationTrigger_audience::class)),
            'businessHoursOnly' => fn(ParseNode $n) => $o->setBusinessHoursOnly($n->getBooleanValue()),
            'minPagesViewed' => fn(ParseNode $n) => $o->setMinPagesViewed($n->getFloatValue()),
            'minTimeOnPageMs' => fn(ParseNode $n) => $o->setMinTimeOnPageMs($n->getFloatValue()),
            'pageMatch' => fn(ParseNode $n) => $o->setPageMatch($n->getObjectValue([AutomationPageMatch::class, 'createFromDiscriminatorValue'])),
            'utm' => fn(ParseNode $n) => $o->setUtm($n->getObjectValue([AutomationUtmMatch::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the minPagesViewed property value. The minPagesViewed property
     * @return float|null
    */
    public function getMinPagesViewed(): ?float {
        return $this->minPagesViewed;
    }

    /**
     * Gets the minTimeOnPageMs property value. The minTimeOnPageMs property
     * @return float|null
    */
    public function getMinTimeOnPageMs(): ?float {
        return $this->minTimeOnPageMs;
    }

    /**
     * Gets the pageMatch property value. The pageMatch property
     * @return AutomationPageMatch|null
    */
    public function getPageMatch(): ?AutomationPageMatch {
        return $this->pageMatch;
    }

    /**
     * Gets the utm property value. The utm property
     * @return AutomationUtmMatch|null
    */
    public function getUtm(): ?AutomationUtmMatch {
        return $this->utm;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('audience', $this->getAudience());
        $writer->writeBooleanValue('businessHoursOnly', $this->getBusinessHoursOnly());
        $writer->writeFloatValue('minPagesViewed', $this->getMinPagesViewed());
        $writer->writeFloatValue('minTimeOnPageMs', $this->getMinTimeOnPageMs());
        $writer->writeObjectValue('pageMatch', $this->getPageMatch());
        $writer->writeObjectValue('utm', $this->getUtm());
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
     * Sets the audience property value. The audience property
     * @param AutomationTrigger_audience|null $value Value to set for the audience property.
    */
    public function setAudience(?AutomationTrigger_audience $value): void {
        $this->audience = $value;
    }

    /**
     * Sets the businessHoursOnly property value. The businessHoursOnly property
     * @param bool|null $value Value to set for the businessHoursOnly property.
    */
    public function setBusinessHoursOnly(?bool $value): void {
        $this->businessHoursOnly = $value;
    }

    /**
     * Sets the minPagesViewed property value. The minPagesViewed property
     * @param float|null $value Value to set for the minPagesViewed property.
    */
    public function setMinPagesViewed(?float $value): void {
        $this->minPagesViewed = $value;
    }

    /**
     * Sets the minTimeOnPageMs property value. The minTimeOnPageMs property
     * @param float|null $value Value to set for the minTimeOnPageMs property.
    */
    public function setMinTimeOnPageMs(?float $value): void {
        $this->minTimeOnPageMs = $value;
    }

    /**
     * Sets the pageMatch property value. The pageMatch property
     * @param AutomationPageMatch|null $value Value to set for the pageMatch property.
    */
    public function setPageMatch(?AutomationPageMatch $value): void {
        $this->pageMatch = $value;
    }

    /**
     * Sets the utm property value. The utm property
     * @param AutomationUtmMatch|null $value Value to set for the utm property.
    */
    public function setUtm(?AutomationUtmMatch $value): void {
        $this->utm = $value;
    }

}
