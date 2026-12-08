<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OrganizationVerification implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $npn National Producer Number, one to ten digits.
    */
    private ?string $npn = null;
    
    /**
     * @var string|null $reason Why the review rejected the credentials; shown to the agency so it can resubmit.
    */
    private ?string $reason = null;
    
    /**
     * @var DateTime|null $reviewedAt The reviewedAt property
    */
    private ?DateTime $reviewedAt = null;
    
    /**
     * @var string|null $reviewedBy The operator who decided.
    */
    private ?string $reviewedBy = null;
    
    /**
     * @var OrganizationVerification_status|null $status The status property
    */
    private ?OrganizationVerification_status $status = null;
    
    /**
     * @var DateTime|null $submittedAt The submittedAt property
    */
    private ?DateTime $submittedAt = null;
    
    /**
     * @var string|null $submittedBy The user who submitted.
    */
    private ?string $submittedBy = null;
    
    /**
     * Instantiates a new OrganizationVerification and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OrganizationVerification
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OrganizationVerification {
        return new OrganizationVerification();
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
            'npn' => fn(ParseNode $n) => $o->setNpn($n->getStringValue()),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
            'reviewedAt' => fn(ParseNode $n) => $o->setReviewedAt($n->getDateTimeValue()),
            'reviewedBy' => fn(ParseNode $n) => $o->setReviewedBy($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(OrganizationVerification_status::class)),
            'submittedAt' => fn(ParseNode $n) => $o->setSubmittedAt($n->getDateTimeValue()),
            'submittedBy' => fn(ParseNode $n) => $o->setSubmittedBy($n->getStringValue()),
        ];
    }

    /**
     * Gets the npn property value. National Producer Number, one to ten digits.
     * @return string|null
    */
    public function getNpn(): ?string {
        return $this->npn;
    }

    /**
     * Gets the reason property value. Why the review rejected the credentials; shown to the agency so it can resubmit.
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Gets the reviewedAt property value. The reviewedAt property
     * @return DateTime|null
    */
    public function getReviewedAt(): ?DateTime {
        return $this->reviewedAt;
    }

    /**
     * Gets the reviewedBy property value. The operator who decided.
     * @return string|null
    */
    public function getReviewedBy(): ?string {
        return $this->reviewedBy;
    }

    /**
     * Gets the status property value. The status property
     * @return OrganizationVerification_status|null
    */
    public function getStatus(): ?OrganizationVerification_status {
        return $this->status;
    }

    /**
     * Gets the submittedAt property value. The submittedAt property
     * @return DateTime|null
    */
    public function getSubmittedAt(): ?DateTime {
        return $this->submittedAt;
    }

    /**
     * Gets the submittedBy property value. The user who submitted.
     * @return string|null
    */
    public function getSubmittedBy(): ?string {
        return $this->submittedBy;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('npn', $this->getNpn());
        $writer->writeStringValue('reason', $this->getReason());
        $writer->writeDateTimeValue('reviewedAt', $this->getReviewedAt());
        $writer->writeStringValue('reviewedBy', $this->getReviewedBy());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeDateTimeValue('submittedAt', $this->getSubmittedAt());
        $writer->writeStringValue('submittedBy', $this->getSubmittedBy());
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
     * Sets the npn property value. National Producer Number, one to ten digits.
     * @param string|null $value Value to set for the npn property.
    */
    public function setNpn(?string $value): void {
        $this->npn = $value;
    }

    /**
     * Sets the reason property value. Why the review rejected the credentials; shown to the agency so it can resubmit.
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the reviewedAt property value. The reviewedAt property
     * @param DateTime|null $value Value to set for the reviewedAt property.
    */
    public function setReviewedAt(?DateTime $value): void {
        $this->reviewedAt = $value;
    }

    /**
     * Sets the reviewedBy property value. The operator who decided.
     * @param string|null $value Value to set for the reviewedBy property.
    */
    public function setReviewedBy(?string $value): void {
        $this->reviewedBy = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param OrganizationVerification_status|null $value Value to set for the status property.
    */
    public function setStatus(?OrganizationVerification_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the submittedAt property value. The submittedAt property
     * @param DateTime|null $value Value to set for the submittedAt property.
    */
    public function setSubmittedAt(?DateTime $value): void {
        $this->submittedAt = $value;
    }

    /**
     * Sets the submittedBy property value. The user who submitted.
     * @param string|null $value Value to set for the submittedBy property.
    */
    public function setSubmittedBy(?string $value): void {
        $this->submittedBy = $value;
    }

}
