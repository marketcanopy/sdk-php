<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class TicketSlaResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var bool|null $breached True once any target was missed
    */
    private ?bool $breached = null;
    
    /**
     * @var TicketSlaResponse_clock|null $clock The clock property
    */
    private ?TicketSlaResponse_clock $clock = null;
    
    /**
     * @var TicketSlaMetricResponse|null $firstResponse The firstResponse property
    */
    private ?TicketSlaMetricResponse $firstResponse = null;
    
    /**
     * @var TicketSlaMetricResponse|null $nextResponse The nextResponse property
    */
    private ?TicketSlaMetricResponse $nextResponse = null;
    
    /**
     * @var bool|null $paused The paused property
    */
    private ?bool $paused = null;
    
    /**
     * @var string|null $pausedReason The pausedReason property
    */
    private ?string $pausedReason = null;
    
    /**
     * @var string|null $policyId The policyId property
    */
    private ?string $policyId = null;
    
    /**
     * @var string|null $policyName The policyName property
    */
    private ?string $policyName = null;
    
    /**
     * @var TicketSlaMetricResponse|null $resolution The resolution property
    */
    private ?TicketSlaMetricResponse $resolution = null;
    
    /**
     * Instantiates a new TicketSlaResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TicketSlaResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TicketSlaResponse {
        return new TicketSlaResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the breached property value. True once any target was missed
     * @return bool|null
    */
    public function getBreached(): ?bool {
        return $this->breached;
    }

    /**
     * Gets the clock property value. The clock property
     * @return TicketSlaResponse_clock|null
    */
    public function getClock(): ?TicketSlaResponse_clock {
        return $this->clock;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'breached' => fn(ParseNode $n) => $o->setBreached($n->getBooleanValue()),
            'clock' => fn(ParseNode $n) => $o->setClock($n->getEnumValue(TicketSlaResponse_clock::class)),
            'firstResponse' => fn(ParseNode $n) => $o->setFirstResponse($n->getObjectValue([TicketSlaMetricResponse::class, 'createFromDiscriminatorValue'])),
            'nextResponse' => fn(ParseNode $n) => $o->setNextResponse($n->getObjectValue([TicketSlaMetricResponse::class, 'createFromDiscriminatorValue'])),
            'paused' => fn(ParseNode $n) => $o->setPaused($n->getBooleanValue()),
            'pausedReason' => fn(ParseNode $n) => $o->setPausedReason($n->getStringValue()),
            'policyId' => fn(ParseNode $n) => $o->setPolicyId($n->getStringValue()),
            'policyName' => fn(ParseNode $n) => $o->setPolicyName($n->getStringValue()),
            'resolution' => fn(ParseNode $n) => $o->setResolution($n->getObjectValue([TicketSlaMetricResponse::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the firstResponse property value. The firstResponse property
     * @return TicketSlaMetricResponse|null
    */
    public function getFirstResponse(): ?TicketSlaMetricResponse {
        return $this->firstResponse;
    }

    /**
     * Gets the nextResponse property value. The nextResponse property
     * @return TicketSlaMetricResponse|null
    */
    public function getNextResponse(): ?TicketSlaMetricResponse {
        return $this->nextResponse;
    }

    /**
     * Gets the paused property value. The paused property
     * @return bool|null
    */
    public function getPaused(): ?bool {
        return $this->paused;
    }

    /**
     * Gets the pausedReason property value. The pausedReason property
     * @return string|null
    */
    public function getPausedReason(): ?string {
        return $this->pausedReason;
    }

    /**
     * Gets the policyId property value. The policyId property
     * @return string|null
    */
    public function getPolicyId(): ?string {
        return $this->policyId;
    }

    /**
     * Gets the policyName property value. The policyName property
     * @return string|null
    */
    public function getPolicyName(): ?string {
        return $this->policyName;
    }

    /**
     * Gets the resolution property value. The resolution property
     * @return TicketSlaMetricResponse|null
    */
    public function getResolution(): ?TicketSlaMetricResponse {
        return $this->resolution;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('breached', $this->getBreached());
        $writer->writeEnumValue('clock', $this->getClock());
        $writer->writeObjectValue('firstResponse', $this->getFirstResponse());
        $writer->writeObjectValue('nextResponse', $this->getNextResponse());
        $writer->writeBooleanValue('paused', $this->getPaused());
        $writer->writeStringValue('pausedReason', $this->getPausedReason());
        $writer->writeStringValue('policyId', $this->getPolicyId());
        $writer->writeStringValue('policyName', $this->getPolicyName());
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
     * Sets the breached property value. True once any target was missed
     * @param bool|null $value Value to set for the breached property.
    */
    public function setBreached(?bool $value): void {
        $this->breached = $value;
    }

    /**
     * Sets the clock property value. The clock property
     * @param TicketSlaResponse_clock|null $value Value to set for the clock property.
    */
    public function setClock(?TicketSlaResponse_clock $value): void {
        $this->clock = $value;
    }

    /**
     * Sets the firstResponse property value. The firstResponse property
     * @param TicketSlaMetricResponse|null $value Value to set for the firstResponse property.
    */
    public function setFirstResponse(?TicketSlaMetricResponse $value): void {
        $this->firstResponse = $value;
    }

    /**
     * Sets the nextResponse property value. The nextResponse property
     * @param TicketSlaMetricResponse|null $value Value to set for the nextResponse property.
    */
    public function setNextResponse(?TicketSlaMetricResponse $value): void {
        $this->nextResponse = $value;
    }

    /**
     * Sets the paused property value. The paused property
     * @param bool|null $value Value to set for the paused property.
    */
    public function setPaused(?bool $value): void {
        $this->paused = $value;
    }

    /**
     * Sets the pausedReason property value. The pausedReason property
     * @param string|null $value Value to set for the pausedReason property.
    */
    public function setPausedReason(?string $value): void {
        $this->pausedReason = $value;
    }

    /**
     * Sets the policyId property value. The policyId property
     * @param string|null $value Value to set for the policyId property.
    */
    public function setPolicyId(?string $value): void {
        $this->policyId = $value;
    }

    /**
     * Sets the policyName property value. The policyName property
     * @param string|null $value Value to set for the policyName property.
    */
    public function setPolicyName(?string $value): void {
        $this->policyName = $value;
    }

    /**
     * Sets the resolution property value. The resolution property
     * @param TicketSlaMetricResponse|null $value Value to set for the resolution property.
    */
    public function setResolution(?TicketSlaMetricResponse $value): void {
        $this->resolution = $value;
    }

}
