<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteIndexNowRunResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $error Error message when status is "error"
    */
    private ?string $error = null;
    
    /**
     * @var DateTime|null $finishedAt The finishedAt property
    */
    private ?DateTime $finishedAt = null;
    
    /**
     * @var DateTime|null $startedAt The startedAt property
    */
    private ?DateTime $startedAt = null;
    
    /**
     * @var SiteIndexNowRunResponse_status|null $status The status property
    */
    private ?SiteIndexNowRunResponse_status $status = null;
    
    /**
     * @var float|null $urlCount URLs submitted to IndexNow in this run
    */
    private ?float $urlCount = null;
    
    /**
     * Instantiates a new SiteIndexNowRunResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteIndexNowRunResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteIndexNowRunResponse {
        return new SiteIndexNowRunResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the error property value. Error message when status is "error"
     * @return string|null
    */
    public function getError(): ?string {
        return $this->error;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'error' => fn(ParseNode $n) => $o->setError($n->getStringValue()),
            'finishedAt' => fn(ParseNode $n) => $o->setFinishedAt($n->getDateTimeValue()),
            'startedAt' => fn(ParseNode $n) => $o->setStartedAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(SiteIndexNowRunResponse_status::class)),
            'urlCount' => fn(ParseNode $n) => $o->setUrlCount($n->getFloatValue()),
        ];
    }

    /**
     * Gets the finishedAt property value. The finishedAt property
     * @return DateTime|null
    */
    public function getFinishedAt(): ?DateTime {
        return $this->finishedAt;
    }

    /**
     * Gets the startedAt property value. The startedAt property
     * @return DateTime|null
    */
    public function getStartedAt(): ?DateTime {
        return $this->startedAt;
    }

    /**
     * Gets the status property value. The status property
     * @return SiteIndexNowRunResponse_status|null
    */
    public function getStatus(): ?SiteIndexNowRunResponse_status {
        return $this->status;
    }

    /**
     * Gets the urlCount property value. URLs submitted to IndexNow in this run
     * @return float|null
    */
    public function getUrlCount(): ?float {
        return $this->urlCount;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('error', $this->getError());
        $writer->writeDateTimeValue('finishedAt', $this->getFinishedAt());
        $writer->writeDateTimeValue('startedAt', $this->getStartedAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeFloatValue('urlCount', $this->getUrlCount());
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
     * Sets the error property value. Error message when status is "error"
     * @param string|null $value Value to set for the error property.
    */
    public function setError(?string $value): void {
        $this->error = $value;
    }

    /**
     * Sets the finishedAt property value. The finishedAt property
     * @param DateTime|null $value Value to set for the finishedAt property.
    */
    public function setFinishedAt(?DateTime $value): void {
        $this->finishedAt = $value;
    }

    /**
     * Sets the startedAt property value. The startedAt property
     * @param DateTime|null $value Value to set for the startedAt property.
    */
    public function setStartedAt(?DateTime $value): void {
        $this->startedAt = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param SiteIndexNowRunResponse_status|null $value Value to set for the status property.
    */
    public function setStatus(?SiteIndexNowRunResponse_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the urlCount property value. URLs submitted to IndexNow in this run
     * @param float|null $value Value to set for the urlCount property.
    */
    public function setUrlCount(?float $value): void {
        $this->urlCount = $value;
    }

}
