<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ContactListJob implements AdditionalDataHolder, Parsable 
{
    /**
     * @var ContactListJob_action|null $action The action property
    */
    private ?ContactListJob_action $action = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $completedAt The completedAt property
    */
    private ?DateTime $completedAt = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $downloadUrl Export: a short-lived download URL, once completed
    */
    private ?string $downloadUrl = null;
    
    /**
     * @var float|null $failed The failed property
    */
    private ?float $failed = null;
    
    /**
     * @var string|null $failureReason The failureReason property
    */
    private ?string $failureReason = null;
    
    /**
     * @var array<ContactListJobFailure>|null $failures The failures property
    */
    private ?array $failures = null;
    
    /**
     * @var string|null $fileId Export: the CSV's File id
    */
    private ?string $fileId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var ContactListJob_kind|null $kind The kind property
    */
    private ?ContactListJob_kind $kind = null;
    
    /**
     * @var float|null $processed The processed property
    */
    private ?float $processed = null;
    
    /**
     * @var ContactListJob_status|null $status The status property
    */
    private ?ContactListJob_status $status = null;
    
    /**
     * @var float|null $succeeded The succeeded property
    */
    private ?float $succeeded = null;
    
    /**
     * @var float|null $total Contacts selected
    */
    private ?float $total = null;
    
    /**
     * Instantiates a new ContactListJob and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactListJob
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactListJob {
        return new ContactListJob();
    }

    /**
     * Gets the action property value. The action property
     * @return ContactListJob_action|null
    */
    public function getAction(): ?ContactListJob_action {
        return $this->action;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the completedAt property value. The completedAt property
     * @return DateTime|null
    */
    public function getCompletedAt(): ?DateTime {
        return $this->completedAt;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the downloadUrl property value. Export: a short-lived download URL, once completed
     * @return string|null
    */
    public function getDownloadUrl(): ?string {
        return $this->downloadUrl;
    }

    /**
     * Gets the failed property value. The failed property
     * @return float|null
    */
    public function getFailed(): ?float {
        return $this->failed;
    }

    /**
     * Gets the failureReason property value. The failureReason property
     * @return string|null
    */
    public function getFailureReason(): ?string {
        return $this->failureReason;
    }

    /**
     * Gets the failures property value. The failures property
     * @return array<ContactListJobFailure>|null
    */
    public function getFailures(): ?array {
        return $this->failures;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'action' => fn(ParseNode $n) => $o->setAction($n->getEnumValue(ContactListJob_action::class)),
            'completedAt' => fn(ParseNode $n) => $o->setCompletedAt($n->getDateTimeValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'downloadUrl' => fn(ParseNode $n) => $o->setDownloadUrl($n->getStringValue()),
            'failed' => fn(ParseNode $n) => $o->setFailed($n->getFloatValue()),
            'failureReason' => fn(ParseNode $n) => $o->setFailureReason($n->getStringValue()),
            'failures' => fn(ParseNode $n) => $o->setFailures($n->getCollectionOfObjectValues([ContactListJobFailure::class, 'createFromDiscriminatorValue'])),
            'fileId' => fn(ParseNode $n) => $o->setFileId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(ContactListJob_kind::class)),
            'processed' => fn(ParseNode $n) => $o->setProcessed($n->getFloatValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ContactListJob_status::class)),
            'succeeded' => fn(ParseNode $n) => $o->setSucceeded($n->getFloatValue()),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getFloatValue()),
        ];
    }

    /**
     * Gets the fileId property value. Export: the CSV's File id
     * @return string|null
    */
    public function getFileId(): ?string {
        return $this->fileId;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the kind property value. The kind property
     * @return ContactListJob_kind|null
    */
    public function getKind(): ?ContactListJob_kind {
        return $this->kind;
    }

    /**
     * Gets the processed property value. The processed property
     * @return float|null
    */
    public function getProcessed(): ?float {
        return $this->processed;
    }

    /**
     * Gets the status property value. The status property
     * @return ContactListJob_status|null
    */
    public function getStatus(): ?ContactListJob_status {
        return $this->status;
    }

    /**
     * Gets the succeeded property value. The succeeded property
     * @return float|null
    */
    public function getSucceeded(): ?float {
        return $this->succeeded;
    }

    /**
     * Gets the total property value. Contacts selected
     * @return float|null
    */
    public function getTotal(): ?float {
        return $this->total;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('action', $this->getAction());
        $writer->writeDateTimeValue('completedAt', $this->getCompletedAt());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('downloadUrl', $this->getDownloadUrl());
        $writer->writeFloatValue('failed', $this->getFailed());
        $writer->writeStringValue('failureReason', $this->getFailureReason());
        $writer->writeCollectionOfObjectValues('failures', $this->getFailures());
        $writer->writeStringValue('fileId', $this->getFileId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeFloatValue('processed', $this->getProcessed());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeFloatValue('succeeded', $this->getSucceeded());
        $writer->writeFloatValue('total', $this->getTotal());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the action property value. The action property
     * @param ContactListJob_action|null $value Value to set for the action property.
    */
    public function setAction(?ContactListJob_action $value): void {
        $this->action = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the completedAt property value. The completedAt property
     * @param DateTime|null $value Value to set for the completedAt property.
    */
    public function setCompletedAt(?DateTime $value): void {
        $this->completedAt = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the downloadUrl property value. Export: a short-lived download URL, once completed
     * @param string|null $value Value to set for the downloadUrl property.
    */
    public function setDownloadUrl(?string $value): void {
        $this->downloadUrl = $value;
    }

    /**
     * Sets the failed property value. The failed property
     * @param float|null $value Value to set for the failed property.
    */
    public function setFailed(?float $value): void {
        $this->failed = $value;
    }

    /**
     * Sets the failureReason property value. The failureReason property
     * @param string|null $value Value to set for the failureReason property.
    */
    public function setFailureReason(?string $value): void {
        $this->failureReason = $value;
    }

    /**
     * Sets the failures property value. The failures property
     * @param array<ContactListJobFailure>|null $value Value to set for the failures property.
    */
    public function setFailures(?array $value): void {
        $this->failures = $value;
    }

    /**
     * Sets the fileId property value. Export: the CSV's File id
     * @param string|null $value Value to set for the fileId property.
    */
    public function setFileId(?string $value): void {
        $this->fileId = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the kind property value. The kind property
     * @param ContactListJob_kind|null $value Value to set for the kind property.
    */
    public function setKind(?ContactListJob_kind $value): void {
        $this->kind = $value;
    }

    /**
     * Sets the processed property value. The processed property
     * @param float|null $value Value to set for the processed property.
    */
    public function setProcessed(?float $value): void {
        $this->processed = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param ContactListJob_status|null $value Value to set for the status property.
    */
    public function setStatus(?ContactListJob_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the succeeded property value. The succeeded property
     * @param float|null $value Value to set for the succeeded property.
    */
    public function setSucceeded(?float $value): void {
        $this->succeeded = $value;
    }

    /**
     * Sets the total property value. Contacts selected
     * @param float|null $value Value to set for the total property.
    */
    public function setTotal(?float $value): void {
        $this->total = $value;
    }

}
