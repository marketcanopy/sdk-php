<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CdrCrmLogEntry implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var DateTime|null $at When this outcome was written
    */
    private ?DateTime $at = null;
    
    /**
     * @var string|null $label The plugin's name for its CRM
    */
    private ?string $label = null;
    
    /**
     * @var string|null $plugin The plugin that bound the crm role
    */
    private ?string $plugin = null;
    
    /**
     * @var string|null $reason Why it was not logged: 'not_installed', 'not_connected', a role error code, or 'error'
    */
    private ?string $reason = null;
    
    /**
     * @var string|null $recordId The CRM's record id for this call
    */
    private ?string $recordId = null;
    
    /**
     * @var CdrCrmLogEntry_status|null $status The status property
    */
    private ?CdrCrmLogEntry_status $status = null;
    
    /**
     * @var string|null $url Link to the record in the CRM (https)
    */
    private ?string $url = null;
    
    /**
     * Instantiates a new CdrCrmLogEntry and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CdrCrmLogEntry
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CdrCrmLogEntry {
        return new CdrCrmLogEntry();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the at property value. When this outcome was written
     * @return DateTime|null
    */
    public function getAt(): ?DateTime {
        return $this->at;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'at' => fn(ParseNode $n) => $o->setAt($n->getDateTimeValue()),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'plugin' => fn(ParseNode $n) => $o->setPlugin($n->getStringValue()),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
            'recordId' => fn(ParseNode $n) => $o->setRecordId($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(CdrCrmLogEntry_status::class)),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the label property value. The plugin's name for its CRM
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the plugin property value. The plugin that bound the crm role
     * @return string|null
    */
    public function getPlugin(): ?string {
        return $this->plugin;
    }

    /**
     * Gets the reason property value. Why it was not logged: 'not_installed', 'not_connected', a role error code, or 'error'
     * @return string|null
    */
    public function getReason(): ?string {
        return $this->reason;
    }

    /**
     * Gets the recordId property value. The CRM's record id for this call
     * @return string|null
    */
    public function getRecordId(): ?string {
        return $this->recordId;
    }

    /**
     * Gets the status property value. The status property
     * @return CdrCrmLogEntry_status|null
    */
    public function getStatus(): ?CdrCrmLogEntry_status {
        return $this->status;
    }

    /**
     * Gets the url property value. Link to the record in the CRM (https)
     * @return string|null
    */
    public function getUrl(): ?string {
        return $this->url;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('at', $this->getAt());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeStringValue('plugin', $this->getPlugin());
        $writer->writeStringValue('reason', $this->getReason());
        $writer->writeStringValue('recordId', $this->getRecordId());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('url', $this->getUrl());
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
     * Sets the at property value. When this outcome was written
     * @param DateTime|null $value Value to set for the at property.
    */
    public function setAt(?DateTime $value): void {
        $this->at = $value;
    }

    /**
     * Sets the label property value. The plugin's name for its CRM
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the plugin property value. The plugin that bound the crm role
     * @param string|null $value Value to set for the plugin property.
    */
    public function setPlugin(?string $value): void {
        $this->plugin = $value;
    }

    /**
     * Sets the reason property value. Why it was not logged: 'not_installed', 'not_connected', a role error code, or 'error'
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->reason = $value;
    }

    /**
     * Sets the recordId property value. The CRM's record id for this call
     * @param string|null $value Value to set for the recordId property.
    */
    public function setRecordId(?string $value): void {
        $this->recordId = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param CdrCrmLogEntry_status|null $value Value to set for the status property.
    */
    public function setStatus(?CdrCrmLogEntry_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the url property value. Link to the record in the CRM (https)
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->url = $value;
    }

}
