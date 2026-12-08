<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class CarrierAppointment implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $aggregateLimit Aggregate limit (if applicable)
    */
    private ?float $aggregateLimit = null;
    
    /**
     * @var string|null $appointmentNumber Carrier-assigned appointment number
    */
    private ?string $appointmentNumber = null;
    
    /**
     * @var CarrierAppointmentAuthority|null $authority Authority flags for this appointment
    */
    private ?CarrierAppointmentAuthority $authority = null;
    
    /**
     * @var CarrierAppointmentBrowserAccess|null $browserAccess ADR 0389 decision 2: this organization's browser sign-in to the carrier portal, used when the quote mode is `browser`.
    */
    private ?CarrierAppointmentBrowserAccess $browserAccess = null;
    
    /**
     * @var CarrierAppointmentCarrierDefaults|null $carrierDefaults Carrier-facing default values injected into API submissions (producer name, AIF, etc.)
    */
    private ?CarrierAppointmentCarrierDefaults $carrierDefaults = null;
    
    /**
     * @var CarrierAppointment_carrierId|null $carrierId Carrier reference for this appointment. When populated (nested under a populated carrier appointment on quotes or policies), this field is the full Carrier; otherwise the id serializes as a string.
    */
    private ?CarrierAppointment_carrierId $carrierId = null;
    
    /**
     * @var float|null $commissionRate Commission rate (percentage)
    */
    private ?float $commissionRate = null;
    
    /**
     * @var DateTime|null $createdAt Creation timestamp
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var DateTime|null $effectiveDate Date when this appointment becomes effective
    */
    private ?DateTime $effectiveDate = null;
    
    /**
     * @var array<string>|null $excludeProductGroupIds ProductGroup IDs to exclude from sellable products. Groups resolve to Product IDs at query time. Excluded products are subtracted from the combined productIds + productGroupIds set.
    */
    private ?array $excludeProductGroupIds = null;
    
    /**
     * @var DateTime|null $expirationDate Date when this appointment expires
    */
    private ?DateTime $expirationDate = null;
    
    /**
     * @var CarrierAppointmentFulfillmentDefaults|null $fulfillmentDefaults Baseline fulfillment defaults (used when no CarrierProductSetting override exists)
    */
    private ?CarrierAppointmentFulfillmentDefaults $fulfillmentDefaults = null;
    
    /**
     * @var float|null $maxTransactionLimit Maximum transaction limit (if applicable)
    */
    private ?float $maxTransactionLimit = null;
    
    /**
     * @var string|null $notes Additional notes about this appointment
    */
    private ?string $notes = null;
    
    /**
     * @var ObjectId|null $organizationId Organization ID that owns this appointment
    */
    private ?ObjectId $organizationId = null;
    
    /**
     * @var string|null $producerCode Carrier-provided producer code for this appointment
    */
    private ?string $producerCode = null;
    
    /**
     * @var array<string>|null $producerUserIds User IDs of producers/agents authorized for this appointment. Used for portal workflows (selecting producer when creating policy).
    */
    private ?array $producerUserIds = null;
    
    /**
     * @var array<string>|null $productGroupIds ProductGroup IDs this appointment covers (group-based selection). Groups resolve to Product IDs at query time. Combined with productIds via OR logic. Both empty = no products authorized.
    */
    private ?array $productGroupIds = null;
    
    /**
     * @var array<string>|null $productIds Product IDs this appointment covers (explicit selection). Combined with productGroupIds via OR logic. Both empty = no products authorized.
    */
    private ?array $productIds = null;
    
    /**
     * @var ObjectId|null $restrictedToUserId If set, this appointment is restricted to a specific user (by user ID)
    */
    private ?ObjectId $restrictedToUserId = null;
    
    /**
     * @var array<string>|null $states US states this appointment covers (empty = all states)
    */
    private ?array $states = null;
    
    /**
     * @var AppointmentStatus|null $status Current status of the appointment
    */
    private ?AppointmentStatus $status = null;
    
    /**
     * @var string|null $underwritingContact Underwriting contact name
    */
    private ?string $underwritingContact = null;
    
    /**
     * @var string|null $underwritingEmail Underwriting contact email
    */
    private ?string $underwritingEmail = null;
    
    /**
     * @var string|null $underwritingPhone Underwriting contact phone
    */
    private ?string $underwritingPhone = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new CarrierAppointment and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setStatus(new AppointmentStatus('active'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CarrierAppointment
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CarrierAppointment {
        return new CarrierAppointment();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the aggregateLimit property value. Aggregate limit (if applicable)
     * @return float|null
    */
    public function getAggregateLimit(): ?float {
        return $this->aggregateLimit;
    }

    /**
     * Gets the appointmentNumber property value. Carrier-assigned appointment number
     * @return string|null
    */
    public function getAppointmentNumber(): ?string {
        return $this->appointmentNumber;
    }

    /**
     * Gets the authority property value. Authority flags for this appointment
     * @return CarrierAppointmentAuthority|null
    */
    public function getAuthority(): ?CarrierAppointmentAuthority {
        return $this->authority;
    }

    /**
     * Gets the browserAccess property value. ADR 0389 decision 2: this organization's browser sign-in to the carrier portal, used when the quote mode is `browser`.
     * @return CarrierAppointmentBrowserAccess|null
    */
    public function getBrowserAccess(): ?CarrierAppointmentBrowserAccess {
        return $this->browserAccess;
    }

    /**
     * Gets the carrierDefaults property value. Carrier-facing default values injected into API submissions (producer name, AIF, etc.)
     * @return CarrierAppointmentCarrierDefaults|null
    */
    public function getCarrierDefaults(): ?CarrierAppointmentCarrierDefaults {
        return $this->carrierDefaults;
    }

    /**
     * Gets the carrierId property value. Carrier reference for this appointment. When populated (nested under a populated carrier appointment on quotes or policies), this field is the full Carrier; otherwise the id serializes as a string.
     * @return CarrierAppointment_carrierId|null
    */
    public function getCarrierId(): ?CarrierAppointment_carrierId {
        return $this->carrierId;
    }

    /**
     * Gets the commissionRate property value. Commission rate (percentage)
     * @return float|null
    */
    public function getCommissionRate(): ?float {
        return $this->commissionRate;
    }

    /**
     * Gets the createdAt property value. Creation timestamp
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * Gets the effectiveDate property value. Date when this appointment becomes effective
     * @return DateTime|null
    */
    public function getEffectiveDate(): ?DateTime {
        return $this->effectiveDate;
    }

    /**
     * Gets the excludeProductGroupIds property value. ProductGroup IDs to exclude from sellable products. Groups resolve to Product IDs at query time. Excluded products are subtracted from the combined productIds + productGroupIds set.
     * @return array<string>|null
    */
    public function getExcludeProductGroupIds(): ?array {
        return $this->excludeProductGroupIds;
    }

    /**
     * Gets the expirationDate property value. Date when this appointment expires
     * @return DateTime|null
    */
    public function getExpirationDate(): ?DateTime {
        return $this->expirationDate;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'aggregateLimit' => fn(ParseNode $n) => $o->setAggregateLimit($n->getFloatValue()),
            'appointmentNumber' => fn(ParseNode $n) => $o->setAppointmentNumber($n->getStringValue()),
            'authority' => fn(ParseNode $n) => $o->setAuthority($n->getObjectValue([CarrierAppointmentAuthority::class, 'createFromDiscriminatorValue'])),
            'browserAccess' => fn(ParseNode $n) => $o->setBrowserAccess($n->getObjectValue([CarrierAppointmentBrowserAccess::class, 'createFromDiscriminatorValue'])),
            'carrierDefaults' => fn(ParseNode $n) => $o->setCarrierDefaults($n->getObjectValue([CarrierAppointmentCarrierDefaults::class, 'createFromDiscriminatorValue'])),
            'carrierId' => fn(ParseNode $n) => $o->setCarrierId($n->getObjectValue([CarrierAppointment_carrierId::class, 'createFromDiscriminatorValue'])),
            'commissionRate' => fn(ParseNode $n) => $o->setCommissionRate($n->getFloatValue()),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'effectiveDate' => fn(ParseNode $n) => $o->setEffectiveDate($n->getDateTimeValue()),
            'excludeProductGroupIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setExcludeProductGroupIds($val);
            },
            'expirationDate' => fn(ParseNode $n) => $o->setExpirationDate($n->getDateTimeValue()),
            'fulfillmentDefaults' => fn(ParseNode $n) => $o->setFulfillmentDefaults($n->getObjectValue([CarrierAppointmentFulfillmentDefaults::class, 'createFromDiscriminatorValue'])),
            'maxTransactionLimit' => fn(ParseNode $n) => $o->setMaxTransactionLimit($n->getFloatValue()),
            'notes' => fn(ParseNode $n) => $o->setNotes($n->getStringValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'producerCode' => fn(ParseNode $n) => $o->setProducerCode($n->getStringValue()),
            'producerUserIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setProducerUserIds($val);
            },
            'productGroupIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setProductGroupIds($val);
            },
            'productIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setProductIds($val);
            },
            'restrictedToUserId' => fn(ParseNode $n) => $o->setRestrictedToUserId($n->getObjectValue([ObjectId::class, 'createFromDiscriminatorValue'])),
            'states' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setStates($val);
            },
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(AppointmentStatus::class)),
            'underwritingContact' => fn(ParseNode $n) => $o->setUnderwritingContact($n->getStringValue()),
            'underwritingEmail' => fn(ParseNode $n) => $o->setUnderwritingEmail($n->getStringValue()),
            'underwritingPhone' => fn(ParseNode $n) => $o->setUnderwritingPhone($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the fulfillmentDefaults property value. Baseline fulfillment defaults (used when no CarrierProductSetting override exists)
     * @return CarrierAppointmentFulfillmentDefaults|null
    */
    public function getFulfillmentDefaults(): ?CarrierAppointmentFulfillmentDefaults {
        return $this->fulfillmentDefaults;
    }

    /**
     * Gets the maxTransactionLimit property value. Maximum transaction limit (if applicable)
     * @return float|null
    */
    public function getMaxTransactionLimit(): ?float {
        return $this->maxTransactionLimit;
    }

    /**
     * Gets the notes property value. Additional notes about this appointment
     * @return string|null
    */
    public function getNotes(): ?string {
        return $this->notes;
    }

    /**
     * Gets the organizationId property value. Organization ID that owns this appointment
     * @return ObjectId|null
    */
    public function getOrganizationId(): ?ObjectId {
        return $this->organizationId;
    }

    /**
     * Gets the producerCode property value. Carrier-provided producer code for this appointment
     * @return string|null
    */
    public function getProducerCode(): ?string {
        return $this->producerCode;
    }

    /**
     * Gets the producerUserIds property value. User IDs of producers/agents authorized for this appointment. Used for portal workflows (selecting producer when creating policy).
     * @return array<string>|null
    */
    public function getProducerUserIds(): ?array {
        return $this->producerUserIds;
    }

    /**
     * Gets the productGroupIds property value. ProductGroup IDs this appointment covers (group-based selection). Groups resolve to Product IDs at query time. Combined with productIds via OR logic. Both empty = no products authorized.
     * @return array<string>|null
    */
    public function getProductGroupIds(): ?array {
        return $this->productGroupIds;
    }

    /**
     * Gets the productIds property value. Product IDs this appointment covers (explicit selection). Combined with productGroupIds via OR logic. Both empty = no products authorized.
     * @return array<string>|null
    */
    public function getProductIds(): ?array {
        return $this->productIds;
    }

    /**
     * Gets the restrictedToUserId property value. If set, this appointment is restricted to a specific user (by user ID)
     * @return ObjectId|null
    */
    public function getRestrictedToUserId(): ?ObjectId {
        return $this->restrictedToUserId;
    }

    /**
     * Gets the states property value. US states this appointment covers (empty = all states)
     * @return array<string>|null
    */
    public function getStates(): ?array {
        return $this->states;
    }

    /**
     * Gets the status property value. Current status of the appointment
     * @return AppointmentStatus|null
    */
    public function getStatus(): ?AppointmentStatus {
        return $this->status;
    }

    /**
     * Gets the underwritingContact property value. Underwriting contact name
     * @return string|null
    */
    public function getUnderwritingContact(): ?string {
        return $this->underwritingContact;
    }

    /**
     * Gets the underwritingEmail property value. Underwriting contact email
     * @return string|null
    */
    public function getUnderwritingEmail(): ?string {
        return $this->underwritingEmail;
    }

    /**
     * Gets the underwritingPhone property value. Underwriting contact phone
     * @return string|null
    */
    public function getUnderwritingPhone(): ?string {
        return $this->underwritingPhone;
    }

    /**
     * Gets the updatedAt property value. Last update timestamp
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
        $writer->writeFloatValue('aggregateLimit', $this->getAggregateLimit());
        $writer->writeStringValue('appointmentNumber', $this->getAppointmentNumber());
        $writer->writeObjectValue('authority', $this->getAuthority());
        $writer->writeObjectValue('browserAccess', $this->getBrowserAccess());
        $writer->writeObjectValue('carrierDefaults', $this->getCarrierDefaults());
        $writer->writeObjectValue('carrierId', $this->getCarrierId());
        $writer->writeFloatValue('commissionRate', $this->getCommissionRate());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeDateTimeValue('effectiveDate', $this->getEffectiveDate());
        $writer->writeCollectionOfPrimitiveValues('excludeProductGroupIds', $this->getExcludeProductGroupIds());
        $writer->writeDateTimeValue('expirationDate', $this->getExpirationDate());
        $writer->writeObjectValue('fulfillmentDefaults', $this->getFulfillmentDefaults());
        $writer->writeFloatValue('maxTransactionLimit', $this->getMaxTransactionLimit());
        $writer->writeStringValue('notes', $this->getNotes());
        $writer->writeObjectValue('organizationId', $this->getOrganizationId());
        $writer->writeStringValue('producerCode', $this->getProducerCode());
        $writer->writeCollectionOfPrimitiveValues('producerUserIds', $this->getProducerUserIds());
        $writer->writeCollectionOfPrimitiveValues('productGroupIds', $this->getProductGroupIds());
        $writer->writeCollectionOfPrimitiveValues('productIds', $this->getProductIds());
        $writer->writeObjectValue('restrictedToUserId', $this->getRestrictedToUserId());
        $writer->writeCollectionOfPrimitiveValues('states', $this->getStates());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('underwritingContact', $this->getUnderwritingContact());
        $writer->writeStringValue('underwritingEmail', $this->getUnderwritingEmail());
        $writer->writeStringValue('underwritingPhone', $this->getUnderwritingPhone());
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
     * Sets the aggregateLimit property value. Aggregate limit (if applicable)
     * @param float|null $value Value to set for the aggregateLimit property.
    */
    public function setAggregateLimit(?float $value): void {
        $this->aggregateLimit = $value;
    }

    /**
     * Sets the appointmentNumber property value. Carrier-assigned appointment number
     * @param string|null $value Value to set for the appointmentNumber property.
    */
    public function setAppointmentNumber(?string $value): void {
        $this->appointmentNumber = $value;
    }

    /**
     * Sets the authority property value. Authority flags for this appointment
     * @param CarrierAppointmentAuthority|null $value Value to set for the authority property.
    */
    public function setAuthority(?CarrierAppointmentAuthority $value): void {
        $this->authority = $value;
    }

    /**
     * Sets the browserAccess property value. ADR 0389 decision 2: this organization's browser sign-in to the carrier portal, used when the quote mode is `browser`.
     * @param CarrierAppointmentBrowserAccess|null $value Value to set for the browserAccess property.
    */
    public function setBrowserAccess(?CarrierAppointmentBrowserAccess $value): void {
        $this->browserAccess = $value;
    }

    /**
     * Sets the carrierDefaults property value. Carrier-facing default values injected into API submissions (producer name, AIF, etc.)
     * @param CarrierAppointmentCarrierDefaults|null $value Value to set for the carrierDefaults property.
    */
    public function setCarrierDefaults(?CarrierAppointmentCarrierDefaults $value): void {
        $this->carrierDefaults = $value;
    }

    /**
     * Sets the carrierId property value. Carrier reference for this appointment. When populated (nested under a populated carrier appointment on quotes or policies), this field is the full Carrier; otherwise the id serializes as a string.
     * @param CarrierAppointment_carrierId|null $value Value to set for the carrierId property.
    */
    public function setCarrierId(?CarrierAppointment_carrierId $value): void {
        $this->carrierId = $value;
    }

    /**
     * Sets the commissionRate property value. Commission rate (percentage)
     * @param float|null $value Value to set for the commissionRate property.
    */
    public function setCommissionRate(?float $value): void {
        $this->commissionRate = $value;
    }

    /**
     * Sets the createdAt property value. Creation timestamp
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the effectiveDate property value. Date when this appointment becomes effective
     * @param DateTime|null $value Value to set for the effectiveDate property.
    */
    public function setEffectiveDate(?DateTime $value): void {
        $this->effectiveDate = $value;
    }

    /**
     * Sets the excludeProductGroupIds property value. ProductGroup IDs to exclude from sellable products. Groups resolve to Product IDs at query time. Excluded products are subtracted from the combined productIds + productGroupIds set.
     * @param array<string>|null $value Value to set for the excludeProductGroupIds property.
    */
    public function setExcludeProductGroupIds(?array $value): void {
        $this->excludeProductGroupIds = $value;
    }

    /**
     * Sets the expirationDate property value. Date when this appointment expires
     * @param DateTime|null $value Value to set for the expirationDate property.
    */
    public function setExpirationDate(?DateTime $value): void {
        $this->expirationDate = $value;
    }

    /**
     * Sets the fulfillmentDefaults property value. Baseline fulfillment defaults (used when no CarrierProductSetting override exists)
     * @param CarrierAppointmentFulfillmentDefaults|null $value Value to set for the fulfillmentDefaults property.
    */
    public function setFulfillmentDefaults(?CarrierAppointmentFulfillmentDefaults $value): void {
        $this->fulfillmentDefaults = $value;
    }

    /**
     * Sets the maxTransactionLimit property value. Maximum transaction limit (if applicable)
     * @param float|null $value Value to set for the maxTransactionLimit property.
    */
    public function setMaxTransactionLimit(?float $value): void {
        $this->maxTransactionLimit = $value;
    }

    /**
     * Sets the notes property value. Additional notes about this appointment
     * @param string|null $value Value to set for the notes property.
    */
    public function setNotes(?string $value): void {
        $this->notes = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID that owns this appointment
     * @param ObjectId|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?ObjectId $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the producerCode property value. Carrier-provided producer code for this appointment
     * @param string|null $value Value to set for the producerCode property.
    */
    public function setProducerCode(?string $value): void {
        $this->producerCode = $value;
    }

    /**
     * Sets the producerUserIds property value. User IDs of producers/agents authorized for this appointment. Used for portal workflows (selecting producer when creating policy).
     * @param array<string>|null $value Value to set for the producerUserIds property.
    */
    public function setProducerUserIds(?array $value): void {
        $this->producerUserIds = $value;
    }

    /**
     * Sets the productGroupIds property value. ProductGroup IDs this appointment covers (group-based selection). Groups resolve to Product IDs at query time. Combined with productIds via OR logic. Both empty = no products authorized.
     * @param array<string>|null $value Value to set for the productGroupIds property.
    */
    public function setProductGroupIds(?array $value): void {
        $this->productGroupIds = $value;
    }

    /**
     * Sets the productIds property value. Product IDs this appointment covers (explicit selection). Combined with productGroupIds via OR logic. Both empty = no products authorized.
     * @param array<string>|null $value Value to set for the productIds property.
    */
    public function setProductIds(?array $value): void {
        $this->productIds = $value;
    }

    /**
     * Sets the restrictedToUserId property value. If set, this appointment is restricted to a specific user (by user ID)
     * @param ObjectId|null $value Value to set for the restrictedToUserId property.
    */
    public function setRestrictedToUserId(?ObjectId $value): void {
        $this->restrictedToUserId = $value;
    }

    /**
     * Sets the states property value. US states this appointment covers (empty = all states)
     * @param array<string>|null $value Value to set for the states property.
    */
    public function setStates(?array $value): void {
        $this->states = $value;
    }

    /**
     * Sets the status property value. Current status of the appointment
     * @param AppointmentStatus|null $value Value to set for the status property.
    */
    public function setStatus(?AppointmentStatus $value): void {
        $this->status = $value;
    }

    /**
     * Sets the underwritingContact property value. Underwriting contact name
     * @param string|null $value Value to set for the underwritingContact property.
    */
    public function setUnderwritingContact(?string $value): void {
        $this->underwritingContact = $value;
    }

    /**
     * Sets the underwritingEmail property value. Underwriting contact email
     * @param string|null $value Value to set for the underwritingEmail property.
    */
    public function setUnderwritingEmail(?string $value): void {
        $this->underwritingEmail = $value;
    }

    /**
     * Sets the underwritingPhone property value. Underwriting contact phone
     * @param string|null $value Value to set for the underwritingPhone property.
    */
    public function setUnderwritingPhone(?string $value): void {
        $this->underwritingPhone = $value;
    }

    /**
     * Sets the updatedAt property value. Last update timestamp
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
