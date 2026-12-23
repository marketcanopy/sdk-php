<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ContactSelection implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $contactIds The contactIds property
    */
    private ?array $contactIds = null;
    
    /**
     * @var string|null $filterId Saved contact view id
    */
    private ?string $filterId = null;
    
    /**
     * @var bool|null $hotLeads Only what the Hot leads list shows
    */
    private ?bool $hotLeads = null;
    
    /**
     * @var string|null $ownerUserId Owner filter: a member id, me or none
    */
    private ?string $ownerUserId = null;
    
    /**
     * @var string|null $search The list search
    */
    private ?string $search = null;
    
    /**
     * Instantiates a new ContactSelection and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactSelection
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactSelection {
        return new ContactSelection();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the contactIds property value. The contactIds property
     * @return array<string>|null
    */
    public function getContactIds(): ?array {
        return $this->contactIds;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'contactIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setContactIds($val);
            },
            'filterId' => fn(ParseNode $n) => $o->setFilterId($n->getStringValue()),
            'hotLeads' => fn(ParseNode $n) => $o->setHotLeads($n->getBooleanValue()),
            'ownerUserId' => fn(ParseNode $n) => $o->setOwnerUserId($n->getStringValue()),
            'search' => fn(ParseNode $n) => $o->setSearch($n->getStringValue()),
        ];
    }

    /**
     * Gets the filterId property value. Saved contact view id
     * @return string|null
    */
    public function getFilterId(): ?string {
        return $this->filterId;
    }

    /**
     * Gets the hotLeads property value. Only what the Hot leads list shows
     * @return bool|null
    */
    public function getHotLeads(): ?bool {
        return $this->hotLeads;
    }

    /**
     * Gets the ownerUserId property value. Owner filter: a member id, me or none
     * @return string|null
    */
    public function getOwnerUserId(): ?string {
        return $this->ownerUserId;
    }

    /**
     * Gets the search property value. The list search
     * @return string|null
    */
    public function getSearch(): ?string {
        return $this->search;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('contactIds', $this->getContactIds());
        $writer->writeStringValue('filterId', $this->getFilterId());
        $writer->writeBooleanValue('hotLeads', $this->getHotLeads());
        $writer->writeStringValue('ownerUserId', $this->getOwnerUserId());
        $writer->writeStringValue('search', $this->getSearch());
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
     * Sets the contactIds property value. The contactIds property
     * @param array<string>|null $value Value to set for the contactIds property.
    */
    public function setContactIds(?array $value): void {
        $this->contactIds = $value;
    }

    /**
     * Sets the filterId property value. Saved contact view id
     * @param string|null $value Value to set for the filterId property.
    */
    public function setFilterId(?string $value): void {
        $this->filterId = $value;
    }

    /**
     * Sets the hotLeads property value. Only what the Hot leads list shows
     * @param bool|null $value Value to set for the hotLeads property.
    */
    public function setHotLeads(?bool $value): void {
        $this->hotLeads = $value;
    }

    /**
     * Sets the ownerUserId property value. Owner filter: a member id, me or none
     * @param string|null $value Value to set for the ownerUserId property.
    */
    public function setOwnerUserId(?string $value): void {
        $this->ownerUserId = $value;
    }

    /**
     * Sets the search property value. The list search
     * @param string|null $value Value to set for the search property.
    */
    public function setSearch(?string $value): void {
        $this->search = $value;
    }

}
