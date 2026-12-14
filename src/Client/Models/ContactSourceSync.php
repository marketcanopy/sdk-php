<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ContactSourceSync implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $defaultCountry The defaultCountry property
    */
    private ?string $defaultCountry = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $keepInSync The keepInSync property
    */
    private ?bool $keepInSync = null;
    
    /**
     * @var string|null $lastErrorCode The lastErrorCode property
    */
    private ?string $lastErrorCode = null;
    
    /**
     * @var string|null $lastErrorMessage The lastErrorMessage property
    */
    private ?string $lastErrorMessage = null;
    
    /**
     * @var string|null $lastImportId The contact import the last run started
    */
    private ?string $lastImportId = null;
    
    /**
     * @var DateTime|null $lastRunAt The lastRunAt property
    */
    private ?DateTime $lastRunAt = null;
    
    /**
     * @var float|null $lastRunContacts The lastRunContacts property
    */
    private ?float $lastRunContacts = null;
    
    /**
     * @var bool|null $lastRunTruncated The last run stopped at the import's row or size limit
    */
    private ?bool $lastRunTruncated = null;
    
    /**
     * @var string|null $moduleSlug The moduleSlug property
    */
    private ?string $moduleSlug = null;
    
    /**
     * @var array<ContactSourceSync_overwrite>|null $overwrite The overwrite property
    */
    private ?array $overwrite = null;
    
    /**
     * @var string|null $scope Whose connection it reads: `organization` or `person`
    */
    private ?string $scope = null;
    
    /**
     * @var ContactSourceSync_status|null $status The status property
    */
    private ?ContactSourceSync_status $status = null;
    
    /**
     * @var DateTime|null $syncedThrough The next sync reads contacts changed since this instant
    */
    private ?DateTime $syncedThrough = null;
    
    /**
     * @var array<string>|null $tags The tags property
    */
    private ?array $tags = null;
    
    /**
     * Instantiates a new ContactSourceSync and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactSourceSync
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactSourceSync {
        return new ContactSourceSync();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the defaultCountry property value. The defaultCountry property
     * @return string|null
    */
    public function getDefaultCountry(): ?string {
        return $this->defaultCountry;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'defaultCountry' => fn(ParseNode $n) => $o->setDefaultCountry($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'keepInSync' => fn(ParseNode $n) => $o->setKeepInSync($n->getBooleanValue()),
            'lastErrorCode' => fn(ParseNode $n) => $o->setLastErrorCode($n->getStringValue()),
            'lastErrorMessage' => fn(ParseNode $n) => $o->setLastErrorMessage($n->getStringValue()),
            'lastImportId' => fn(ParseNode $n) => $o->setLastImportId($n->getStringValue()),
            'lastRunAt' => fn(ParseNode $n) => $o->setLastRunAt($n->getDateTimeValue()),
            'lastRunContacts' => fn(ParseNode $n) => $o->setLastRunContacts($n->getFloatValue()),
            'lastRunTruncated' => fn(ParseNode $n) => $o->setLastRunTruncated($n->getBooleanValue()),
            'moduleSlug' => fn(ParseNode $n) => $o->setModuleSlug($n->getStringValue()),
            'overwrite' => fn(ParseNode $n) => $o->setOverwrite($n->getCollectionOfEnumValues(ContactSourceSync_overwrite::class)),
            'scope' => fn(ParseNode $n) => $o->setScope($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ContactSourceSync_status::class)),
            'syncedThrough' => fn(ParseNode $n) => $o->setSyncedThrough($n->getDateTimeValue()),
            'tags' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setTags($val);
            },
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
     * Gets the keepInSync property value. The keepInSync property
     * @return bool|null
    */
    public function getKeepInSync(): ?bool {
        return $this->keepInSync;
    }

    /**
     * Gets the lastErrorCode property value. The lastErrorCode property
     * @return string|null
    */
    public function getLastErrorCode(): ?string {
        return $this->lastErrorCode;
    }

    /**
     * Gets the lastErrorMessage property value. The lastErrorMessage property
     * @return string|null
    */
    public function getLastErrorMessage(): ?string {
        return $this->lastErrorMessage;
    }

    /**
     * Gets the lastImportId property value. The contact import the last run started
     * @return string|null
    */
    public function getLastImportId(): ?string {
        return $this->lastImportId;
    }

    /**
     * Gets the lastRunAt property value. The lastRunAt property
     * @return DateTime|null
    */
    public function getLastRunAt(): ?DateTime {
        return $this->lastRunAt;
    }

    /**
     * Gets the lastRunContacts property value. The lastRunContacts property
     * @return float|null
    */
    public function getLastRunContacts(): ?float {
        return $this->lastRunContacts;
    }

    /**
     * Gets the lastRunTruncated property value. The last run stopped at the import's row or size limit
     * @return bool|null
    */
    public function getLastRunTruncated(): ?bool {
        return $this->lastRunTruncated;
    }

    /**
     * Gets the moduleSlug property value. The moduleSlug property
     * @return string|null
    */
    public function getModuleSlug(): ?string {
        return $this->moduleSlug;
    }

    /**
     * Gets the overwrite property value. The overwrite property
     * @return array<ContactSourceSync_overwrite>|null
    */
    public function getOverwrite(): ?array {
        return $this->overwrite;
    }

    /**
     * Gets the scope property value. Whose connection it reads: `organization` or `person`
     * @return string|null
    */
    public function getScope(): ?string {
        return $this->scope;
    }

    /**
     * Gets the status property value. The status property
     * @return ContactSourceSync_status|null
    */
    public function getStatus(): ?ContactSourceSync_status {
        return $this->status;
    }

    /**
     * Gets the syncedThrough property value. The next sync reads contacts changed since this instant
     * @return DateTime|null
    */
    public function getSyncedThrough(): ?DateTime {
        return $this->syncedThrough;
    }

    /**
     * Gets the tags property value. The tags property
     * @return array<string>|null
    */
    public function getTags(): ?array {
        return $this->tags;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('defaultCountry', $this->getDefaultCountry());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('keepInSync', $this->getKeepInSync());
        $writer->writeStringValue('lastErrorCode', $this->getLastErrorCode());
        $writer->writeStringValue('lastErrorMessage', $this->getLastErrorMessage());
        $writer->writeStringValue('lastImportId', $this->getLastImportId());
        $writer->writeDateTimeValue('lastRunAt', $this->getLastRunAt());
        $writer->writeFloatValue('lastRunContacts', $this->getLastRunContacts());
        $writer->writeBooleanValue('lastRunTruncated', $this->getLastRunTruncated());
        $writer->writeStringValue('moduleSlug', $this->getModuleSlug());
        $writer->writeCollectionOfEnumValues('overwrite', $this->getOverwrite());
        $writer->writeStringValue('scope', $this->getScope());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeDateTimeValue('syncedThrough', $this->getSyncedThrough());
        $writer->writeCollectionOfPrimitiveValues('tags', $this->getTags());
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
     * Sets the defaultCountry property value. The defaultCountry property
     * @param string|null $value Value to set for the defaultCountry property.
    */
    public function setDefaultCountry(?string $value): void {
        $this->defaultCountry = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the keepInSync property value. The keepInSync property
     * @param bool|null $value Value to set for the keepInSync property.
    */
    public function setKeepInSync(?bool $value): void {
        $this->keepInSync = $value;
    }

    /**
     * Sets the lastErrorCode property value. The lastErrorCode property
     * @param string|null $value Value to set for the lastErrorCode property.
    */
    public function setLastErrorCode(?string $value): void {
        $this->lastErrorCode = $value;
    }

    /**
     * Sets the lastErrorMessage property value. The lastErrorMessage property
     * @param string|null $value Value to set for the lastErrorMessage property.
    */
    public function setLastErrorMessage(?string $value): void {
        $this->lastErrorMessage = $value;
    }

    /**
     * Sets the lastImportId property value. The contact import the last run started
     * @param string|null $value Value to set for the lastImportId property.
    */
    public function setLastImportId(?string $value): void {
        $this->lastImportId = $value;
    }

    /**
     * Sets the lastRunAt property value. The lastRunAt property
     * @param DateTime|null $value Value to set for the lastRunAt property.
    */
    public function setLastRunAt(?DateTime $value): void {
        $this->lastRunAt = $value;
    }

    /**
     * Sets the lastRunContacts property value. The lastRunContacts property
     * @param float|null $value Value to set for the lastRunContacts property.
    */
    public function setLastRunContacts(?float $value): void {
        $this->lastRunContacts = $value;
    }

    /**
     * Sets the lastRunTruncated property value. The last run stopped at the import's row or size limit
     * @param bool|null $value Value to set for the lastRunTruncated property.
    */
    public function setLastRunTruncated(?bool $value): void {
        $this->lastRunTruncated = $value;
    }

    /**
     * Sets the moduleSlug property value. The moduleSlug property
     * @param string|null $value Value to set for the moduleSlug property.
    */
    public function setModuleSlug(?string $value): void {
        $this->moduleSlug = $value;
    }

    /**
     * Sets the overwrite property value. The overwrite property
     * @param array<ContactSourceSync_overwrite>|null $value Value to set for the overwrite property.
    */
    public function setOverwrite(?array $value): void {
        $this->overwrite = $value;
    }

    /**
     * Sets the scope property value. Whose connection it reads: `organization` or `person`
     * @param string|null $value Value to set for the scope property.
    */
    public function setScope(?string $value): void {
        $this->scope = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param ContactSourceSync_status|null $value Value to set for the status property.
    */
    public function setStatus(?ContactSourceSync_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the syncedThrough property value. The next sync reads contacts changed since this instant
     * @param DateTime|null $value Value to set for the syncedThrough property.
    */
    public function setSyncedThrough(?DateTime $value): void {
        $this->syncedThrough = $value;
    }

    /**
     * Sets the tags property value. The tags property
     * @param array<string>|null $value Value to set for the tags property.
    */
    public function setTags(?array $value): void {
        $this->tags = $value;
    }

}
