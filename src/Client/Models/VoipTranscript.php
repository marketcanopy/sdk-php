<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipTranscript implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $agentRef VoipAgent that handled the call. Absent for `live-call` transcripts — an ordinary queue call is served by a human user, not a VoipAgent.
    */
    private ?string $agentRef = null;
    
    /**
     * @var float|null $aiCsat AI-derived CSAT proxy in 0..100, inferred from closing sentiment and resolution signals (KAN-466). NOT a survey response — no caller was asked.
    */
    private ?float $aiCsat = null;
    
    /**
     * @var VoipTranscript_analysis|null $analysis Structured extraction result (shape follows the agent schema)
    */
    private ?VoipTranscript_analysis $analysis = null;
    
    /**
     * @var DateTime|null $analyzedAt When post-call analysis ran (ADR 0288 decision 3). The wrap-up run waits for this marker so its turn sees the summary and extraction the analysis wrote; it proceeds without them once its wait budget is spent.
    */
    private ?DateTime $analyzedAt = null;
    
    /**
     * @var VoipTranscriptAssist|null $assist Latest in-call assist snapshot (KAN-466). AI-derived, recomputed while the call is live.
    */
    private ?VoipTranscriptAssist $assist = null;
    
    /**
     * @var string|null $cdrRef CDR of the agent call this transcript belongs to
    */
    private ?string $cdrRef = null;
    
    /**
     * @var DateTime|null $createdAt Creation timestamp
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdBy User who created this record
    */
    private ?string $createdBy = null;
    
    /**
     * @var bool|null $deleted Whether this record is deleted
    */
    private ?bool $deleted = null;
    
    /**
     * @var DateTime|null $deletedAt When this record was deleted
    */
    private ?DateTime $deletedAt = null;
    
    /**
     * @var string|null $deletedBy User who deleted this record
    */
    private ?string $deletedBy = null;
    
    /**
     * @var string|null $endReason Why the agent session ended (from the worker lifecycle event)
    */
    private ?string $endReason = null;
    
    /**
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var VoipTranscriptMetrics|null $metrics The metrics property
    */
    private ?VoipTranscriptMetrics $metrics = null;
    
    /**
     * @var string|null $organizationId Organization that owns this transcript
    */
    private ?string $organizationId = null;
    
    /**
     * @var float|null $quality AI-derived call quality score in 0..100, produced by post-call analysis (KAN-466). Model output, not a human QA review.
    */
    private ?float $quality = null;
    
    /**
     * @var array<VoipTranscriptSegment>|null $segments The segments property
    */
    private ?array $segments = null;
    
    /**
     * @var VoipTranscript_sentiment|null $sentiment The sentiment property
    */
    private ?VoipTranscript_sentiment $sentiment = null;
    
    /**
     * @var VoipTranscript_source|null $source What produced this transcript. `agent-call` transcripts carry an `agentRef`; `live-call` transcripts (ordinary agent-caller calls) do not.
    */
    private ?VoipTranscript_source $source = null;
    
    /**
     * @var string|null $summary 2-3 sentence post-call summary
    */
    private ?string $summary = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * Instantiates a new VoipTranscript and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setDeleted(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipTranscript
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipTranscript {
        return new VoipTranscript();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the agentRef property value. VoipAgent that handled the call. Absent for `live-call` transcripts — an ordinary queue call is served by a human user, not a VoipAgent.
     * @return string|null
    */
    public function getAgentRef(): ?string {
        return $this->agentRef;
    }

    /**
     * Gets the aiCsat property value. AI-derived CSAT proxy in 0..100, inferred from closing sentiment and resolution signals (KAN-466). NOT a survey response — no caller was asked.
     * @return float|null
    */
    public function getAiCsat(): ?float {
        return $this->aiCsat;
    }

    /**
     * Gets the analysis property value. Structured extraction result (shape follows the agent schema)
     * @return VoipTranscript_analysis|null
    */
    public function getAnalysis(): ?VoipTranscript_analysis {
        return $this->analysis;
    }

    /**
     * Gets the analyzedAt property value. When post-call analysis ran (ADR 0288 decision 3). The wrap-up run waits for this marker so its turn sees the summary and extraction the analysis wrote; it proceeds without them once its wait budget is spent.
     * @return DateTime|null
    */
    public function getAnalyzedAt(): ?DateTime {
        return $this->analyzedAt;
    }

    /**
     * Gets the assist property value. Latest in-call assist snapshot (KAN-466). AI-derived, recomputed while the call is live.
     * @return VoipTranscriptAssist|null
    */
    public function getAssist(): ?VoipTranscriptAssist {
        return $this->assist;
    }

    /**
     * Gets the cdrRef property value. CDR of the agent call this transcript belongs to
     * @return string|null
    */
    public function getCdrRef(): ?string {
        return $this->cdrRef;
    }

    /**
     * Gets the createdAt property value. Creation timestamp
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdBy property value. User who created this record
     * @return string|null
    */
    public function getCreatedBy(): ?string {
        return $this->createdBy;
    }

    /**
     * Gets the deleted property value. Whether this record is deleted
     * @return bool|null
    */
    public function getDeleted(): ?bool {
        return $this->deleted;
    }

    /**
     * Gets the deletedAt property value. When this record was deleted
     * @return DateTime|null
    */
    public function getDeletedAt(): ?DateTime {
        return $this->deletedAt;
    }

    /**
     * Gets the deletedBy property value. User who deleted this record
     * @return string|null
    */
    public function getDeletedBy(): ?string {
        return $this->deletedBy;
    }

    /**
     * Gets the endReason property value. Why the agent session ended (from the worker lifecycle event)
     * @return string|null
    */
    public function getEndReason(): ?string {
        return $this->endReason;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'agentRef' => fn(ParseNode $n) => $o->setAgentRef($n->getStringValue()),
            'aiCsat' => fn(ParseNode $n) => $o->setAiCsat($n->getFloatValue()),
            'analysis' => fn(ParseNode $n) => $o->setAnalysis($n->getObjectValue([VoipTranscript_analysis::class, 'createFromDiscriminatorValue'])),
            'analyzedAt' => fn(ParseNode $n) => $o->setAnalyzedAt($n->getDateTimeValue()),
            'assist' => fn(ParseNode $n) => $o->setAssist($n->getObjectValue([VoipTranscriptAssist::class, 'createFromDiscriminatorValue'])),
            'cdrRef' => fn(ParseNode $n) => $o->setCdrRef($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'deleted' => fn(ParseNode $n) => $o->setDeleted($n->getBooleanValue()),
            'deletedAt' => fn(ParseNode $n) => $o->setDeletedAt($n->getDateTimeValue()),
            'deletedBy' => fn(ParseNode $n) => $o->setDeletedBy($n->getStringValue()),
            'endReason' => fn(ParseNode $n) => $o->setEndReason($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'metrics' => fn(ParseNode $n) => $o->setMetrics($n->getObjectValue([VoipTranscriptMetrics::class, 'createFromDiscriminatorValue'])),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'quality' => fn(ParseNode $n) => $o->setQuality($n->getFloatValue()),
            'segments' => fn(ParseNode $n) => $o->setSegments($n->getCollectionOfObjectValues([VoipTranscriptSegment::class, 'createFromDiscriminatorValue'])),
            'sentiment' => fn(ParseNode $n) => $o->setSentiment($n->getEnumValue(VoipTranscript_sentiment::class)),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(VoipTranscript_source::class)),
            'summary' => fn(ParseNode $n) => $o->setSummary($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedBy' => fn(ParseNode $n) => $o->setUpdatedBy($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. Unique identifier
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the metrics property value. The metrics property
     * @return VoipTranscriptMetrics|null
    */
    public function getMetrics(): ?VoipTranscriptMetrics {
        return $this->metrics;
    }

    /**
     * Gets the organizationId property value. Organization that owns this transcript
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the quality property value. AI-derived call quality score in 0..100, produced by post-call analysis (KAN-466). Model output, not a human QA review.
     * @return float|null
    */
    public function getQuality(): ?float {
        return $this->quality;
    }

    /**
     * Gets the segments property value. The segments property
     * @return array<VoipTranscriptSegment>|null
    */
    public function getSegments(): ?array {
        return $this->segments;
    }

    /**
     * Gets the sentiment property value. The sentiment property
     * @return VoipTranscript_sentiment|null
    */
    public function getSentiment(): ?VoipTranscript_sentiment {
        return $this->sentiment;
    }

    /**
     * Gets the source property value. What produced this transcript. `agent-call` transcripts carry an `agentRef`; `live-call` transcripts (ordinary agent-caller calls) do not.
     * @return VoipTranscript_source|null
    */
    public function getSource(): ?VoipTranscript_source {
        return $this->source;
    }

    /**
     * Gets the summary property value. 2-3 sentence post-call summary
     * @return string|null
    */
    public function getSummary(): ?string {
        return $this->summary;
    }

    /**
     * Gets the updatedAt property value. Last update timestamp
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the updatedBy property value. User who last updated this record
     * @return string|null
    */
    public function getUpdatedBy(): ?string {
        return $this->updatedBy;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('agentRef', $this->getAgentRef());
        $writer->writeFloatValue('aiCsat', $this->getAiCsat());
        $writer->writeObjectValue('analysis', $this->getAnalysis());
        $writer->writeDateTimeValue('analyzedAt', $this->getAnalyzedAt());
        $writer->writeObjectValue('assist', $this->getAssist());
        $writer->writeStringValue('cdrRef', $this->getCdrRef());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeBooleanValue('deleted', $this->getDeleted());
        $writer->writeDateTimeValue('deletedAt', $this->getDeletedAt());
        $writer->writeStringValue('deletedBy', $this->getDeletedBy());
        $writer->writeStringValue('endReason', $this->getEndReason());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('metrics', $this->getMetrics());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeFloatValue('quality', $this->getQuality());
        $writer->writeCollectionOfObjectValues('segments', $this->getSegments());
        $writer->writeEnumValue('sentiment', $this->getSentiment());
        $writer->writeEnumValue('source', $this->getSource());
        $writer->writeStringValue('summary', $this->getSummary());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('updatedBy', $this->getUpdatedBy());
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
     * Sets the agentRef property value. VoipAgent that handled the call. Absent for `live-call` transcripts — an ordinary queue call is served by a human user, not a VoipAgent.
     * @param string|null $value Value to set for the agentRef property.
    */
    public function setAgentRef(?string $value): void {
        $this->agentRef = $value;
    }

    /**
     * Sets the aiCsat property value. AI-derived CSAT proxy in 0..100, inferred from closing sentiment and resolution signals (KAN-466). NOT a survey response — no caller was asked.
     * @param float|null $value Value to set for the aiCsat property.
    */
    public function setAiCsat(?float $value): void {
        $this->aiCsat = $value;
    }

    /**
     * Sets the analysis property value. Structured extraction result (shape follows the agent schema)
     * @param VoipTranscript_analysis|null $value Value to set for the analysis property.
    */
    public function setAnalysis(?VoipTranscript_analysis $value): void {
        $this->analysis = $value;
    }

    /**
     * Sets the analyzedAt property value. When post-call analysis ran (ADR 0288 decision 3). The wrap-up run waits for this marker so its turn sees the summary and extraction the analysis wrote; it proceeds without them once its wait budget is spent.
     * @param DateTime|null $value Value to set for the analyzedAt property.
    */
    public function setAnalyzedAt(?DateTime $value): void {
        $this->analyzedAt = $value;
    }

    /**
     * Sets the assist property value. Latest in-call assist snapshot (KAN-466). AI-derived, recomputed while the call is live.
     * @param VoipTranscriptAssist|null $value Value to set for the assist property.
    */
    public function setAssist(?VoipTranscriptAssist $value): void {
        $this->assist = $value;
    }

    /**
     * Sets the cdrRef property value. CDR of the agent call this transcript belongs to
     * @param string|null $value Value to set for the cdrRef property.
    */
    public function setCdrRef(?string $value): void {
        $this->cdrRef = $value;
    }

    /**
     * Sets the createdAt property value. Creation timestamp
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdBy property value. User who created this record
     * @param string|null $value Value to set for the createdBy property.
    */
    public function setCreatedBy(?string $value): void {
        $this->createdBy = $value;
    }

    /**
     * Sets the deleted property value. Whether this record is deleted
     * @param bool|null $value Value to set for the deleted property.
    */
    public function setDeleted(?bool $value): void {
        $this->deleted = $value;
    }

    /**
     * Sets the deletedAt property value. When this record was deleted
     * @param DateTime|null $value Value to set for the deletedAt property.
    */
    public function setDeletedAt(?DateTime $value): void {
        $this->deletedAt = $value;
    }

    /**
     * Sets the deletedBy property value. User who deleted this record
     * @param string|null $value Value to set for the deletedBy property.
    */
    public function setDeletedBy(?string $value): void {
        $this->deletedBy = $value;
    }

    /**
     * Sets the endReason property value. Why the agent session ended (from the worker lifecycle event)
     * @param string|null $value Value to set for the endReason property.
    */
    public function setEndReason(?string $value): void {
        $this->endReason = $value;
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the metrics property value. The metrics property
     * @param VoipTranscriptMetrics|null $value Value to set for the metrics property.
    */
    public function setMetrics(?VoipTranscriptMetrics $value): void {
        $this->metrics = $value;
    }

    /**
     * Sets the organizationId property value. Organization that owns this transcript
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the quality property value. AI-derived call quality score in 0..100, produced by post-call analysis (KAN-466). Model output, not a human QA review.
     * @param float|null $value Value to set for the quality property.
    */
    public function setQuality(?float $value): void {
        $this->quality = $value;
    }

    /**
     * Sets the segments property value. The segments property
     * @param array<VoipTranscriptSegment>|null $value Value to set for the segments property.
    */
    public function setSegments(?array $value): void {
        $this->segments = $value;
    }

    /**
     * Sets the sentiment property value. The sentiment property
     * @param VoipTranscript_sentiment|null $value Value to set for the sentiment property.
    */
    public function setSentiment(?VoipTranscript_sentiment $value): void {
        $this->sentiment = $value;
    }

    /**
     * Sets the source property value. What produced this transcript. `agent-call` transcripts carry an `agentRef`; `live-call` transcripts (ordinary agent-caller calls) do not.
     * @param VoipTranscript_source|null $value Value to set for the source property.
    */
    public function setSource(?VoipTranscript_source $value): void {
        $this->source = $value;
    }

    /**
     * Sets the summary property value. 2-3 sentence post-call summary
     * @param string|null $value Value to set for the summary property.
    */
    public function setSummary(?string $value): void {
        $this->summary = $value;
    }

    /**
     * Sets the updatedAt property value. Last update timestamp
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the updatedBy property value. User who last updated this record
     * @param string|null $value Value to set for the updatedBy property.
    */
    public function setUpdatedBy(?string $value): void {
        $this->updatedBy = $value;
    }

}
