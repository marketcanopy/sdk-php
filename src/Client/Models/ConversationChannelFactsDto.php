<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ConversationChannelFactsDto implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ConversationAiScoreFactsDto|null $aiScore The AI satisfaction estimate, never mixed with csat
    */
    private ?ConversationAiScoreFactsDto $aiScore = null;
    
    /**
     * @var float|null $botAuthoredReplies The botAuthoredReplies property
    */
    private ?float $botAuthoredReplies = null;
    
    /**
     * @var string|null $channel The channel property
    */
    private ?string $channel = null;
    
    /**
     * @var float|null $closed The closed property
    */
    private ?float $closed = null;
    
    /**
     * @var ConversationCsatFactsDto|null $csat The customers' own ratings (ADR 0681)
    */
    private ?ConversationCsatFactsDto $csat = null;
    
    /**
     * @var DistributionSummaryDto|null $firstResponse The firstResponse property
    */
    private ?DistributionSummaryDto $firstResponse = null;
    
    /**
     * @var ConversationChannelFactsDto_firstResponseBusinessHours|null $firstResponseBusinessHours Null when the organization has no business-hours schedule.
    */
    private ?ConversationChannelFactsDto_firstResponseBusinessHours $firstResponseBusinessHours = null;
    
    /**
     * @var RateDto|null $handoffRate The handoffRate property
    */
    private ?RateDto $handoffRate = null;
    
    /**
     * @var float|null $humanAuthoredReplies The humanAuthoredReplies property
    */
    private ?float $humanAuthoredReplies = null;
    
    /**
     * @var float|null $opened The opened property
    */
    private ?float $opened = null;
    
    /**
     * @var RateDto|null $reopenRate The reopenRate property
    */
    private ?RateDto $reopenRate = null;
    
    /**
     * @var DistributionSummaryDto|null $resolution The resolution property
    */
    private ?DistributionSummaryDto $resolution = null;
    
    /**
     * Instantiates a new ConversationChannelFactsDto and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConversationChannelFactsDto
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConversationChannelFactsDto {
        return new ConversationChannelFactsDto();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the aiScore property value. The AI satisfaction estimate, never mixed with csat
     * @return ConversationAiScoreFactsDto|null
    */
    public function getAiScore(): ?ConversationAiScoreFactsDto {
        return $this->aiScore;
    }

    /**
     * Gets the botAuthoredReplies property value. The botAuthoredReplies property
     * @return float|null
    */
    public function getBotAuthoredReplies(): ?float {
        return $this->botAuthoredReplies;
    }

    /**
     * Gets the channel property value. The channel property
     * @return string|null
    */
    public function getChannel(): ?string {
        return $this->channel;
    }

    /**
     * Gets the closed property value. The closed property
     * @return float|null
    */
    public function getClosed(): ?float {
        return $this->closed;
    }

    /**
     * Gets the csat property value. The customers' own ratings (ADR 0681)
     * @return ConversationCsatFactsDto|null
    */
    public function getCsat(): ?ConversationCsatFactsDto {
        return $this->csat;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'aiScore' => fn(ParseNode $n) => $o->setAiScore($n->getObjectValue([ConversationAiScoreFactsDto::class, 'createFromDiscriminatorValue'])),
            'botAuthoredReplies' => fn(ParseNode $n) => $o->setBotAuthoredReplies($n->getFloatValue()),
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getStringValue()),
            'closed' => fn(ParseNode $n) => $o->setClosed($n->getFloatValue()),
            'csat' => fn(ParseNode $n) => $o->setCsat($n->getObjectValue([ConversationCsatFactsDto::class, 'createFromDiscriminatorValue'])),
            'firstResponse' => fn(ParseNode $n) => $o->setFirstResponse($n->getObjectValue([DistributionSummaryDto::class, 'createFromDiscriminatorValue'])),
            'firstResponseBusinessHours' => fn(ParseNode $n) => $o->setFirstResponseBusinessHours($n->getObjectValue([ConversationChannelFactsDto_firstResponseBusinessHours::class, 'createFromDiscriminatorValue'])),
            'handoffRate' => fn(ParseNode $n) => $o->setHandoffRate($n->getObjectValue([RateDto::class, 'createFromDiscriminatorValue'])),
            'humanAuthoredReplies' => fn(ParseNode $n) => $o->setHumanAuthoredReplies($n->getFloatValue()),
            'opened' => fn(ParseNode $n) => $o->setOpened($n->getFloatValue()),
            'reopenRate' => fn(ParseNode $n) => $o->setReopenRate($n->getObjectValue([RateDto::class, 'createFromDiscriminatorValue'])),
            'resolution' => fn(ParseNode $n) => $o->setResolution($n->getObjectValue([DistributionSummaryDto::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the firstResponse property value. The firstResponse property
     * @return DistributionSummaryDto|null
    */
    public function getFirstResponse(): ?DistributionSummaryDto {
        return $this->firstResponse;
    }

    /**
     * Gets the firstResponseBusinessHours property value. Null when the organization has no business-hours schedule.
     * @return ConversationChannelFactsDto_firstResponseBusinessHours|null
    */
    public function getFirstResponseBusinessHours(): ?ConversationChannelFactsDto_firstResponseBusinessHours {
        return $this->firstResponseBusinessHours;
    }

    /**
     * Gets the handoffRate property value. The handoffRate property
     * @return RateDto|null
    */
    public function getHandoffRate(): ?RateDto {
        return $this->handoffRate;
    }

    /**
     * Gets the humanAuthoredReplies property value. The humanAuthoredReplies property
     * @return float|null
    */
    public function getHumanAuthoredReplies(): ?float {
        return $this->humanAuthoredReplies;
    }

    /**
     * Gets the opened property value. The opened property
     * @return float|null
    */
    public function getOpened(): ?float {
        return $this->opened;
    }

    /**
     * Gets the reopenRate property value. The reopenRate property
     * @return RateDto|null
    */
    public function getReopenRate(): ?RateDto {
        return $this->reopenRate;
    }

    /**
     * Gets the resolution property value. The resolution property
     * @return DistributionSummaryDto|null
    */
    public function getResolution(): ?DistributionSummaryDto {
        return $this->resolution;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('aiScore', $this->getAiScore());
        $writer->writeFloatValue('botAuthoredReplies', $this->getBotAuthoredReplies());
        $writer->writeStringValue('channel', $this->getChannel());
        $writer->writeFloatValue('closed', $this->getClosed());
        $writer->writeObjectValue('csat', $this->getCsat());
        $writer->writeObjectValue('firstResponse', $this->getFirstResponse());
        $writer->writeObjectValue('firstResponseBusinessHours', $this->getFirstResponseBusinessHours());
        $writer->writeObjectValue('handoffRate', $this->getHandoffRate());
        $writer->writeFloatValue('humanAuthoredReplies', $this->getHumanAuthoredReplies());
        $writer->writeFloatValue('opened', $this->getOpened());
        $writer->writeObjectValue('reopenRate', $this->getReopenRate());
        $writer->writeObjectValue('resolution', $this->getResolution());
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
     * Sets the aiScore property value. The AI satisfaction estimate, never mixed with csat
     * @param ConversationAiScoreFactsDto|null $value Value to set for the aiScore property.
    */
    public function setAiScore(?ConversationAiScoreFactsDto $value): void {
        $this->aiScore = $value;
    }

    /**
     * Sets the botAuthoredReplies property value. The botAuthoredReplies property
     * @param float|null $value Value to set for the botAuthoredReplies property.
    */
    public function setBotAuthoredReplies(?float $value): void {
        $this->botAuthoredReplies = $value;
    }

    /**
     * Sets the channel property value. The channel property
     * @param string|null $value Value to set for the channel property.
    */
    public function setChannel(?string $value): void {
        $this->channel = $value;
    }

    /**
     * Sets the closed property value. The closed property
     * @param float|null $value Value to set for the closed property.
    */
    public function setClosed(?float $value): void {
        $this->closed = $value;
    }

    /**
     * Sets the csat property value. The customers' own ratings (ADR 0681)
     * @param ConversationCsatFactsDto|null $value Value to set for the csat property.
    */
    public function setCsat(?ConversationCsatFactsDto $value): void {
        $this->csat = $value;
    }

    /**
     * Sets the firstResponse property value. The firstResponse property
     * @param DistributionSummaryDto|null $value Value to set for the firstResponse property.
    */
    public function setFirstResponse(?DistributionSummaryDto $value): void {
        $this->firstResponse = $value;
    }

    /**
     * Sets the firstResponseBusinessHours property value. Null when the organization has no business-hours schedule.
     * @param ConversationChannelFactsDto_firstResponseBusinessHours|null $value Value to set for the firstResponseBusinessHours property.
    */
    public function setFirstResponseBusinessHours(?ConversationChannelFactsDto_firstResponseBusinessHours $value): void {
        $this->firstResponseBusinessHours = $value;
    }

    /**
     * Sets the handoffRate property value. The handoffRate property
     * @param RateDto|null $value Value to set for the handoffRate property.
    */
    public function setHandoffRate(?RateDto $value): void {
        $this->handoffRate = $value;
    }

    /**
     * Sets the humanAuthoredReplies property value. The humanAuthoredReplies property
     * @param float|null $value Value to set for the humanAuthoredReplies property.
    */
    public function setHumanAuthoredReplies(?float $value): void {
        $this->humanAuthoredReplies = $value;
    }

    /**
     * Sets the opened property value. The opened property
     * @param float|null $value Value to set for the opened property.
    */
    public function setOpened(?float $value): void {
        $this->opened = $value;
    }

    /**
     * Sets the reopenRate property value. The reopenRate property
     * @param RateDto|null $value Value to set for the reopenRate property.
    */
    public function setReopenRate(?RateDto $value): void {
        $this->reopenRate = $value;
    }

    /**
     * Sets the resolution property value. The resolution property
     * @param DistributionSummaryDto|null $value Value to set for the resolution property.
    */
    public function setResolution(?DistributionSummaryDto $value): void {
        $this->resolution = $value;
    }

}
