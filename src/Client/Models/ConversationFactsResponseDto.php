<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationFactsResponseDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $businessHoursApplied The businessHoursApplied property
    */
    private ?bool $businessHoursApplied = null;
    
    /**
     * @var array<ConversationChannelFactsDto>|null $byChannel The byChannel property
    */
    private ?array $byChannel = null;
    
    /**
     * @var string|null $from The from property
    */
    private ?string $from = null;
    
    /**
     * @var string|null $organizationId The organizationId property
    */
    private ?string $organizationId = null;
    
    /**
     * @var array<ConversationSeriesPointDto>|null $series The series property
    */
    private ?array $series = null;
    
    /**
     * @var string|null $timezone The timezone property
    */
    private ?string $timezone = null;
    
    /**
     * @var string|null $to EXCLUSIVE upper bound
    */
    private ?string $to = null;
    
    /**
     * @var ConversationChannelFactsDto|null $totals The totals property
    */
    private ?ConversationChannelFactsDto $totals = null;
    
    /**
     * @var bool|null $truncated True when the query budget truncated the window
    */
    private ?bool $truncated = null;
    
    /**
     * Instantiates a new ConversationFactsResponseDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationFactsResponseDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationFactsResponseDto {
        return new ConversationFactsResponseDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the businessHoursApplied property value. The businessHoursApplied property
     * @return bool|null
    */
    public function getBusinessHoursApplied(): ?bool {
        return $this->businessHoursApplied;
    }

    /**
     * Gets the byChannel property value. The byChannel property
     * @return array<ConversationChannelFactsDto>|null
    */
    public function getByChannel(): ?array {
        return $this->byChannel;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'businessHoursApplied' => fn(ParseNode $n) => $o->setBusinessHoursApplied($n->getBooleanValue()),
            'byChannel' => fn(ParseNode $n) => $o->setByChannel($n->getCollectionOfObjectValues([ConversationChannelFactsDto::class, 'createFromDiscriminatorValue'])),
            'from' => fn(ParseNode $n) => $o->setFrom($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'series' => fn(ParseNode $n) => $o->setSeries($n->getCollectionOfObjectValues([ConversationSeriesPointDto::class, 'createFromDiscriminatorValue'])),
            'timezone' => fn(ParseNode $n) => $o->setTimezone($n->getStringValue()),
            'to' => fn(ParseNode $n) => $o->setTo($n->getStringValue()),
            'totals' => fn(ParseNode $n) => $o->setTotals($n->getObjectValue([ConversationChannelFactsDto::class, 'createFromDiscriminatorValue'])),
            'truncated' => fn(ParseNode $n) => $o->setTruncated($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the from property value. The from property
     * @return string|null
    */
    public function getFrom(): ?string {
        return $this->from;
    }

    /**
     * Gets the organizationId property value. The organizationId property
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the series property value. The series property
     * @return array<ConversationSeriesPointDto>|null
    */
    public function getSeries(): ?array {
        return $this->series;
    }

    /**
     * Gets the timezone property value. The timezone property
     * @return string|null
    */
    public function getTimezone(): ?string {
        return $this->timezone;
    }

    /**
     * Gets the to property value. EXCLUSIVE upper bound
     * @return string|null
    */
    public function getTo(): ?string {
        return $this->to;
    }

    /**
     * Gets the totals property value. The totals property
     * @return ConversationChannelFactsDto|null
    */
    public function getTotals(): ?ConversationChannelFactsDto {
        return $this->totals;
    }

    /**
     * Gets the truncated property value. True when the query budget truncated the window
     * @return bool|null
    */
    public function getTruncated(): ?bool {
        return $this->truncated;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('businessHoursApplied', $this->getBusinessHoursApplied());
        $writer->writeCollectionOfObjectValues('byChannel', $this->getByChannel());
        $writer->writeStringValue('from', $this->getFrom());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeCollectionOfObjectValues('series', $this->getSeries());
        $writer->writeStringValue('timezone', $this->getTimezone());
        $writer->writeStringValue('to', $this->getTo());
        $writer->writeObjectValue('totals', $this->getTotals());
        $writer->writeBooleanValue('truncated', $this->getTruncated());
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
     * Sets the businessHoursApplied property value. The businessHoursApplied property
     * @param bool|null $value Value to set for the businessHoursApplied property.
    */
    public function setBusinessHoursApplied(?bool $value): void {
        $this->businessHoursApplied = $value;
    }

    /**
     * Sets the byChannel property value. The byChannel property
     * @param array<ConversationChannelFactsDto>|null $value Value to set for the byChannel property.
    */
    public function setByChannel(?array $value): void {
        $this->byChannel = $value;
    }

    /**
     * Sets the from property value. The from property
     * @param string|null $value Value to set for the from property.
    */
    public function setFrom(?string $value): void {
        $this->from = $value;
    }

    /**
     * Sets the organizationId property value. The organizationId property
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the series property value. The series property
     * @param array<ConversationSeriesPointDto>|null $value Value to set for the series property.
    */
    public function setSeries(?array $value): void {
        $this->series = $value;
    }

    /**
     * Sets the timezone property value. The timezone property
     * @param string|null $value Value to set for the timezone property.
    */
    public function setTimezone(?string $value): void {
        $this->timezone = $value;
    }

    /**
     * Sets the to property value. EXCLUSIVE upper bound
     * @param string|null $value Value to set for the to property.
    */
    public function setTo(?string $value): void {
        $this->to = $value;
    }

    /**
     * Sets the totals property value. The totals property
     * @param ConversationChannelFactsDto|null $value Value to set for the totals property.
    */
    public function setTotals(?ConversationChannelFactsDto $value): void {
        $this->totals = $value;
    }

    /**
     * Sets the truncated property value. True when the query budget truncated the window
     * @param bool|null $value Value to set for the truncated property.
    */
    public function setTruncated(?bool $value): void {
        $this->truncated = $value;
    }

}
