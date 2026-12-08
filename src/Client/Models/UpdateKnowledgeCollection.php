<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class UpdateKnowledgeCollection implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $description Short description of the collection
    */
    private ?string $description = null;
    
    /**
     * @var string|null $docType The doc type the public help center groups this collection under: an id of the helpdesk's `docTypes`
    */
    private ?string $docType = null;
    
    /**
     * @var string|null $helpdeskId Helpdesk this collection is scoped to (ref: Helpdesk)
    */
    private ?string $helpdeskId = null;
    
    /**
     * @var string|null $name Display name
    */
    private ?string $name = null;
    
    /**
     * @var float|null $order Ordering weight (ascending) within the Help tab
    */
    private ?float $order = null;
    
    /**
     * @var UpdateKnowledgeCollection_seo|null $seo The page's search title, description and keywords; never its content. null clears it
    */
    private ?UpdateKnowledgeCollection_seo $seo = null;
    
    /**
     * @var array<string>|null $sharedWithHelpdeskIds Other helpdesks of the organization that also show this collection. Needs `helpdeskId`, the home helpdesk whose content agent writes it; the home helpdesk and repeats are dropped.
    */
    private ?array $sharedWithHelpdeskIds = null;
    
    /**
     * @var string|null $slug Slug, unique per org (lowercase, alnum + hyphen)
    */
    private ?string $slug = null;
    
    /**
     * @var UpdateKnowledgeCollection_status|null $status The status property
    */
    private ?UpdateKnowledgeCollection_status $status = null;
    
    /**
     * Instantiates a new UpdateKnowledgeCollection and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setDocType('documentation');
        $this->setOrder(0);
        $this->setStatus(new UpdateKnowledgeCollection_status('active'));
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateKnowledgeCollection
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateKnowledgeCollection {
        return new UpdateKnowledgeCollection();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the description property value. Short description of the collection
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the docType property value. The doc type the public help center groups this collection under: an id of the helpdesk's `docTypes`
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
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'docType' => fn(ParseNode $n) => $o->setDocType($n->getStringValue()),
            'helpdeskId' => fn(ParseNode $n) => $o->setHelpdeskId($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'order' => fn(ParseNode $n) => $o->setOrder($n->getFloatValue()),
            'seo' => fn(ParseNode $n) => $o->setSeo($n->getObjectValue([UpdateKnowledgeCollection_seo::class, 'createFromDiscriminatorValue'])),
            'sharedWithHelpdeskIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setSharedWithHelpdeskIds($val);
            },
            'slug' => fn(ParseNode $n) => $o->setSlug($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(UpdateKnowledgeCollection_status::class)),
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
     * Gets the name property value. Display name
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the order property value. Ordering weight (ascending) within the Help tab
     * @return float|null
    */
    public function getOrder(): ?float {
        return $this->order;
    }

    /**
     * Gets the seo property value. The page's search title, description and keywords; never its content. null clears it
     * @return UpdateKnowledgeCollection_seo|null
    */
    public function getSeo(): ?UpdateKnowledgeCollection_seo {
        return $this->seo;
    }

    /**
     * Gets the sharedWithHelpdeskIds property value. Other helpdesks of the organization that also show this collection. Needs `helpdeskId`, the home helpdesk whose content agent writes it; the home helpdesk and repeats are dropped.
     * @return array<string>|null
    */
    public function getSharedWithHelpdeskIds(): ?array {
        return $this->sharedWithHelpdeskIds;
    }

    /**
     * Gets the slug property value. Slug, unique per org (lowercase, alnum + hyphen)
     * @return string|null
    */
    public function getSlug(): ?string {
        return $this->slug;
    }

    /**
     * Gets the status property value. The status property
     * @return UpdateKnowledgeCollection_status|null
    */
    public function getStatus(): ?UpdateKnowledgeCollection_status {
        return $this->status;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('docType', $this->getDocType());
        $writer->writeStringValue('helpdeskId', $this->getHelpdeskId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('order', $this->getOrder());
        $writer->writeObjectValue('seo', $this->getSeo());
        $writer->writeCollectionOfPrimitiveValues('sharedWithHelpdeskIds', $this->getSharedWithHelpdeskIds());
        $writer->writeStringValue('slug', $this->getSlug());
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
     * Sets the description property value. Short description of the collection
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the docType property value. The doc type the public help center groups this collection under: an id of the helpdesk's `docTypes`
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
     * Sets the name property value. Display name
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the order property value. Ordering weight (ascending) within the Help tab
     * @param float|null $value Value to set for the order property.
    */
    public function setOrder(?float $value): void {
        $this->order = $value;
    }

    /**
     * Sets the seo property value. The page's search title, description and keywords; never its content. null clears it
     * @param UpdateKnowledgeCollection_seo|null $value Value to set for the seo property.
    */
    public function setSeo(?UpdateKnowledgeCollection_seo $value): void {
        $this->seo = $value;
    }

    /**
     * Sets the sharedWithHelpdeskIds property value. Other helpdesks of the organization that also show this collection. Needs `helpdeskId`, the home helpdesk whose content agent writes it; the home helpdesk and repeats are dropped.
     * @param array<string>|null $value Value to set for the sharedWithHelpdeskIds property.
    */
    public function setSharedWithHelpdeskIds(?array $value): void {
        $this->sharedWithHelpdeskIds = $value;
    }

    /**
     * Sets the slug property value. Slug, unique per org (lowercase, alnum + hyphen)
     * @param string|null $value Value to set for the slug property.
    */
    public function setSlug(?string $value): void {
        $this->slug = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param UpdateKnowledgeCollection_status|null $value Value to set for the status property.
    */
    public function setStatus(?UpdateKnowledgeCollection_status $value): void {
        $this->status = $value;
    }

}
