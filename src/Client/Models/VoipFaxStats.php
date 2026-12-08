<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipFaxStats implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var VoipFaxAllowance|null $allowance The plan's included fax pages this period. The counts and pages above cover the same period when the organization has a plan, and all time otherwise.
    */
    private ?VoipFaxAllowance $allowance = null;
    
    /**
     * @var float|null $failedCount Sends that ran out of attempts
    */
    private ?float $failedCount = null;
    
    /**
     * @var float|null $inboundPages Pages received
    */
    private ?float $inboundPages = null;
    
    /**
     * @var float|null $outboundPages Pages sent
    */
    private ?float $outboundPages = null;
    
    /**
     * @var float|null $purchasedPagesRemaining Pages left on the organization's credit packs (ADR 0405 decision 10), drawn after the plan's included pages. Zero without packs.
    */
    private ?float $purchasedPagesRemaining = null;
    
    /**
     * @var float|null $receivedCount Faxes received (inbound, completed)
    */
    private ?float $receivedCount = null;
    
    /**
     * @var float|null $sentCount Faxes sent (outbound, delivered)
    */
    private ?float $sentCount = null;
    
    /**
     * @var float|null $totalCount Received plus sent. Excludes failures and faxes in flight.
    */
    private ?float $totalCount = null;
    
    /**
     * @var float|null $totalPages Inbound plus outbound pages — what this box drew from the plan.
    */
    private ?float $totalPages = null;
    
    /**
     * Instantiates a new VoipFaxStats and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipFaxStats
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipFaxStats {
        return new VoipFaxStats();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the allowance property value. The plan's included fax pages this period. The counts and pages above cover the same period when the organization has a plan, and all time otherwise.
     * @return VoipFaxAllowance|null
    */
    public function getAllowance(): ?VoipFaxAllowance {
        return $this->allowance;
    }

    /**
     * Gets the failedCount property value. Sends that ran out of attempts
     * @return float|null
    */
    public function getFailedCount(): ?float {
        return $this->failedCount;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'allowance' => fn(ParseNode $n) => $o->setAllowance($n->getObjectValue([VoipFaxAllowance::class, 'createFromDiscriminatorValue'])),
            'failedCount' => fn(ParseNode $n) => $o->setFailedCount($n->getFloatValue()),
            'inboundPages' => fn(ParseNode $n) => $o->setInboundPages($n->getFloatValue()),
            'outboundPages' => fn(ParseNode $n) => $o->setOutboundPages($n->getFloatValue()),
            'purchasedPagesRemaining' => fn(ParseNode $n) => $o->setPurchasedPagesRemaining($n->getFloatValue()),
            'receivedCount' => fn(ParseNode $n) => $o->setReceivedCount($n->getFloatValue()),
            'sentCount' => fn(ParseNode $n) => $o->setSentCount($n->getFloatValue()),
            'totalCount' => fn(ParseNode $n) => $o->setTotalCount($n->getFloatValue()),
            'totalPages' => fn(ParseNode $n) => $o->setTotalPages($n->getFloatValue()),
        ];
    }

    /**
     * Gets the inboundPages property value. Pages received
     * @return float|null
    */
    public function getInboundPages(): ?float {
        return $this->inboundPages;
    }

    /**
     * Gets the outboundPages property value. Pages sent
     * @return float|null
    */
    public function getOutboundPages(): ?float {
        return $this->outboundPages;
    }

    /**
     * Gets the purchasedPagesRemaining property value. Pages left on the organization's credit packs (ADR 0405 decision 10), drawn after the plan's included pages. Zero without packs.
     * @return float|null
    */
    public function getPurchasedPagesRemaining(): ?float {
        return $this->purchasedPagesRemaining;
    }

    /**
     * Gets the receivedCount property value. Faxes received (inbound, completed)
     * @return float|null
    */
    public function getReceivedCount(): ?float {
        return $this->receivedCount;
    }

    /**
     * Gets the sentCount property value. Faxes sent (outbound, delivered)
     * @return float|null
    */
    public function getSentCount(): ?float {
        return $this->sentCount;
    }

    /**
     * Gets the totalCount property value. Received plus sent. Excludes failures and faxes in flight.
     * @return float|null
    */
    public function getTotalCount(): ?float {
        return $this->totalCount;
    }

    /**
     * Gets the totalPages property value. Inbound plus outbound pages — what this box drew from the plan.
     * @return float|null
    */
    public function getTotalPages(): ?float {
        return $this->totalPages;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('allowance', $this->getAllowance());
        $writer->writeFloatValue('failedCount', $this->getFailedCount());
        $writer->writeFloatValue('inboundPages', $this->getInboundPages());
        $writer->writeFloatValue('outboundPages', $this->getOutboundPages());
        $writer->writeFloatValue('purchasedPagesRemaining', $this->getPurchasedPagesRemaining());
        $writer->writeFloatValue('receivedCount', $this->getReceivedCount());
        $writer->writeFloatValue('sentCount', $this->getSentCount());
        $writer->writeFloatValue('totalCount', $this->getTotalCount());
        $writer->writeFloatValue('totalPages', $this->getTotalPages());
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
     * Sets the allowance property value. The plan's included fax pages this period. The counts and pages above cover the same period when the organization has a plan, and all time otherwise.
     * @param VoipFaxAllowance|null $value Value to set for the allowance property.
    */
    public function setAllowance(?VoipFaxAllowance $value): void {
        $this->allowance = $value;
    }

    /**
     * Sets the failedCount property value. Sends that ran out of attempts
     * @param float|null $value Value to set for the failedCount property.
    */
    public function setFailedCount(?float $value): void {
        $this->failedCount = $value;
    }

    /**
     * Sets the inboundPages property value. Pages received
     * @param float|null $value Value to set for the inboundPages property.
    */
    public function setInboundPages(?float $value): void {
        $this->inboundPages = $value;
    }

    /**
     * Sets the outboundPages property value. Pages sent
     * @param float|null $value Value to set for the outboundPages property.
    */
    public function setOutboundPages(?float $value): void {
        $this->outboundPages = $value;
    }

    /**
     * Sets the purchasedPagesRemaining property value. Pages left on the organization's credit packs (ADR 0405 decision 10), drawn after the plan's included pages. Zero without packs.
     * @param float|null $value Value to set for the purchasedPagesRemaining property.
    */
    public function setPurchasedPagesRemaining(?float $value): void {
        $this->purchasedPagesRemaining = $value;
    }

    /**
     * Sets the receivedCount property value. Faxes received (inbound, completed)
     * @param float|null $value Value to set for the receivedCount property.
    */
    public function setReceivedCount(?float $value): void {
        $this->receivedCount = $value;
    }

    /**
     * Sets the sentCount property value. Faxes sent (outbound, delivered)
     * @param float|null $value Value to set for the sentCount property.
    */
    public function setSentCount(?float $value): void {
        $this->sentCount = $value;
    }

    /**
     * Sets the totalCount property value. Received plus sent. Excludes failures and faxes in flight.
     * @param float|null $value Value to set for the totalCount property.
    */
    public function setTotalCount(?float $value): void {
        $this->totalCount = $value;
    }

    /**
     * Sets the totalPages property value. Inbound plus outbound pages — what this box drew from the plan.
     * @param float|null $value Value to set for the totalPages property.
    */
    public function setTotalPages(?float $value): void {
        $this->totalPages = $value;
    }

}
