<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationProjectsCeilings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $maxConcurrentThreads The maxConcurrentThreads property
    */
    private ?float $maxConcurrentThreads = null;
    
    /**
     * @var float|null $maxRunningThreads The maxRunningThreads property
    */
    private ?float $maxRunningThreads = null;
    
    /**
     * @var float|null $maxThreadsPerDay The maxThreadsPerDay property
    */
    private ?float $maxThreadsPerDay = null;
    
    /**
     * @var float|null $platformMaxRunningThreads The platformMaxRunningThreads property
    */
    private ?float $platformMaxRunningThreads = null;
    
    /**
     * @var float|null $taskRunMaxCostUsd The taskRunMaxCostUsd property
    */
    private ?float $taskRunMaxCostUsd = null;
    
    /**
     * @var float|null $taskRunMaxMinutes The taskRunMaxMinutes property
    */
    private ?float $taskRunMaxMinutes = null;
    
    /**
     * @var bool|null $tasksProjectEnabled The tasksProjectEnabled property
    */
    private ?bool $tasksProjectEnabled = null;
    
    /**
     * @var string|null $tasksProjectId The tasksProjectId property
    */
    private ?string $tasksProjectId = null;
    
    /**
     * Instantiates a new OrganizationProjectsCeilings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setMaxConcurrentThreads(10);
        $this->setMaxThreadsPerDay(100);
        $this->setTaskRunMaxCostUsd(5);
        $this->setTaskRunMaxMinutes(120);
        $this->setTasksProjectEnabled(true);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationProjectsCeilings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationProjectsCeilings {
        return new OrganizationProjectsCeilings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'maxConcurrentThreads' => fn(ParseNode $n) => $o->setMaxConcurrentThreads($n->getFloatValue()),
            'maxRunningThreads' => fn(ParseNode $n) => $o->setMaxRunningThreads($n->getFloatValue()),
            'maxThreadsPerDay' => fn(ParseNode $n) => $o->setMaxThreadsPerDay($n->getFloatValue()),
            'platformMaxRunningThreads' => fn(ParseNode $n) => $o->setPlatformMaxRunningThreads($n->getFloatValue()),
            'taskRunMaxCostUsd' => fn(ParseNode $n) => $o->setTaskRunMaxCostUsd($n->getFloatValue()),
            'taskRunMaxMinutes' => fn(ParseNode $n) => $o->setTaskRunMaxMinutes($n->getFloatValue()),
            'tasksProjectEnabled' => fn(ParseNode $n) => $o->setTasksProjectEnabled($n->getBooleanValue()),
            'tasksProjectId' => fn(ParseNode $n) => $o->setTasksProjectId($n->getStringValue()),
        ];
    }

    /**
     * Gets the maxConcurrentThreads property value. The maxConcurrentThreads property
     * @return float|null
    */
    public function getMaxConcurrentThreads(): ?float {
        return $this->maxConcurrentThreads;
    }

    /**
     * Gets the maxRunningThreads property value. The maxRunningThreads property
     * @return float|null
    */
    public function getMaxRunningThreads(): ?float {
        return $this->maxRunningThreads;
    }

    /**
     * Gets the maxThreadsPerDay property value. The maxThreadsPerDay property
     * @return float|null
    */
    public function getMaxThreadsPerDay(): ?float {
        return $this->maxThreadsPerDay;
    }

    /**
     * Gets the platformMaxRunningThreads property value. The platformMaxRunningThreads property
     * @return float|null
    */
    public function getPlatformMaxRunningThreads(): ?float {
        return $this->platformMaxRunningThreads;
    }

    /**
     * Gets the taskRunMaxCostUsd property value. The taskRunMaxCostUsd property
     * @return float|null
    */
    public function getTaskRunMaxCostUsd(): ?float {
        return $this->taskRunMaxCostUsd;
    }

    /**
     * Gets the taskRunMaxMinutes property value. The taskRunMaxMinutes property
     * @return float|null
    */
    public function getTaskRunMaxMinutes(): ?float {
        return $this->taskRunMaxMinutes;
    }

    /**
     * Gets the tasksProjectEnabled property value. The tasksProjectEnabled property
     * @return bool|null
    */
    public function getTasksProjectEnabled(): ?bool {
        return $this->tasksProjectEnabled;
    }

    /**
     * Gets the tasksProjectId property value. The tasksProjectId property
     * @return string|null
    */
    public function getTasksProjectId(): ?string {
        return $this->tasksProjectId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('maxConcurrentThreads', $this->getMaxConcurrentThreads());
        $writer->writeFloatValue('maxRunningThreads', $this->getMaxRunningThreads());
        $writer->writeFloatValue('maxThreadsPerDay', $this->getMaxThreadsPerDay());
        $writer->writeFloatValue('taskRunMaxCostUsd', $this->getTaskRunMaxCostUsd());
        $writer->writeFloatValue('taskRunMaxMinutes', $this->getTaskRunMaxMinutes());
        $writer->writeBooleanValue('tasksProjectEnabled', $this->getTasksProjectEnabled());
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
     * Sets the maxConcurrentThreads property value. The maxConcurrentThreads property
     * @param float|null $value Value to set for the maxConcurrentThreads property.
    */
    public function setMaxConcurrentThreads(?float $value): void {
        $this->maxConcurrentThreads = $value;
    }

    /**
     * Sets the maxRunningThreads property value. The maxRunningThreads property
     * @param float|null $value Value to set for the maxRunningThreads property.
    */
    public function setMaxRunningThreads(?float $value): void {
        $this->maxRunningThreads = $value;
    }

    /**
     * Sets the maxThreadsPerDay property value. The maxThreadsPerDay property
     * @param float|null $value Value to set for the maxThreadsPerDay property.
    */
    public function setMaxThreadsPerDay(?float $value): void {
        $this->maxThreadsPerDay = $value;
    }

    /**
     * Sets the platformMaxRunningThreads property value. The platformMaxRunningThreads property
     * @param float|null $value Value to set for the platformMaxRunningThreads property.
    */
    public function setPlatformMaxRunningThreads(?float $value): void {
        $this->platformMaxRunningThreads = $value;
    }

    /**
     * Sets the taskRunMaxCostUsd property value. The taskRunMaxCostUsd property
     * @param float|null $value Value to set for the taskRunMaxCostUsd property.
    */
    public function setTaskRunMaxCostUsd(?float $value): void {
        $this->taskRunMaxCostUsd = $value;
    }

    /**
     * Sets the taskRunMaxMinutes property value. The taskRunMaxMinutes property
     * @param float|null $value Value to set for the taskRunMaxMinutes property.
    */
    public function setTaskRunMaxMinutes(?float $value): void {
        $this->taskRunMaxMinutes = $value;
    }

    /**
     * Sets the tasksProjectEnabled property value. The tasksProjectEnabled property
     * @param bool|null $value Value to set for the tasksProjectEnabled property.
    */
    public function setTasksProjectEnabled(?bool $value): void {
        $this->tasksProjectEnabled = $value;
    }

    /**
     * Sets the tasksProjectId property value. The tasksProjectId property
     * @param string|null $value Value to set for the tasksProjectId property.
    */
    public function setTasksProjectId(?string $value): void {
        $this->tasksProjectId = $value;
    }

}
