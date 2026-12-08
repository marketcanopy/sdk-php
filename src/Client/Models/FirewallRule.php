<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FirewallRule implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<FirewallChannel>|null $channels Channels this rule blocks (ADR 0372). `['all']` means every channel the rule's type is enforced on.
    */
    private ?array $channels = null;
    
    /**
     * @var DateTime|null $createdAt Creation timestamp
    */
    private ?DateTime $createdAt = null;
    
    /**
     * @var string|null $createdBy User who created this record
    */
    private ?string $createdBy = null;
    
    /**
     * @var string|null $description Why this identity was blocked
    */
    private ?string $description = null;
    
    /**
     * @var FirewallRule_direction|null $direction The direction property
    */
    private ?FirewallRule_direction $direction = null;
    
    /**
     * @var bool|null $escapedGlobal Whether this rule applies to every organization
    */
    private ?bool $escapedGlobal = null;
    
    /**
     * @var DateTime|null $expiresAt Automatic-rule expiration; absent means permanent
    */
    private ?DateTime $expiresAt = null;
    
    /**
     * @var float|null $hits Aggregated matching actions
    */
    private ?float $hits = null;
    
    /**
     * @var string|null $id Unique identifier
    */
    private ?string $id = null;
    
    /**
     * @var DateTime|null $lastHitAt Most recent aggregated matching action
    */
    private ?DateTime $lastHitAt = null;
    
    /**
     * @var string|null $organizationId Organization ID (tenant boundary); absent for global rules
    */
    private ?string $organizationId = null;
    
    /**
     * @var FirewallRule_source|null $source The source property
    */
    private ?FirewallRule_source $source = null;
    
    /**
     * @var float|null $triggerErrorCode Error code that created an automatic rule
    */
    private ?float $triggerErrorCode = null;
    
    /**
     * @var FirewallRule_type|null $type The type property
    */
    private ?FirewallRule_type $type = null;
    
    /**
     * @var DateTime|null $updatedAt Last update timestamp
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * @var string|null $updatedBy User who last updated this record
    */
    private ?string $updatedBy = null;
    
    /**
     * @var string|null $value Normalized value. E.164 for phone; lowercased email; canonical IP; Contact ObjectId for contact.
    */
    private ?string $value = null;
    
    /**
     * Instantiates a new FirewallRule and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setDirection(new FirewallRule_direction('both'));
        $this->setEscapedGlobal(false);
        $this->setHits(0);
        $this->setSource(new FirewallRule_source('manual'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FirewallRule
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FirewallRule {
        return new FirewallRule();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the channels property value. Channels this rule blocks (ADR 0372). `['all']` means every channel the rule's type is enforced on.
     * @return array<FirewallChannel>|null
    */
    public function getChannels(): ?array {
        return $this->channels;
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
     * Gets the description property value. Why this identity was blocked
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the direction property value. The direction property
     * @return FirewallRule_direction|null
    */
    public function getDirection(): ?FirewallRule_direction {
        return $this->direction;
    }

    /**
     * Gets the global property value. Whether this rule applies to every organization
     * @return bool|null
    */
    public function getEscapedGlobal(): ?bool {
        return $this->escapedGlobal;
    }

    /**
     * Gets the expiresAt property value. Automatic-rule expiration; absent means permanent
     * @return DateTime|null
    */
    public function getExpiresAt(): ?DateTime {
        return $this->expiresAt;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'channels' => fn(ParseNode $n) => $o->setChannels($n->getCollectionOfEnumValues(FirewallChannel::class)),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'createdBy' => fn(ParseNode $n) => $o->setCreatedBy($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'direction' => fn(ParseNode $n) => $o->setDirection($n->getEnumValue(FirewallRule_direction::class)),
            'global' => fn(ParseNode $n) => $o->setEscapedGlobal($n->getBooleanValue()),
            'expiresAt' => fn(ParseNode $n) => $o->setExpiresAt($n->getDateTimeValue()),
            'hits' => fn(ParseNode $n) => $o->setHits($n->getFloatValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lastHitAt' => fn(ParseNode $n) => $o->setLastHitAt($n->getDateTimeValue()),
            'organizationId' => fn(ParseNode $n) => $o->setOrganizationId($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getEnumValue(FirewallRule_source::class)),
            'triggerErrorCode' => fn(ParseNode $n) => $o->setTriggerErrorCode($n->getFloatValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(FirewallRule_type::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
            'updatedBy' => fn(ParseNode $n) => $o->setUpdatedBy($n->getStringValue()),
            'value' => fn(ParseNode $n) => $o->setValue($n->getStringValue()),
        ];
    }

    /**
     * Gets the hits property value. Aggregated matching actions
     * @return float|null
    */
    public function getHits(): ?float {
        return $this->hits;
    }

    /**
     * Gets the id property value. Unique identifier
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the lastHitAt property value. Most recent aggregated matching action
     * @return DateTime|null
    */
    public function getLastHitAt(): ?DateTime {
        return $this->lastHitAt;
    }

    /**
     * Gets the organizationId property value. Organization ID (tenant boundary); absent for global rules
     * @return string|null
    */
    public function getOrganizationId(): ?string {
        return $this->organizationId;
    }

    /**
     * Gets the source property value. The source property
     * @return FirewallRule_source|null
    */
    public function getSource(): ?FirewallRule_source {
        return $this->source;
    }

    /**
     * Gets the triggerErrorCode property value. Error code that created an automatic rule
     * @return float|null
    */
    public function getTriggerErrorCode(): ?float {
        return $this->triggerErrorCode;
    }

    /**
     * Gets the type property value. The type property
     * @return FirewallRule_type|null
    */
    public function getType(): ?FirewallRule_type {
        return $this->type;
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
     * Gets the value property value. Normalized value. E.164 for phone; lowercased email; canonical IP; Contact ObjectId for contact.
     * @return string|null
    */
    public function getValue(): ?string {
        return $this->value;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfEnumValues('channels', $this->getChannels());
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('createdBy', $this->getCreatedBy());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeEnumValue('direction', $this->getDirection());
        $writer->writeBooleanValue('global', $this->getEscapedGlobal());
        $writer->writeDateTimeValue('expiresAt', $this->getExpiresAt());
        $writer->writeFloatValue('hits', $this->getHits());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeDateTimeValue('lastHitAt', $this->getLastHitAt());
        $writer->writeStringValue('organizationId', $this->getOrganizationId());
        $writer->writeEnumValue('source', $this->getSource());
        $writer->writeFloatValue('triggerErrorCode', $this->getTriggerErrorCode());
        $writer->writeEnumValue('type', $this->getType());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('updatedBy', $this->getUpdatedBy());
        $writer->writeStringValue('value', $this->getValue());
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
     * Sets the channels property value. Channels this rule blocks (ADR 0372). `['all']` means every channel the rule's type is enforced on.
     * @param array<FirewallChannel>|null $value Value to set for the channels property.
    */
    public function setChannels(?array $value): void {
        $this->channels = $value;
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
     * Sets the description property value. Why this identity was blocked
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the direction property value. The direction property
     * @param FirewallRule_direction|null $value Value to set for the direction property.
    */
    public function setDirection(?FirewallRule_direction $value): void {
        $this->direction = $value;
    }

    /**
     * Sets the global property value. Whether this rule applies to every organization
     * @param bool|null $value Value to set for the global property.
    */
    public function setEscapedGlobal(?bool $value): void {
        $this->escapedGlobal = $value;
    }

    /**
     * Sets the expiresAt property value. Automatic-rule expiration; absent means permanent
     * @param DateTime|null $value Value to set for the expiresAt property.
    */
    public function setExpiresAt(?DateTime $value): void {
        $this->expiresAt = $value;
    }

    /**
     * Sets the hits property value. Aggregated matching actions
     * @param float|null $value Value to set for the hits property.
    */
    public function setHits(?float $value): void {
        $this->hits = $value;
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lastHitAt property value. Most recent aggregated matching action
     * @param DateTime|null $value Value to set for the lastHitAt property.
    */
    public function setLastHitAt(?DateTime $value): void {
        $this->lastHitAt = $value;
    }

    /**
     * Sets the organizationId property value. Organization ID (tenant boundary); absent for global rules
     * @param string|null $value Value to set for the organizationId property.
    */
    public function setOrganizationId(?string $value): void {
        $this->organizationId = $value;
    }

    /**
     * Sets the source property value. The source property
     * @param FirewallRule_source|null $value Value to set for the source property.
    */
    public function setSource(?FirewallRule_source $value): void {
        $this->source = $value;
    }

    /**
     * Sets the triggerErrorCode property value. Error code that created an automatic rule
     * @param float|null $value Value to set for the triggerErrorCode property.
    */
    public function setTriggerErrorCode(?float $value): void {
        $this->triggerErrorCode = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param FirewallRule_type|null $value Value to set for the type property.
    */
    public function setType(?FirewallRule_type $value): void {
        $this->type = $value;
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

    /**
     * Sets the value property value. Normalized value. E.164 for phone; lowercased email; canonical IP; Contact ObjectId for contact.
     * @param string|null $value Value to set for the value property.
    */
    public function setValue(?string $value): void {
        $this->value = $value;
    }

}
