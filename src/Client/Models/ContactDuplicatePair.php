<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ContactDuplicatePair implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ContactResponse|null $contactA The contactA property
    */
    private ?ContactResponse $contactA = null;
    
    /**
     * @var ContactResponse|null $contactB The contactB property
    */
    private ?ContactResponse $contactB = null;
    
    /**
     * @var DateTime|null $createdAt The createdAt property
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var array<ContactDuplicatePair_reasons>|null $reasons The reasons property
    */
    private ?array $reasons = null;
    
    /**
     * @var ContactDuplicatePair_status|null $status The status property
    */
    private ?ContactDuplicatePair_status $status = null;
    
    /**
     * Instantiates a new ContactDuplicatePair and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactDuplicatePair
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactDuplicatePair {
        return new ContactDuplicatePair();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the contactA property value. The contactA property
     * @return ContactResponse|null
    */
    public function getContactA(): ?ContactResponse {
        return $this->contactA;
    }

    /**
     * Gets the contactB property value. The contactB property
     * @return ContactResponse|null
    */
    public function getContactB(): ?ContactResponse {
        return $this->contactB;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        return $this->createdAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'contactA' => fn(ParseNode $n) => $o->setContactA($n->getObjectValue([ContactResponse::class, 'createFromDiscriminatorValue'])),
            'contactB' => fn(ParseNode $n) => $o->setContactB($n->getObjectValue([ContactResponse::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'reasons' => fn(ParseNode $n) => $o->setReasons($n->getCollectionOfEnumValues(ContactDuplicatePair_reasons::class)),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ContactDuplicatePair_status::class)),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the reasons property value. The reasons property
     * @return array<ContactDuplicatePair_reasons>|null
    */
    public function getReasons(): ?array {
        return $this->reasons;
    }

    /**
     * Gets the status property value. The status property
     * @return ContactDuplicatePair_status|null
    */
    public function getStatus(): ?ContactDuplicatePair_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('contactA', $this->getContactA());
        $writer->writeObjectValue('contactB', $this->getContactB());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeCollectionOfEnumValues('reasons', $this->getReasons());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the contactA property value. The contactA property
     * @param ContactResponse|null $value Value to set for the contactA property.
    */
    public function setContactA(?ContactResponse $value): void {
        $this->contactA = $value;
    }

    /**
     * Sets the contactB property value. The contactB property
     * @param ContactResponse|null $value Value to set for the contactB property.
    */
    public function setContactB(?ContactResponse $value): void {
        $this->contactB = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the reasons property value. The reasons property
     * @param array<ContactDuplicatePair_reasons>|null $value Value to set for the reasons property.
    */
    public function setReasons(?array $value): void {
        $this->reasons = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param ContactDuplicatePair_status|null $value Value to set for the status property.
    */
    public function setStatus(?ContactDuplicatePair_status $value): void {
        $this->status = $value;
    }

}
