<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TaskRun implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $askedAt When the open question was asked
    */
    private ?DateTime $askedAt = null;
    
    /**
     * @var float|null $attempt Attempts started so far
    */
    private ?float $attempt = null;
    
    /**
     * @var string|null $claimedBy Who holds the claim
    */
    private ?string $claimedBy = null;
    
    /**
     * @var DateTime|null $claimExpiresAt When the claim lapses unless renewed
    */
    private ?DateTime $claimExpiresAt = null;
    
    /**
     * @var float|null $costUsd Model spend of the runs, in USD
    */
    private ?float $costUsd = null;
    
    /**
     * @var string|null $delegatedBy The person who put the agent on the task: the agent works for them, as them (ADR 0646). Absent on a run delegated before this, which works for the assignee.
    */
    private ?string $delegatedBy = null;
    
    /**
     * @var DateTime|null $heartbeatAt Last heartbeat of the claim holder
    */
    private ?DateTime $heartbeatAt = null;
    
    /**
     * @var DateTime|null $holdUntil A queued run is not started before this: its project could not take it yet (ADR 0646)
    */
    private ?DateTime $holdUntil = null;
    
    /**
     * @var float|null $maxAttempts Attempts allowed
    */
    private ?float $maxAttempts = null;
    
    /**
     * @var string|null $projectId The Canopy project that thread is in, so a client can open it: the task's project, or the organization's Tasks project (ADR 0648)
    */
    private ?string $projectId = null;
    
    /**
     * @var string|null $question The agent's question, while state is needs_input
    */
    private ?string $question = null;
    
    /**
     * @var float|null $spendBaseUsd The run's spend when a person last queued it again: the spend cap counts from here (ADR 0647)
    */
    private ?float $spendBaseUsd = null;
    
    /**
     * @var DateTime|null $startedAt When the agent last began working without a person: at its claim, and again at each answer (ADR 0647)
    */
    private ?DateTime $startedAt = null;
    
    /**
     * @var TaskRun_state|null $state The state property
    */
    private ?TaskRun_state $state = null;
    
    /**
     * @var string|null $threadId The project thread working this attempt, when the dispatcher started it (ADR 0645)
    */
    private ?string $threadId = null;
    
    /**
     * @var float|null $tokens Tokens the runs used
    */
    private ?float $tokens = null;
    
    /**
     * Instantiates a new TaskRun and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setAttempt(0);
        $this->setMaxAttempts(3);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TaskRun
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TaskRun {
        return new TaskRun();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the askedAt property value. When the open question was asked
     * @return DateTime|null
    */
    public function getAskedAt(): ?DateTime {
        return $this->askedAt;
    }

    /**
     * Gets the attempt property value. Attempts started so far
     * @return float|null
    */
    public function getAttempt(): ?float {
        return $this->attempt;
    }

    /**
     * Gets the claimedBy property value. Who holds the claim
     * @return string|null
    */
    public function getClaimedBy(): ?string {
        return $this->claimedBy;
    }

    /**
     * Gets the claimExpiresAt property value. When the claim lapses unless renewed
     * @return DateTime|null
    */
    public function getClaimExpiresAt(): ?DateTime {
        return $this->claimExpiresAt;
    }

    /**
     * Gets the costUsd property value. Model spend of the runs, in USD
     * @return float|null
    */
    public function getCostUsd(): ?float {
        return $this->costUsd;
    }

    /**
     * Gets the delegatedBy property value. The person who put the agent on the task: the agent works for them, as them (ADR 0646). Absent on a run delegated before this, which works for the assignee.
     * @return string|null
    */
    public function getDelegatedBy(): ?string {
        return $this->delegatedBy;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'askedAt' => fn(ParseNode $n) => $o->setAskedAt($n->getDateTimeValue()),
            'attempt' => fn(ParseNode $n) => $o->setAttempt($n->getFloatValue()),
            'claimedBy' => fn(ParseNode $n) => $o->setClaimedBy($n->getStringValue()),
            'claimExpiresAt' => fn(ParseNode $n) => $o->setClaimExpiresAt($n->getDateTimeValue()),
            'costUsd' => fn(ParseNode $n) => $o->setCostUsd($n->getFloatValue()),
            'delegatedBy' => fn(ParseNode $n) => $o->setDelegatedBy($n->getStringValue()),
            'heartbeatAt' => fn(ParseNode $n) => $o->setHeartbeatAt($n->getDateTimeValue()),
            'holdUntil' => fn(ParseNode $n) => $o->setHoldUntil($n->getDateTimeValue()),
            'maxAttempts' => fn(ParseNode $n) => $o->setMaxAttempts($n->getFloatValue()),
            'projectId' => fn(ParseNode $n) => $o->setProjectId($n->getStringValue()),
            'question' => fn(ParseNode $n) => $o->setQuestion($n->getStringValue()),
            'spendBaseUsd' => fn(ParseNode $n) => $o->setSpendBaseUsd($n->getFloatValue()),
            'startedAt' => fn(ParseNode $n) => $o->setStartedAt($n->getDateTimeValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getEnumValue(TaskRun_state::class)),
            'threadId' => fn(ParseNode $n) => $o->setThreadId($n->getStringValue()),
            'tokens' => fn(ParseNode $n) => $o->setTokens($n->getFloatValue()),
        ];
    }

    /**
     * Gets the heartbeatAt property value. Last heartbeat of the claim holder
     * @return DateTime|null
    */
    public function getHeartbeatAt(): ?DateTime {
        return $this->heartbeatAt;
    }

    /**
     * Gets the holdUntil property value. A queued run is not started before this: its project could not take it yet (ADR 0646)
     * @return DateTime|null
    */
    public function getHoldUntil(): ?DateTime {
        return $this->holdUntil;
    }

    /**
     * Gets the maxAttempts property value. Attempts allowed
     * @return float|null
    */
    public function getMaxAttempts(): ?float {
        return $this->maxAttempts;
    }

    /**
     * Gets the projectId property value. The Canopy project that thread is in, so a client can open it: the task's project, or the organization's Tasks project (ADR 0648)
     * @return string|null
    */
    public function getProjectId(): ?string {
        return $this->projectId;
    }

    /**
     * Gets the question property value. The agent's question, while state is needs_input
     * @return string|null
    */
    public function getQuestion(): ?string {
        return $this->question;
    }

    /**
     * Gets the spendBaseUsd property value. The run's spend when a person last queued it again: the spend cap counts from here (ADR 0647)
     * @return float|null
    */
    public function getSpendBaseUsd(): ?float {
        return $this->spendBaseUsd;
    }

    /**
     * Gets the startedAt property value. When the agent last began working without a person: at its claim, and again at each answer (ADR 0647)
     * @return DateTime|null
    */
    public function getStartedAt(): ?DateTime {
        return $this->startedAt;
    }

    /**
     * Gets the state property value. The state property
     * @return TaskRun_state|null
    */
    public function getState(): ?TaskRun_state {
        return $this->state;
    }

    /**
     * Gets the threadId property value. The project thread working this attempt, when the dispatcher started it (ADR 0645)
     * @return string|null
    */
    public function getThreadId(): ?string {
        return $this->threadId;
    }

    /**
     * Gets the tokens property value. Tokens the runs used
     * @return float|null
    */
    public function getTokens(): ?float {
        return $this->tokens;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('askedAt', $this->getAskedAt());
        $writer->writeFloatValue('attempt', $this->getAttempt());
        $writer->writeStringValue('claimedBy', $this->getClaimedBy());
        $writer->writeDateTimeValue('claimExpiresAt', $this->getClaimExpiresAt());
        $writer->writeFloatValue('costUsd', $this->getCostUsd());
        $writer->writeStringValue('delegatedBy', $this->getDelegatedBy());
        $writer->writeDateTimeValue('heartbeatAt', $this->getHeartbeatAt());
        $writer->writeDateTimeValue('holdUntil', $this->getHoldUntil());
        $writer->writeFloatValue('maxAttempts', $this->getMaxAttempts());
        $writer->writeStringValue('projectId', $this->getProjectId());
        $writer->writeStringValue('question', $this->getQuestion());
        $writer->writeFloatValue('spendBaseUsd', $this->getSpendBaseUsd());
        $writer->writeDateTimeValue('startedAt', $this->getStartedAt());
        $writer->writeEnumValue('state', $this->getState());
        $writer->writeStringValue('threadId', $this->getThreadId());
        $writer->writeFloatValue('tokens', $this->getTokens());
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
     * Sets the askedAt property value. When the open question was asked
     * @param DateTime|null $value Value to set for the askedAt property.
    */
    public function setAskedAt(?DateTime $value): void {
        $this->askedAt = $value;
    }

    /**
     * Sets the attempt property value. Attempts started so far
     * @param float|null $value Value to set for the attempt property.
    */
    public function setAttempt(?float $value): void {
        $this->attempt = $value;
    }

    /**
     * Sets the claimedBy property value. Who holds the claim
     * @param string|null $value Value to set for the claimedBy property.
    */
    public function setClaimedBy(?string $value): void {
        $this->claimedBy = $value;
    }

    /**
     * Sets the claimExpiresAt property value. When the claim lapses unless renewed
     * @param DateTime|null $value Value to set for the claimExpiresAt property.
    */
    public function setClaimExpiresAt(?DateTime $value): void {
        $this->claimExpiresAt = $value;
    }

    /**
     * Sets the costUsd property value. Model spend of the runs, in USD
     * @param float|null $value Value to set for the costUsd property.
    */
    public function setCostUsd(?float $value): void {
        $this->costUsd = $value;
    }

    /**
     * Sets the delegatedBy property value. The person who put the agent on the task: the agent works for them, as them (ADR 0646). Absent on a run delegated before this, which works for the assignee.
     * @param string|null $value Value to set for the delegatedBy property.
    */
    public function setDelegatedBy(?string $value): void {
        $this->delegatedBy = $value;
    }

    /**
     * Sets the heartbeatAt property value. Last heartbeat of the claim holder
     * @param DateTime|null $value Value to set for the heartbeatAt property.
    */
    public function setHeartbeatAt(?DateTime $value): void {
        $this->heartbeatAt = $value;
    }

    /**
     * Sets the holdUntil property value. A queued run is not started before this: its project could not take it yet (ADR 0646)
     * @param DateTime|null $value Value to set for the holdUntil property.
    */
    public function setHoldUntil(?DateTime $value): void {
        $this->holdUntil = $value;
    }

    /**
     * Sets the maxAttempts property value. Attempts allowed
     * @param float|null $value Value to set for the maxAttempts property.
    */
    public function setMaxAttempts(?float $value): void {
        $this->maxAttempts = $value;
    }

    /**
     * Sets the projectId property value. The Canopy project that thread is in, so a client can open it: the task's project, or the organization's Tasks project (ADR 0648)
     * @param string|null $value Value to set for the projectId property.
    */
    public function setProjectId(?string $value): void {
        $this->projectId = $value;
    }

    /**
     * Sets the question property value. The agent's question, while state is needs_input
     * @param string|null $value Value to set for the question property.
    */
    public function setQuestion(?string $value): void {
        $this->question = $value;
    }

    /**
     * Sets the spendBaseUsd property value. The run's spend when a person last queued it again: the spend cap counts from here (ADR 0647)
     * @param float|null $value Value to set for the spendBaseUsd property.
    */
    public function setSpendBaseUsd(?float $value): void {
        $this->spendBaseUsd = $value;
    }

    /**
     * Sets the startedAt property value. When the agent last began working without a person: at its claim, and again at each answer (ADR 0647)
     * @param DateTime|null $value Value to set for the startedAt property.
    */
    public function setStartedAt(?DateTime $value): void {
        $this->startedAt = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param TaskRun_state|null $value Value to set for the state property.
    */
    public function setState(?TaskRun_state $value): void {
        $this->state = $value;
    }

    /**
     * Sets the threadId property value. The project thread working this attempt, when the dispatcher started it (ADR 0645)
     * @param string|null $value Value to set for the threadId property.
    */
    public function setThreadId(?string $value): void {
        $this->threadId = $value;
    }

    /**
     * Sets the tokens property value. Tokens the runs used
     * @param float|null $value Value to set for the tokens property.
    */
    public function setTokens(?float $value): void {
        $this->tokens = $value;
    }

}
