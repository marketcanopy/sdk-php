<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateActivity implements AdditionalDataHolder, Parsable 
{
    /**
     * @var string|null $activityType Provide this OR activityTypeId (e.g., NOTE)
    */
    private ?string $activityType = null;
    
    /**
     * @var string|null $activityTypeId Provide this OR activityType
    */
    private ?string $activityTypeId = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $body Body (required when resolved activityType == NOTE)
    */
    private ?string $body = null;
    
    /**
     * @var CreateActivityData|null $data The data property
    */
    private ?CreateActivityData $data = null;
    
    /**
     * @var CreateActivity_module|null $module Module context the activity type is checked against. If omitted, a system type of a product line the plan holds is allowed.
    */
    private ?CreateActivity_module $module = null;
    
    /**
     * @var string|null $occurredAt Optional ISO date string (defaults to now)
    */
    private ?string $occurredAt = null;
    
    /**
     * @var string|null $parentId Id of the activity this one replies to. It must be on the same entity, and must not itself be a reply.
    */
    private ?string $parentId = null;
    
    /**
     * @var string|null $refId Referenced entity id
    */
    private ?string $refId = null;
    
    /**
     * @var CreateActivity_refType|null $refType The refType property
    */
    private ?CreateActivity_refType $refType = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new CreateActivity and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateActivity
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateActivity {
        return new CreateActivity();
    }

    /**
     * Gets the activityType property value. Provide this OR activityTypeId (e.g., NOTE)
     * @return string|null
    */
    public function getActivityType(): ?string {
        return $this->activityType;
    }

    /**
     * Gets the activityTypeId property value. Provide this OR activityType
     * @return string|null
    */
    public function getActivityTypeId(): ?string {
        return $this->activityTypeId;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the body property value. Body (required when resolved activityType == NOTE)
     * @return string|null
    */
    public function getBody(): ?string {
        return $this->body;
    }

    /**
     * Gets the data property value. The data property
     * @return CreateActivityData|null
    */
    public function getData(): ?CreateActivityData {
        return $this->data;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'activityType' => fn(ParseNode $n) => $o->setActivityType($n->getStringValue()),
            'activityTypeId' => fn(ParseNode $n) => $o->setActivityTypeId($n->getStringValue()),
            'body' => fn(ParseNode $n) => $o->setBody($n->getStringValue()),
            'data' => fn(ParseNode $n) => $o->setData($n->getObjectValue([CreateActivityData::class, 'createFromDiscriminatorValue'])),
            'module' => fn(ParseNode $n) => $o->setModule($n->getEnumValue(CreateActivity_module::class)),
            'occurredAt' => fn(ParseNode $n) => $o->setOccurredAt($n->getStringValue()),
            'parentId' => fn(ParseNode $n) => $o->setParentId($n->getStringValue()),
            'refId' => fn(ParseNode $n) => $o->setRefId($n->getStringValue()),
            'refType' => fn(ParseNode $n) => $o->setRefType($n->getEnumValue(CreateActivity_refType::class)),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
        ];
    }

    /**
     * Gets the module property value. Module context the activity type is checked against. If omitted, a system type of a product line the plan holds is allowed.
     * @return CreateActivity_module|null
    */
    public function getModule(): ?CreateActivity_module {
        return $this->module;
    }

    /**
     * Gets the occurredAt property value. Optional ISO date string (defaults to now)
     * @return string|null
    */
    public function getOccurredAt(): ?string {
        return $this->occurredAt;
    }

    /**
     * Gets the parentId property value. Id of the activity this one replies to. It must be on the same entity, and must not itself be a reply.
     * @return string|null
    */
    public function getParentId(): ?string {
        return $this->parentId;
    }

    /**
     * Gets the refId property value. Referenced entity id
     * @return string|null
    */
    public function getRefId(): ?string {
        return $this->refId;
    }

    /**
     * Gets the refType property value. The refType property
     * @return CreateActivity_refType|null
    */
    public function getRefType(): ?CreateActivity_refType {
        return $this->refType;
    }

    /**
     * Gets the title property value. The title property
     * @return string|null
    */
    public function getTitle(): ?string {
        return $this->title;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('activityType', $this->getActivityType());
        $writer->writeStringValue('activityTypeId', $this->getActivityTypeId());
        $writer->writeStringValue('body', $this->getBody());
        $writer->writeObjectValue('data', $this->getData());
        $writer->writeEnumValue('module', $this->getModule());
        $writer->writeStringValue('occurredAt', $this->getOccurredAt());
        $writer->writeStringValue('parentId', $this->getParentId());
        $writer->writeStringValue('refId', $this->getRefId());
        $writer->writeEnumValue('refType', $this->getRefType());
        $writer->writeStringValue('title', $this->getTitle());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the activityType property value. Provide this OR activityTypeId (e.g., NOTE)
     * @param string|null $value Value to set for the activityType property.
    */
    public function setActivityType(?string $value): void {
        $this->activityType = $value;
    }

    /**
     * Sets the activityTypeId property value. Provide this OR activityType
     * @param string|null $value Value to set for the activityTypeId property.
    */
    public function setActivityTypeId(?string $value): void {
        $this->activityTypeId = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the body property value. Body (required when resolved activityType == NOTE)
     * @param string|null $value Value to set for the body property.
    */
    public function setBody(?string $value): void {
        $this->body = $value;
    }

    /**
     * Sets the data property value. The data property
     * @param CreateActivityData|null $value Value to set for the data property.
    */
    public function setData(?CreateActivityData $value): void {
        $this->data = $value;
    }

    /**
     * Sets the module property value. Module context the activity type is checked against. If omitted, a system type of a product line the plan holds is allowed.
     * @param CreateActivity_module|null $value Value to set for the module property.
    */
    public function setModule(?CreateActivity_module $value): void {
        $this->module = $value;
    }

    /**
     * Sets the occurredAt property value. Optional ISO date string (defaults to now)
     * @param string|null $value Value to set for the occurredAt property.
    */
    public function setOccurredAt(?string $value): void {
        $this->occurredAt = $value;
    }

    /**
     * Sets the parentId property value. Id of the activity this one replies to. It must be on the same entity, and must not itself be a reply.
     * @param string|null $value Value to set for the parentId property.
    */
    public function setParentId(?string $value): void {
        $this->parentId = $value;
    }

    /**
     * Sets the refId property value. Referenced entity id
     * @param string|null $value Value to set for the refId property.
    */
    public function setRefId(?string $value): void {
        $this->refId = $value;
    }

    /**
     * Sets the refType property value. The refType property
     * @param CreateActivity_refType|null $value Value to set for the refType property.
    */
    public function setRefType(?CreateActivity_refType $value): void {
        $this->refType = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

}
