<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class RecordImportPreview implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var float|null $createdRows The createdRows property
    */
    private ?float $createdRows = null;
    
    /**
     * @var float|null $errorRows The errorRows property
    */
    private ?float $errorRows = null;
    
    /**
     * @var string|null $failureCode The failureCode property
    */
    private ?string $failureCode = null;
    
    /**
     * @var string|null $failureMessage The failureMessage property
    */
    private ?string $failureMessage = null;
    
    /**
     * @var string|null $fileId The fileId property
    */
    private ?string $fileId = null;
    
    /**
     * @var string|null $fileName The fileName property
    */
    private ?string $fileName = null;
    
    /**
     * @var DateTime|null $finishedAt The finishedAt property
    */
    private ?DateTime $finishedAt = null;
    
    /**
     * @var array<string>|null $headers The headers property
    */
    private ?array $headers = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var array<RecordImportPreviewError>|null $previewErrors The previewErrors property
    */
    private ?array $previewErrors = null;
    
    /**
     * @var float|null $previewInvalidRows The previewInvalidRows property
    */
    private ?float $previewInvalidRows = null;
    
    /**
     * @var float|null $previewValidRows The previewValidRows property
    */
    private ?float $previewValidRows = null;
    
    /**
     * @var float|null $processedRows The processedRows property
    */
    private ?float $processedRows = null;
    
    /**
     * @var DateTime|null $queuedAt The queuedAt property
    */
    private ?DateTime $queuedAt = null;
    
    /**
     * @var float|null $skippedRows The skippedRows property
    */
    private ?float $skippedRows = null;
    
    /**
     * @var DateTime|null $startedAt The startedAt property
    */
    private ?DateTime $startedAt = null;
    
    /**
     * @var RecordImportPreview_status|null $status The status property
    */
    private ?RecordImportPreview_status $status = null;
    
    /**
     * @var RecordImportPreview_target|null $target The target property
    */
    private ?RecordImportPreview_target $target = null;
    
    /**
     * @var float|null $totalRows The totalRows property
    */
    private ?float $totalRows = null;
    
    /**
     * @var DateTime|null $undoneAt The undoneAt property
    */
    private ?DateTime $undoneAt = null;
    
    /**
     * @var float|null $undoneRows The undoneRows property
    */
    private ?float $undoneRows = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var float|null $updatedRows Rows that matched and updated a record
    */
    private ?float $updatedRows = null;
    
    /**
     * Instantiates a new RecordImportPreview and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RecordImportPreview
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RecordImportPreview {
        return new RecordImportPreview();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the createdRows property value. The createdRows property
     * @return float|null
    */
    public function getCreatedRows(): ?float {
        return $this->createdRows;
    }

    /**
     * Gets the errorRows property value. The errorRows property
     * @return float|null
    */
    public function getErrorRows(): ?float {
        return $this->errorRows;
    }

    /**
     * Gets the failureCode property value. The failureCode property
     * @return string|null
    */
    public function getFailureCode(): ?string {
        return $this->failureCode;
    }

    /**
     * Gets the failureMessage property value. The failureMessage property
     * @return string|null
    */
    public function getFailureMessage(): ?string {
        return $this->failureMessage;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdRows' => fn(ParseNode $n) => $o->setCreatedRows($n->getFloatValue()),
            'errorRows' => fn(ParseNode $n) => $o->setErrorRows($n->getFloatValue()),
            'failureCode' => fn(ParseNode $n) => $o->setFailureCode($n->getStringValue()),
            'failureMessage' => fn(ParseNode $n) => $o->setFailureMessage($n->getStringValue()),
            'fileId' => fn(ParseNode $n) => $o->setFileId($n->getStringValue()),
            'fileName' => fn(ParseNode $n) => $o->setFileName($n->getStringValue()),
            'finishedAt' => fn(ParseNode $n) => $o->setFinishedAt($n->getDateTimeValue()),
            'headers' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setHeaders($val);
            },
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'previewErrors' => fn(ParseNode $n) => $o->setPreviewErrors($n->getCollectionOfObjectValues([RecordImportPreviewError::class, 'createFromDiscriminatorValue'])),
            'previewInvalidRows' => fn(ParseNode $n) => $o->setPreviewInvalidRows($n->getFloatValue()),
            'previewValidRows' => fn(ParseNode $n) => $o->setPreviewValidRows($n->getFloatValue()),
            'processedRows' => fn(ParseNode $n) => $o->setProcessedRows($n->getFloatValue()),
            'queuedAt' => fn(ParseNode $n) => $o->setQueuedAt($n->getDateTimeValue()),
            'skippedRows' => fn(ParseNode $n) => $o->setSkippedRows($n->getFloatValue()),
            'startedAt' => fn(ParseNode $n) => $o->setStartedAt($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(RecordImportPreview_status::class)),
            'target' => fn(ParseNode $n) => $o->setTarget($n->getEnumValue(RecordImportPreview_target::class)),
            'totalRows' => fn(ParseNode $n) => $o->setTotalRows($n->getFloatValue()),
            'undoneAt' => fn(ParseNode $n) => $o->setUndoneAt($n->getDateTimeValue()),
            'undoneRows' => fn(ParseNode $n) => $o->setUndoneRows($n->getFloatValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedRows' => fn(ParseNode $n) => $o->setUpdatedRows($n->getFloatValue()),
        ];
    }

    /**
     * Gets the fileId property value. The fileId property
     * @return string|null
    */
    public function getFileId(): ?string {
        return $this->fileId;
    }

    /**
     * Gets the fileName property value. The fileName property
     * @return string|null
    */
    public function getFileName(): ?string {
        return $this->fileName;
    }

    /**
     * Gets the finishedAt property value. The finishedAt property
     * @return DateTime|null
    */
    public function getFinishedAt(): ?DateTime {
        return $this->finishedAt;
    }

    /**
     * Gets the headers property value. The headers property
     * @return array<string>|null
    */
    public function getHeaders(): ?array {
        return $this->headers;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the previewErrors property value. The previewErrors property
     * @return array<RecordImportPreviewError>|null
    */
    public function getPreviewErrors(): ?array {
        return $this->previewErrors;
    }

    /**
     * Gets the previewInvalidRows property value. The previewInvalidRows property
     * @return float|null
    */
    public function getPreviewInvalidRows(): ?float {
        return $this->previewInvalidRows;
    }

    /**
     * Gets the previewValidRows property value. The previewValidRows property
     * @return float|null
    */
    public function getPreviewValidRows(): ?float {
        return $this->previewValidRows;
    }

    /**
     * Gets the processedRows property value. The processedRows property
     * @return float|null
    */
    public function getProcessedRows(): ?float {
        return $this->processedRows;
    }

    /**
     * Gets the queuedAt property value. The queuedAt property
     * @return DateTime|null
    */
    public function getQueuedAt(): ?DateTime {
        return $this->queuedAt;
    }

    /**
     * Gets the skippedRows property value. The skippedRows property
     * @return float|null
    */
    public function getSkippedRows(): ?float {
        return $this->skippedRows;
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
     * @return RecordImportPreview_status|null
    */
    public function getStatus(): ?RecordImportPreview_status {
        return $this->status;
    }

    /**
     * Gets the target property value. The target property
     * @return RecordImportPreview_target|null
    */
    public function getTarget(): ?RecordImportPreview_target {
        return $this->target;
    }

    /**
     * Gets the totalRows property value. The totalRows property
     * @return float|null
    */
    public function getTotalRows(): ?float {
        return $this->totalRows;
    }

    /**
     * Gets the undoneAt property value. The undoneAt property
     * @return DateTime|null
    */
    public function getUndoneAt(): ?DateTime {
        return $this->undoneAt;
    }

    /**
     * Gets the undoneRows property value. The undoneRows property
     * @return float|null
    */
    public function getUndoneRows(): ?float {
        return $this->undoneRows;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Gets the updatedRows property value. Rows that matched and updated a record
     * @return float|null
    */
    public function getUpdatedRows(): ?float {
        return $this->updatedRows;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeFloatValue('createdRows', $this->getCreatedRows());
        $writer->writeFloatValue('errorRows', $this->getErrorRows());
        $writer->writeStringValue('failureCode', $this->getFailureCode());
        $writer->writeStringValue('failureMessage', $this->getFailureMessage());
        $writer->writeStringValue('fileId', $this->getFileId());
        $writer->writeStringValue('fileName', $this->getFileName());
        $writer->writeDateTimeValue('finishedAt', $this->getFinishedAt());
        $writer->writeCollectionOfPrimitiveValues('headers', $this->getHeaders());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeCollectionOfObjectValues('previewErrors', $this->getPreviewErrors());
        $writer->writeFloatValue('previewInvalidRows', $this->getPreviewInvalidRows());
        $writer->writeFloatValue('previewValidRows', $this->getPreviewValidRows());
        $writer->writeFloatValue('processedRows', $this->getProcessedRows());
        $writer->writeDateTimeValue('queuedAt', $this->getQueuedAt());
        $writer->writeFloatValue('skippedRows', $this->getSkippedRows());
        $writer->writeDateTimeValue('startedAt', $this->getStartedAt());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeEnumValue('target', $this->getTarget());
        $writer->writeFloatValue('totalRows', $this->getTotalRows());
        $writer->writeDateTimeValue('undoneAt', $this->getUndoneAt());
        $writer->writeFloatValue('undoneRows', $this->getUndoneRows());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeFloatValue('updatedRows', $this->getUpdatedRows());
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
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the createdRows property value. The createdRows property
     * @param float|null $value Value to set for the createdRows property.
    */
    public function setCreatedRows(?float $value): void {
        $this->createdRows = $value;
    }

    /**
     * Sets the errorRows property value. The errorRows property
     * @param float|null $value Value to set for the errorRows property.
    */
    public function setErrorRows(?float $value): void {
        $this->errorRows = $value;
    }

    /**
     * Sets the failureCode property value. The failureCode property
     * @param string|null $value Value to set for the failureCode property.
    */
    public function setFailureCode(?string $value): void {
        $this->failureCode = $value;
    }

    /**
     * Sets the failureMessage property value. The failureMessage property
     * @param string|null $value Value to set for the failureMessage property.
    */
    public function setFailureMessage(?string $value): void {
        $this->failureMessage = $value;
    }

    /**
     * Sets the fileId property value. The fileId property
     * @param string|null $value Value to set for the fileId property.
    */
    public function setFileId(?string $value): void {
        $this->fileId = $value;
    }

    /**
     * Sets the fileName property value. The fileName property
     * @param string|null $value Value to set for the fileName property.
    */
    public function setFileName(?string $value): void {
        $this->fileName = $value;
    }

    /**
     * Sets the finishedAt property value. The finishedAt property
     * @param DateTime|null $value Value to set for the finishedAt property.
    */
    public function setFinishedAt(?DateTime $value): void {
        $this->finishedAt = $value;
    }

    /**
     * Sets the headers property value. The headers property
     * @param array<string>|null $value Value to set for the headers property.
    */
    public function setHeaders(?array $value): void {
        $this->headers = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the previewErrors property value. The previewErrors property
     * @param array<RecordImportPreviewError>|null $value Value to set for the previewErrors property.
    */
    public function setPreviewErrors(?array $value): void {
        $this->previewErrors = $value;
    }

    /**
     * Sets the previewInvalidRows property value. The previewInvalidRows property
     * @param float|null $value Value to set for the previewInvalidRows property.
    */
    public function setPreviewInvalidRows(?float $value): void {
        $this->previewInvalidRows = $value;
    }

    /**
     * Sets the previewValidRows property value. The previewValidRows property
     * @param float|null $value Value to set for the previewValidRows property.
    */
    public function setPreviewValidRows(?float $value): void {
        $this->previewValidRows = $value;
    }

    /**
     * Sets the processedRows property value. The processedRows property
     * @param float|null $value Value to set for the processedRows property.
    */
    public function setProcessedRows(?float $value): void {
        $this->processedRows = $value;
    }

    /**
     * Sets the queuedAt property value. The queuedAt property
     * @param DateTime|null $value Value to set for the queuedAt property.
    */
    public function setQueuedAt(?DateTime $value): void {
        $this->queuedAt = $value;
    }

    /**
     * Sets the skippedRows property value. The skippedRows property
     * @param float|null $value Value to set for the skippedRows property.
    */
    public function setSkippedRows(?float $value): void {
        $this->skippedRows = $value;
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
     * @param RecordImportPreview_status|null $value Value to set for the status property.
    */
    public function setStatus(?RecordImportPreview_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the target property value. The target property
     * @param RecordImportPreview_target|null $value Value to set for the target property.
    */
    public function setTarget(?RecordImportPreview_target $value): void {
        $this->target = $value;
    }

    /**
     * Sets the totalRows property value. The totalRows property
     * @param float|null $value Value to set for the totalRows property.
    */
    public function setTotalRows(?float $value): void {
        $this->totalRows = $value;
    }

    /**
     * Sets the undoneAt property value. The undoneAt property
     * @param DateTime|null $value Value to set for the undoneAt property.
    */
    public function setUndoneAt(?DateTime $value): void {
        $this->undoneAt = $value;
    }

    /**
     * Sets the undoneRows property value. The undoneRows property
     * @param float|null $value Value to set for the undoneRows property.
    */
    public function setUndoneRows(?float $value): void {
        $this->undoneRows = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the updatedRows property value. Rows that matched and updated a record
     * @param float|null $value Value to set for the updatedRows property.
    */
    public function setUpdatedRows(?float $value): void {
        $this->updatedRows = $value;
    }

}
