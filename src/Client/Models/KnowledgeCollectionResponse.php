<?php

namespace MarketCanopy\Sdk\Client\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class KnowledgeCollectionResponse implements AdditionalDataHolder, Parsable 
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
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $docType The doc type the public help center groups it under
    */
    private ?string $docType = null;
    
    /**
     * @var string|null $helpdeskId Helpdesk this collection is scoped to (ref: Helpdesk)
    */
    private ?string $helpdeskId = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $name Display name
    */
    private ?string $name = null;
    
    /**
     * @var float|null $order The order property
    */
    private ?float $order = null;
    
    /**
     * @var HelpPageSeo|null $seo The collection page's search title, description and keywords
    */
    private ?HelpPageSeo $seo = null;
    
    /**
     * @var array<string>|null $sharedWithHelpdeskIds Other helpdesks of the organization that also show this collection
    */
    private ?array $sharedWithHelpdeskIds = null;
    
    /**
     * @var string|null $slug Slug, unique per org
    */
    private ?string $slug = null;
    
    /**
     * @var KnowledgeCollectionResponse_status|null $status The status property
    */
    private ?KnowledgeCollectionResponse_status $status = null;
    
    /**
     * @var DateTime|null $updatedAt The updatedAt property
    */
    private ?DateTime $updatedAt = null;
    
    /**
     * Instantiates a new KnowledgeCollectionResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return KnowledgeCollectionResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): KnowledgeCollectionResponse {
        return new KnowledgeCollectionResponse();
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
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the docType property value. The doc type the public help center groups it under
     * @return string|null
    */
    public function getDocType(): ?string {
        return $this->docType;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'docType' => fn(ParseNode $n) => $o->setDocType($n->getStringValue()),
            'helpdeskId' => fn(ParseNode $n) => $o->setHelpdeskId($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'order' => fn(ParseNode $n) => $o->setOrder($n->getFloatValue()),
            'seo' => fn(ParseNode $n) => $o->setSeo($n->getObjectValue([HelpPageSeo::class, 'createFromDiscriminatorValue'])),
            'sharedWithHelpdeskIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setSharedWithHelpdeskIds($val);
            },
            'slug' => fn(ParseNode $n) => $o->setSlug($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(KnowledgeCollectionResponse_status::class)),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the helpdeskId property value. Helpdesk this collection is scoped to (ref: Helpdesk)
     * @return string|null
    */
    public function getHelpdeskId(): ?string {
        return $this->helpdeskId;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the name property value. Display name
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the order property value. The order property
     * @return float|null
    */
    public function getOrder(): ?float {
        return $this->order;
    }

    /**
     * Gets the seo property value. The collection page's search title, description and keywords
     * @return HelpPageSeo|null
    */
    public function getSeo(): ?HelpPageSeo {
        return $this->seo;
    }

    /**
     * Gets the sharedWithHelpdeskIds property value. Other helpdesks of the organization that also show this collection
     * @return array<string>|null
    */
    public function getSharedWithHelpdeskIds(): ?array {
        return $this->sharedWithHelpdeskIds;
    }

    /**
     * Gets the slug property value. Slug, unique per org
     * @return string|null
    */
    public function getSlug(): ?string {
        return $this->slug;
    }

    /**
     * Gets the status property value. The status property
     * @return KnowledgeCollectionResponse_status|null
    */
    public function getStatus(): ?KnowledgeCollectionResponse_status {
        return $this->status;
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
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('docType', $this->getDocType());
        $writer->writeStringValue('helpdeskId', $this->getHelpdeskId());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('order', $this->getOrder());
        $writer->writeObjectValue('seo', $this->getSeo());
        $writer->writeCollectionOfPrimitiveValues('sharedWithHelpdeskIds', $this->getSharedWithHelpdeskIds());
        $writer->writeStringValue('slug', $this->getSlug());
        $writer->writeEnumValue('status', $this->getStatus());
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
     * Sets the createdAt property value. The createdAt property
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the docType property value. The doc type the public help center groups it under
     * @param string|null $value Value to set for the docType property.
    */
    public function setDocType(?string $value): void {
        $this->docType = $value;
    }

    /**
     * Sets the helpdeskId property value. Helpdesk this collection is scoped to (ref: Helpdesk)
     * @param string|null $value Value to set for the helpdeskId property.
    */
    public function setHelpdeskId(?string $value): void {
        $this->helpdeskId = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the name property value. Display name
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the order property value. The order property
     * @param float|null $value Value to set for the order property.
    */
    public function setOrder(?float $value): void {
        $this->order = $value;
    }

    /**
     * Sets the seo property value. The collection page's search title, description and keywords
     * @param HelpPageSeo|null $value Value to set for the seo property.
    */
    public function setSeo(?HelpPageSeo $value): void {
        $this->seo = $value;
    }

    /**
     * Sets the sharedWithHelpdeskIds property value. Other helpdesks of the organization that also show this collection
     * @param array<string>|null $value Value to set for the sharedWithHelpdeskIds property.
    */
    public function setSharedWithHelpdeskIds(?array $value): void {
        $this->sharedWithHelpdeskIds = $value;
    }

    /**
     * Sets the slug property value. Slug, unique per org
     * @param string|null $value Value to set for the slug property.
    */
    public function setSlug(?string $value): void {
        $this->slug = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param KnowledgeCollectionResponse_status|null $value Value to set for the status property.
    */
    public function setStatus(?KnowledgeCollectionResponse_status $value): void {
        $this->status = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->updatedAt = $value;
    }

}
