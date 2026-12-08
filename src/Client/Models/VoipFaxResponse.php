<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class VoipFaxResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $attempts Send attempts made so far
    */
    private ?float $attempts = null;
    
    /**
     * @var string|null $cdrRef CDR of the most recent call leg
    */
    private ?string $cdrRef = null;
    
    /**
     * @var DateTime|null $completedAt When the fax reached a terminal status
    */
    private ?DateTime $completedAt = null;
    
    /**
     * @var string|null $contactId Contact whose fax number this fax was sent to, when one of the organization matched at send
    */
    private ?string $contactId = null;
    
    /**
     * @var string|null $contactName That contact's display name, resolved for the list
    */
    private ?string $contactName = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var VoipFaxResponse_direction|null $direction The direction property
    */
    private ?VoipFaxResponse_direction $direction = null;
    
    /**
     * @var VoipFaxResponse_failureCode|null $failureCode What kind of failure `failureReason` describes: `not_in_service`, `invalid_number` and `not_a_fax` fail on the first attempt; `busy`, `no_answer` and `rejected` are retried. Absent for other failures.
    */
    private ?VoipFaxResponse_failureCode $failureCode = null;
    
    /**
     * @var string|null $failureReason Why the fax did not go through, in the customer's terms. Carries no media server address, gateway or raw ESL reply — that half of the failure is logged, not returned.
    */
    private ?string $failureReason = null;
    
    /**
     * @var string|null $faxAccountRef Fax box this fax belongs to
    */
    private ?string $faxAccountRef = null;
    
    /**
     * @var bool|null $hasDocument Whether a readable PDF exists to open or download yet
    */
    private ?bool $hasDocument = null;
    
    /**
     * @var string|null $id Fax id
    */
    private ?string $id = null;
    
    /**
     * @var string|null $localNumber The box number, as presented on the wire
    */
    private ?string $localNumber = null;
    
    /**
     * @var string|null $organizationId Owning organization id
    */
    private ?string $organizationId = null;
    
    /**
     * @var float|null $pages Pages in the document
    */
    private ?float $pages = null;
    
    /**
     * @var string|null $remoteName Remote caller name when the carrier supplied one
    */
    private ?string $remoteName = null;
    
    /**
     * @var string|null $remoteNumber Far-end number in E.164 (the sender inbound, the recipient outbound)
    */
    private ?string $remoteNumber = null;
    
    /**
     * @var string|null $resultText spandsp result text from the last attempt
    */
    private ?string $resultText = null;
    
    /**
     * @var string|null $senderEmail The address an emailed fax came from (outbound only)
    */
    private ?string $senderEmail = null;
    
    /**
     * @var VoipFaxResponse_source|null $source Where the send was submitted from (outbound only): web, mobile, desktop, api or email
    */
    private ?VoipFaxResponse_source $source = null;
    
    /**
     * @var VoipFaxResponse_status|null $status The status property
    */
    private ?VoipFaxResponse_status $status = null;
    
    /**
     * @var string|null $submittedByUserRef User who submitted the send (outbound only)
    */
    private ?string $submittedByUserRef = null;
    
    /**
     * @var float|null $transferredPages Pages the far end confirmed
    */
    private ?float $transferredPages = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new VoipFaxResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return VoipFaxResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): VoipFaxResponse {
        return new VoipFaxResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the attempts property value. Send attempts made so far
     * @return float|null
    */
    public function getAttempts(): ?float {
        return $this->attempts;
    }

    /**
     * Gets the cdrRef property value. CDR of the most recent call leg
     * @return string|null
    */
    public function getCdrRef(): ?string {
        return $this->cdrRef;
    }

    /**
     * Gets the completedAt property value. When the fax reached a terminal status
     * @return DateTime|null
    */
    public function getCompletedAt(): ?DateTime {
        return $this->completedAt;
    }

    /**
     * Gets the contactId property value. Contact whose fax number this fax was sent to, when one of the organization matched at send
     * @return string|null
    */
    public function getContactId(): ?string {
        return $this->contactId;
    }

    /**
     * Gets the contactName property value. That contact's display name, resolved for the list
     * @return string|null
    */
    public function getContactName(): ?string {
        return $this->contactName;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the direction property value. The direction property
     * @return VoipFaxResponse_direction|null
    */
    public function getDirection(): ?VoipFaxResponse_direction {
        return $this->direction;
    }

    /**
     * Gets the failureCode property value. What kind of failure `failureReason` describes: `not_in_service`, `invalid_number` and `not_a_fax` fail on the first attempt; `busy`, `no_answer` and `rejected` are retried. Absent for other failures.
     * @return VoipFaxResponse_failureCode|null
    */
    public function getFailureCode(): ?VoipFaxResponse_failureCode {
        return $this->failureCode;
    }

    /**
     * Gets the failureReason property value. Why the fax did not go through, in the customer's terms. Carries no media server address, gateway or raw ESL reply — that half of the failure is logged, not returned.
     * @return string|null
    */
    public function getFailureReason(): ?string {
        return $this->failureReason;
    }

    /**
     * Gets the faxAccountRef property value. Fax box this fax belongs to
     * @return string|null
    */
    public function getFaxAccountRef(): ?string {
        return $this->faxAccountRef;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'attempts' => fn(ParseNode $n) => $o->setAttempts($n->getFloatValue()),
            'cdrRef' => fn(ParseNode $n) => $o->setCdrRef($n->getStringValue()),
            'completedAt' => fn(ParseNode $n) => $o->setCompletedAt($n->getDateTimeValue()),
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'contactName' => fn(ParseNode $n) => $o->setContactName($n->getStringValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getEnumValue(VoipFaxResponse_direction::class)),
            'failureCode' => fn(ParseNode $n) => $o->setFailureCode($n->getEnumValue(VoipFaxResponse_failureCode::class)),
            'failureReason' => fn(ParseNode $n) => $o->setFailureReason($n->getStringValue()),
            'faxAccountRef' => fn(ParseNode $n) => $o->setFaxAccountRef($n->getStringValue()),
            'hasDocument' => fn(ParseNode $n) => $o->setHasDocument($n->getBooleanValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'localNumber' => fn(ParseNode $n) => $o->setLocalNumber($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'pages' => fn(ParseNode $n) => $o->setPages($n->getFloatValue()),
            'remoteName' => fn(ParseNode $n) => $o->setRemoteName($n->getStringValue()),
            'remoteNumber' => fn(ParseNode $n) => $o->setRemoteNumber($n->getStringValue()),
            'resultText' => fn(ParseNode $n) => $o->setResultText($n->getStringValue()),
            'senderEmail' => fn(ParseNode $n) => $o->setSenderEmail($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(VoipFaxResponse_source::class)),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(VoipFaxResponse_status::class)),
            'submittedByUserRef' => fn(ParseNode $n) => $o->setSubmittedByUserRef($n->getStringValue()),
            'transferredPages' => fn(ParseNode $n) => $o->setTransferredPages($n->getFloatValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the hasDocument property value. Whether a readable PDF exists to open or download yet
     * @return bool|null
    */
    public function getHasDocument(): ?bool {
        return $this->hasDocument;
    }

    /**
     * Gets the id property value. Fax id
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the localNumber property value. The box number, as presented on the wire
     * @return string|null
    */
    public function getLocalNumber(): ?string {
        return $this->localNumber;
    }

    /**
     * Gets the organizationId property value. Owning organization id
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the pages property value. Pages in the document
     * @return float|null
    */
    public function getPages(): ?float {
        return $this->pages;
    }

    /**
     * Gets the remoteName property value. Remote caller name when the carrier supplied one
     * @return string|null
    */
    public function getRemoteName(): ?string {
        return $this->remoteName;
    }

    /**
     * Gets the remoteNumber property value. Far-end number in E.164 (the sender inbound, the recipient outbound)
     * @return string|null
    */
    public function getRemoteNumber(): ?string {
        return $this->remoteNumber;
    }

    /**
     * Gets the resultText property value. spandsp result text from the last attempt
     * @return string|null
    */
    public function getResultText(): ?string {
        return $this->resultText;
    }

    /**
     * Gets the senderEmail property value. The address an emailed fax came from (outbound only)
     * @return string|null
    */
    public function getSenderEmail(): ?string {
        return $this->senderEmail;
    }

    /**
     * Gets the source property value. Where the send was submitted from (outbound only): web, mobile, desktop, api or email
     * @return VoipFaxResponse_source|null
    */
    public function getSource(): ?VoipFaxResponse_source {
        return $this->source;
    }

    /**
     * Gets the status property value. The status property
     * @return VoipFaxResponse_status|null
    */
    public function getStatus(): ?VoipFaxResponse_status {
        return $this->status;
    }

    /**
     * Gets the submittedByUserRef property value. User who submitted the send (outbound only)
     * @return string|null
    */
    public function getSubmittedByUserRef(): ?string {
        return $this->submittedByUserRef;
    }

    /**
     * Gets the transferredPages property value. Pages the far end confirmed
     * @return float|null
    */
    public function getTransferredPages(): ?float {
        return $this->transferredPages;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        return $this->updatedAt;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('attempts', $this->getAttempts());
        $writer->writeStringValue('cdrRef', $this->getCdrRef());
        $writer->writeDateTimeValue('completedAt', $this->getCompletedAt());
        $writer->writeStringValue('contactId', $this->getContactId());
        $writer->writeStringValue('contactName', $this->getContactName());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeEnumValue('direction', $this->getDirection());
        $writer->writeEnumValue('failureCode', $this->getFailureCode());
        $writer->writeStringValue('failureReason', $this->getFailureReason());
        $writer->writeStringValue('faxAccountRef', $this->getFaxAccountRef());
        $writer->writeBooleanValue('hasDocument', $this->getHasDocument());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('localNumber', $this->getLocalNumber());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeFloatValue('pages', $this->getPages());
        $writer->writeStringValue('remoteName', $this->getRemoteName());
        $writer->writeStringValue('remoteNumber', $this->getRemoteNumber());
        $writer->writeStringValue('resultText', $this->getResultText());
        $writer->writeStringValue('senderEmail', $this->getSenderEmail());
        $writer->writeEnumValue('source', $this->getSource());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('submittedByUserRef', $this->getSubmittedByUserRef());
        $writer->writeFloatValue('transferredPages', $this->getTransferredPages());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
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
     * Sets the attempts property value. Send attempts made so far
     * @param float|null $value Value to set for the attempts property.
    */
    public function setAttempts(?float $value): void {
        $this->attempts = $value;
    }

    /**
     * Sets the cdrRef property value. CDR of the most recent call leg
     * @param string|null $value Value to set for the cdrRef property.
    */
    public function setCdrRef(?string $value): void {
        $this->cdrRef = $value;
    }

    /**
     * Sets the completedAt property value. When the fax reached a terminal status
     * @param DateTime|null $value Value to set for the completedAt property.
    */
    public function setCompletedAt(?DateTime $value): void {
        $this->completedAt = $value;
    }

    /**
     * Sets the contactId property value. Contact whose fax number this fax was sent to, when one of the organization matched at send
     * @param string|null $value Value to set for the contactId property.
    */
    public function setContactId(?string $value): void {
        $this->contactId = $value;
    }

    /**
     * Sets the contactName property value. That contact's display name, resolved for the list
     * @param string|null $value Value to set for the contactName property.
    */
    public function setContactName(?string $value): void {
        $this->contactName = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the direction property value. The direction property
     * @param VoipFaxResponse_direction|null $value Value to set for the direction property.
    */
    public function setDirection(?VoipFaxResponse_direction $value): void {
        $this->direction = $value;
    }

    /**
     * Sets the failureCode property value. What kind of failure `failureReason` describes: `not_in_service`, `invalid_number` and `not_a_fax` fail on the first attempt; `busy`, `no_answer` and `rejected` are retried. Absent for other failures.
     * @param VoipFaxResponse_failureCode|null $value Value to set for the failureCode property.
    */
    public function setFailureCode(?VoipFaxResponse_failureCode $value): void {
        $this->failureCode = $value;
    }

    /**
     * Sets the failureReason property value. Why the fax did not go through, in the customer's terms. Carries no media server address, gateway or raw ESL reply — that half of the failure is logged, not returned.
     * @param string|null $value Value to set for the failureReason property.
    */
    public function setFailureReason(?string $value): void {
        $this->failureReason = $value;
    }

    /**
     * Sets the faxAccountRef property value. Fax box this fax belongs to
     * @param string|null $value Value to set for the faxAccountRef property.
    */
    public function setFaxAccountRef(?string $value): void {
        $this->faxAccountRef = $value;
    }

    /**
     * Sets the hasDocument property value. Whether a readable PDF exists to open or download yet
     * @param bool|null $value Value to set for the hasDocument property.
    */
    public function setHasDocument(?bool $value): void {
        $this->hasDocument = $value;
    }

    /**
     * Sets the id property value. Fax id
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the localNumber property value. The box number, as presented on the wire
     * @param string|null $value Value to set for the localNumber property.
    */
    public function setLocalNumber(?string $value): void {
        $this->localNumber = $value;
    }

    /**
     * Sets the organizationId property value. Owning organization id
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the pages property value. Pages in the document
     * @param float|null $value Value to set for the pages property.
    */
    public function setPages(?float $value): void {
        $this->pages = $value;
    }

    /**
     * Sets the remoteName property value. Remote caller name when the carrier supplied one
     * @param string|null $value Value to set for the remoteName property.
    */
    public function setRemoteName(?string $value): void {
        $this->remoteName = $value;
    }

    /**
     * Sets the remoteNumber property value. Far-end number in E.164 (the sender inbound, the recipient outbound)
     * @param string|null $value Value to set for the remoteNumber property.
    */
    public function setRemoteNumber(?string $value): void {
        $this->remoteNumber = $value;
    }

    /**
     * Sets the resultText property value. spandsp result text from the last attempt
     * @param string|null $value Value to set for the resultText property.
    */
    public function setResultText(?string $value): void {
        $this->resultText = $value;
    }

    /**
     * Sets the senderEmail property value. The address an emailed fax came from (outbound only)
     * @param string|null $value Value to set for the senderEmail property.
    */
    public function setSenderEmail(?string $value): void {
        $this->senderEmail = $value;
    }

    /**
     * Sets the source property value. Where the send was submitted from (outbound only): web, mobile, desktop, api or email
     * @param VoipFaxResponse_source|null $value Value to set for the source property.
    */
    public function setSource(?VoipFaxResponse_source $value): void {
        $this->source = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param VoipFaxResponse_status|null $value Value to set for the status property.
    */
    public function setStatus(?VoipFaxResponse_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the submittedByUserRef property value. User who submitted the send (outbound only)
     * @param string|null $value Value to set for the submittedByUserRef property.
    */
    public function setSubmittedByUserRef(?string $value): void {
        $this->submittedByUserRef = $value;
    }

    /**
     * Sets the transferredPages property value. Pages the far end confirmed
     * @param float|null $value Value to set for the transferredPages property.
    */
    public function setTransferredPages(?float $value): void {
        $this->transferredPages = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
