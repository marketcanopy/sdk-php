<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class Submission implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $applicationId Application ID to submit
    */
    private ?string $applicationId = null;
    
    /**
     * @var array<string>|null $carrierAppointmentIds Carrier Appointment IDs to submit to
    */
    private ?array $carrierAppointmentIds = null;
    
    /**
     * @var DateTime|null $completedAt When the submission was completed
    */
    private ?DateTime $completedAt = null;
    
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
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var string|null $organizationId Organization ID (tenant boundary)
    */
    private ?string $organizationId = null;
    
    /**
     * @var array<SubmissionCarrierResult>|null $results Per-carrier results (quote generation outcomes)
    */
    private ?array $results = null;
    
    /**
     * @var Submission_status|null $status The status property
    */
    private ?Submission_status $status = null;
    
    /**
     * @var Submission_submissionMethod|null $submissionMethod How this submission was created (api, email, link, manual, browser)
    */
    private ?Submission_submissionMethod $submissionMethod = null;
    
    /**
     * @var DateTime|null $submittedAt When the submission was submitted
    */
    private ?DateTime $submittedAt = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * Instantiates a new Submission and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setDeleted(false);
        $this->setStatus(new Submission_status('draft'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Submission
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Submission {
        return new Submission();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the applicationId property value. Application ID to submit
     * @return string|null
    */
    public function getApplicationId(): ?string {
        return $this->applicationId;
    }

    /**
     * Gets the carrierAppointmentIds property value. Carrier Appointment IDs to submit to
     * @return array<string>|null
    */
    public function getCarrierAppointmentIds(): ?array {
        return $this->carrierAppointmentIds;
    }

    /**
     * Gets the completedAt property value. When the submission was completed
     * @return DateTime|null
    */
    public function getCompletedAt(): ?DateTime {
        return $this->completedAt;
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'applicationId' => fn(ParseNode $n) => $o->setApplicationId($n->getStringValue()),
            'carrierAppointmentIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setCarrierAppointmentIds($val);
            },
            'completedAt' => fn(ParseNode $n) => $o->setCompletedAt($n->getDateTimeValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'deleted' => fn(ParseNode $n) => $o->setDeleted($n->getBooleanValue()),
            'deletedAt' => fn(ParseNode $n) => $o->setDeletedAt($n->getDateTimeValue()),
            'deletedBy' => fn(ParseNode $n) => $o->setDeletedBy($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'results' => fn(ParseNode $n) => $o->setResults($n->getCollectionOfObjectValues([SubmissionCarrierResult::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(Submission_status::class)),
            'submissionMethod' => fn(ParseNode $n) => $o->setSubmissionMethod($n->getEnumValue(Submission_submissionMethod::class)),
            'submittedAt' => fn(ParseNode $n) => $o->setSubmittedAt($n->getDateTimeValue()),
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
     * Gets the organizationId property value. Organization ID (tenant boundary)
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the results property value. Per-carrier results (quote generation outcomes)
     * @return array<SubmissionCarrierResult>|null
    */
    public function getResults(): ?array {
        return $this->results;
    }

    /**
     * Gets the status property value. The status property
     * @return Submission_status|null
    */
    public function getStatus(): ?Submission_status {
        return $this->status;
    }

    /**
     * Gets the submissionMethod property value. How this submission was created (api, email, link, manual, browser)
     * @return Submission_submissionMethod|null
    */
    public function getSubmissionMethod(): ?Submission_submissionMethod {
        return $this->submissionMethod;
    }

    /**
     * Gets the submittedAt property value. When the submission was submitted
     * @return DateTime|null
    */
    public function getSubmittedAt(): ?DateTime {
        return $this->submittedAt;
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
        $writer->writeStringValue('applicationId', $this->getApplicationId());
        $writer->writeCollectionOfPrimitiveValues('carrierAppointmentIds', $this->getCarrierAppointmentIds());
        $writer->writeDateTimeValue('completedAt', $this->getCompletedAt());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeBooleanValue('deleted', $this->getDeleted());
        $writer->writeDateTimeValue('deletedAt', $this->getDeletedAt());
        $writer->writeStringValue('deletedBy', $this->getDeletedBy());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeCollectionOfObjectValues('results', $this->getResults());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeEnumValue('submissionMethod', $this->getSubmissionMethod());
        $writer->writeDateTimeValue('submittedAt', $this->getSubmittedAt());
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
     * Sets the applicationId property value. Application ID to submit
     * @param string|null $value Value to set for the applicationId property.
    */
    public function setApplicationId(?string $value): void {
        $this->applicationId = $value;
    }

    /**
     * Sets the carrierAppointmentIds property value. Carrier Appointment IDs to submit to
     * @param array<string>|null $value Value to set for the carrierAppointmentIds property.
    */
    public function setCarrierAppointmentIds(?array $value): void {
        $this->carrierAppointmentIds = $value;
    }

    /**
     * Sets the completedAt property value. When the submission was completed
     * @param DateTime|null $value Value to set for the completedAt property.
    */
    public function setCompletedAt(?DateTime $value): void {
        $this->completedAt = $value;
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
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID (tenant boundary)
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the results property value. Per-carrier results (quote generation outcomes)
     * @param array<SubmissionCarrierResult>|null $value Value to set for the results property.
    */
    public function setResults(?array $value): void {
        $this->results = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param Submission_status|null $value Value to set for the status property.
    */
    public function setStatus(?Submission_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the submissionMethod property value. How this submission was created (api, email, link, manual, browser)
     * @param Submission_submissionMethod|null $value Value to set for the submissionMethod property.
    */
    public function setSubmissionMethod(?Submission_submissionMethod $value): void {
        $this->submissionMethod = $value;
    }

    /**
     * Sets the submittedAt property value. When the submission was submitted
     * @param DateTime|null $value Value to set for the submittedAt property.
    */
    public function setSubmittedAt(?DateTime $value): void {
        $this->submittedAt = $value;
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
