<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class AgentRunProjection implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var AgentRunProjection_evaluation|null $evaluation The evaluation property
    */
    private ?AgentRunProjection_evaluation $evaluation = null;
    
    /**
     * @var float|null $evaluatorSetRevision Evaluator-set revision the run captured
    */
    private ?float $evaluatorSetRevision = null;
    
    /**
     * @var float|null $evidenceVersion Evidence version the projection reflects
    */
    private ?float $evidenceVersion = null;
    
    /**
     * @var AgentRunProjection_executionMode|null $executionMode The executionMode property
    */
    private ?AgentRunProjection_executionMode $executionMode = null;
    
    /**
     * @var bool|null $needsFollowUp The needsFollowUp property
    */
    private ?bool $needsFollowUp = null;
    
    /**
     * @var array<AgentRunEvaluatorOutcome>|null $outcomes The outcomes property
    */
    private ?array $outcomes = null;
    
    /**
     * @var string|null $profileId Assistant profile ID
    */
    private ?string $profileId = null;
    
    /**
     * @var DateTime|null $projectedAt The projectedAt property
    */
    private ?DateTime $projectedAt = null;
    
    /**
     * @var string|null $runId Agent run ID
    */
    private ?string $runId = null;
    
    /**
     * @var DateTime|null $runStartedAt When the run started; a conversation shows its newest run, by this (a run sequence counts per session)
    */
    private ?DateTime $runStartedAt = null;
    
    /**
     * @var string|null $scenarioRunId Test run ID (test calls)
    */
    private ?string $scenarioRunId = null;
    
    /**
     * @var float|null $sequence Run sequence on the conversation (conversation runs)
    */
    private ?float $sequence = null;
    
    /**
     * @var AgentRunProjection_summaryOutcome|null $summaryOutcome The summaryOutcome property
    */
    private ?AgentRunProjection_summaryOutcome $summaryOutcome = null;
    
    /**
     * Instantiates a new AgentRunProjection and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AgentRunProjection
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AgentRunProjection {
        return new AgentRunProjection();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the evaluation property value. The evaluation property
     * @return AgentRunProjection_evaluation|null
    */
    public function getEvaluation(): ?AgentRunProjection_evaluation {
        return $this->evaluation;
    }

    /**
     * Gets the evaluatorSetRevision property value. Evaluator-set revision the run captured
     * @return float|null
    */
    public function getEvaluatorSetRevision(): ?float {
        return $this->evaluatorSetRevision;
    }

    /**
     * Gets the evidenceVersion property value. Evidence version the projection reflects
     * @return float|null
    */
    public function getEvidenceVersion(): ?float {
        return $this->evidenceVersion;
    }

    /**
     * Gets the executionMode property value. The executionMode property
     * @return AgentRunProjection_executionMode|null
    */
    public function getExecutionMode(): ?AgentRunProjection_executionMode {
        return $this->executionMode;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'evaluation' => fn(ParseNode $n) => $o->setEvaluation($n->getEnumValue(AgentRunProjection_evaluation::class)),
            'evaluatorSetRevision' => fn(ParseNode $n) => $o->setEvaluatorSetRevision($n->getFloatValue()),
            'evidenceVersion' => fn(ParseNode $n) => $o->setEvidenceVersion($n->getFloatValue()),
            'executionMode' => fn(ParseNode $n) => $o->setExecutionMode($n->getEnumValue(AgentRunProjection_executionMode::class)),
            'needsFollowUp' => fn(ParseNode $n) => $o->setNeedsFollowUp($n->getBooleanValue()),
            'outcomes' => fn(ParseNode $n) => $o->setOutcomes($n->getCollectionOfObjectValues([AgentRunEvaluatorOutcome::class, 'createFromDiscriminatorValue'])),
            'profileId' => fn(ParseNode $n) => $o->setProfileId($n->getStringValue()),
            'projectedAt' => fn(ParseNode $n) => $o->setProjectedAt($n->getDateTimeValue()),
            'runId' => fn(ParseNode $n) => $o->setRunId($n->getStringValue()),
            'runStartedAt' => fn(ParseNode $n) => $o->setRunStartedAt($n->getDateTimeValue()),
            'scenarioRunId' => fn(ParseNode $n) => $o->setScenarioRunId($n->getStringValue()),
            'sequence' => fn(ParseNode $n) => $o->setSequence($n->getFloatValue()),
            'summaryOutcome' => fn(ParseNode $n) => $o->setSummaryOutcome($n->getEnumValue(AgentRunProjection_summaryOutcome::class)),
        ];
    }

    /**
     * Gets the needsFollowUp property value. The needsFollowUp property
     * @return bool|null
    */
    public function getNeedsFollowUp(): ?bool {
        return $this->needsFollowUp;
    }

    /**
     * Gets the outcomes property value. The outcomes property
     * @return array<AgentRunEvaluatorOutcome>|null
    */
    public function getOutcomes(): ?array {
        return $this->outcomes;
    }

    /**
     * Gets the profileId property value. Assistant profile ID
     * @return string|null
    */
    public function getProfileId(): ?string {
        return $this->profileId;
    }

    /**
     * Gets the projectedAt property value. The projectedAt property
     * @return DateTime|null
    */
    public function getProjectedAt(): ?DateTime {
        return $this->projectedAt;
    }

    /**
     * Gets the runId property value. Agent run ID
     * @return string|null
    */
    public function getRunId(): ?string {
        return $this->runId;
    }

    /**
     * Gets the runStartedAt property value. When the run started; a conversation shows its newest run, by this (a run sequence counts per session)
     * @return DateTime|null
    */
    public function getRunStartedAt(): ?DateTime {
        return $this->runStartedAt;
    }

    /**
     * Gets the scenarioRunId property value. Test run ID (test calls)
     * @return string|null
    */
    public function getScenarioRunId(): ?string {
        return $this->scenarioRunId;
    }

    /**
     * Gets the sequence property value. Run sequence on the conversation (conversation runs)
     * @return float|null
    */
    public function getSequence(): ?float {
        return $this->sequence;
    }

    /**
     * Gets the summaryOutcome property value. The summaryOutcome property
     * @return AgentRunProjection_summaryOutcome|null
    */
    public function getSummaryOutcome(): ?AgentRunProjection_summaryOutcome {
        return $this->summaryOutcome;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('evaluation', $this->getEvaluation());
        $writer->writeFloatValue('evaluatorSetRevision', $this->getEvaluatorSetRevision());
        $writer->writeFloatValue('evidenceVersion', $this->getEvidenceVersion());
        $writer->writeEnumValue('executionMode', $this->getExecutionMode());
        $writer->writeBooleanValue('needsFollowUp', $this->getNeedsFollowUp());
        $writer->writeCollectionOfObjectValues('outcomes', $this->getOutcomes());
        $writer->writeStringValue('profileId', $this->getProfileId());
        $writer->writeDateTimeValue('projectedAt', $this->getProjectedAt());
        $writer->writeStringValue('runId', $this->getRunId());
        $writer->writeDateTimeValue('runStartedAt', $this->getRunStartedAt());
        $writer->writeStringValue('scenarioRunId', $this->getScenarioRunId());
        $writer->writeFloatValue('sequence', $this->getSequence());
        $writer->writeEnumValue('summaryOutcome', $this->getSummaryOutcome());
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
     * Sets the evaluation property value. The evaluation property
     * @param AgentRunProjection_evaluation|null $value Value to set for the evaluation property.
    */
    public function setEvaluation(?AgentRunProjection_evaluation $value): void {
        $this->evaluation = $value;
    }

    /**
     * Sets the evaluatorSetRevision property value. Evaluator-set revision the run captured
     * @param float|null $value Value to set for the evaluatorSetRevision property.
    */
    public function setEvaluatorSetRevision(?float $value): void {
        $this->evaluatorSetRevision = $value;
    }

    /**
     * Sets the evidenceVersion property value. Evidence version the projection reflects
     * @param float|null $value Value to set for the evidenceVersion property.
    */
    public function setEvidenceVersion(?float $value): void {
        $this->evidenceVersion = $value;
    }

    /**
     * Sets the executionMode property value. The executionMode property
     * @param AgentRunProjection_executionMode|null $value Value to set for the executionMode property.
    */
    public function setExecutionMode(?AgentRunProjection_executionMode $value): void {
        $this->executionMode = $value;
    }

    /**
     * Sets the needsFollowUp property value. The needsFollowUp property
     * @param bool|null $value Value to set for the needsFollowUp property.
    */
    public function setNeedsFollowUp(?bool $value): void {
        $this->needsFollowUp = $value;
    }

    /**
     * Sets the outcomes property value. The outcomes property
     * @param array<AgentRunEvaluatorOutcome>|null $value Value to set for the outcomes property.
    */
    public function setOutcomes(?array $value): void {
        $this->outcomes = $value;
    }

    /**
     * Sets the profileId property value. Assistant profile ID
     * @param string|null $value Value to set for the profileId property.
    */
    public function setProfileId(?string $value): void {
        $this->profileId = $value;
    }

    /**
     * Sets the projectedAt property value. The projectedAt property
     * @param DateTime|null $value Value to set for the projectedAt property.
    */
    public function setProjectedAt(?DateTime $value): void {
        $this->projectedAt = $value;
    }

    /**
     * Sets the runId property value. Agent run ID
     * @param string|null $value Value to set for the runId property.
    */
    public function setRunId(?string $value): void {
        $this->runId = $value;
    }

    /**
     * Sets the runStartedAt property value. When the run started; a conversation shows its newest run, by this (a run sequence counts per session)
     * @param DateTime|null $value Value to set for the runStartedAt property.
    */
    public function setRunStartedAt(?DateTime $value): void {
        $this->runStartedAt = $value;
    }

    /**
     * Sets the scenarioRunId property value. Test run ID (test calls)
     * @param string|null $value Value to set for the scenarioRunId property.
    */
    public function setScenarioRunId(?string $value): void {
        $this->scenarioRunId = $value;
    }

    /**
     * Sets the sequence property value. Run sequence on the conversation (conversation runs)
     * @param float|null $value Value to set for the sequence property.
    */
    public function setSequence(?float $value): void {
        $this->sequence = $value;
    }

    /**
     * Sets the summaryOutcome property value. The summaryOutcome property
     * @param AgentRunProjection_summaryOutcome|null $value Value to set for the summaryOutcome property.
    */
    public function setSummaryOutcome(?AgentRunProjection_summaryOutcome $value): void {
        $this->summaryOutcome = $value;
    }

}
