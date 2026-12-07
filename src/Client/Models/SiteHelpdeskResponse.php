<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SiteHelpdeskResponse implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $basePath The basePath property
    */
    private ?string $basePath = null;
    
    /**
     * @var string|null $helpdeskId The helpdesk served on this site (id)
    */
    private ?string $helpdeskId = null;
    
    /**
     * @var string|null $menuLabel The menuLabel property
    */
    private ?string $menuLabel = null;
    
    /**
     * @var SiteHelpdeskResponse_menuPosition|null $menuPosition The menuPosition property
    */
    private ?SiteHelpdeskResponse_menuPosition $menuPosition = null;
    
    /**
     * @var bool|null $showInMenu The showInMenu property
    */
    private ?bool $showInMenu = null;
    
    /**
     * Instantiates a new SiteHelpdeskResponse and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SiteHelpdeskResponse
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SiteHelpdeskResponse {
        return new SiteHelpdeskResponse();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the basePath property value. The basePath property
     * @return string|null
    */
    public function getBasePath(): ?string {
        return $this->basePath;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'basePath' => fn(ParseNode $n) => $o->setBasePath($n->getStringValue()),
            'helpdeskId' => fn(ParseNode $n) => $o->setHelpdeskId($n->getStringValue()),
            'menuLabel' => fn(ParseNode $n) => $o->setMenuLabel($n->getStringValue()),
            'menuPosition' => fn(ParseNode $n) => $o->setMenuPosition($n->getEnumValue(SiteHelpdeskResponse_menuPosition::class)),
            'showInMenu' => fn(ParseNode $n) => $o->setShowInMenu($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the helpdeskId property value. The helpdesk served on this site (id)
     * @return string|null
    */
    public function getHelpdeskId(): ?string {
        return $this->helpdeskId;
    }

    /**
     * Gets the menuLabel property value. The menuLabel property
     * @return string|null
    */
    public function getMenuLabel(): ?string {
        return $this->menuLabel;
    }

    /**
     * Gets the menuPosition property value. The menuPosition property
     * @return SiteHelpdeskResponse_menuPosition|null
    */
    public function getMenuPosition(): ?SiteHelpdeskResponse_menuPosition {
        return $this->menuPosition;
    }

    /**
     * Gets the showInMenu property value. The showInMenu property
     * @return bool|null
    */
    public function getShowInMenu(): ?bool {
        return $this->showInMenu;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('basePath', $this->getBasePath());
        $writer->writeStringValue('helpdeskId', $this->getHelpdeskId());
        $writer->writeStringValue('menuLabel', $this->getMenuLabel());
        $writer->writeEnumValue('menuPosition', $this->getMenuPosition());
        $writer->writeBooleanValue('showInMenu', $this->getShowInMenu());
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
     * Sets the basePath property value. The basePath property
     * @param string|null $value Value to set for the basePath property.
    */
    public function setBasePath(?string $value): void {
        $this->basePath = $value;
    }

    /**
     * Sets the helpdeskId property value. The helpdesk served on this site (id)
     * @param string|null $value Value to set for the helpdeskId property.
    */
    public function setHelpdeskId(?string $value): void {
        $this->helpdeskId = $value;
    }

    /**
     * Sets the menuLabel property value. The menuLabel property
     * @param string|null $value Value to set for the menuLabel property.
    */
    public function setMenuLabel(?string $value): void {
        $this->menuLabel = $value;
    }

    /**
     * Sets the menuPosition property value. The menuPosition property
     * @param SiteHelpdeskResponse_menuPosition|null $value Value to set for the menuPosition property.
    */
    public function setMenuPosition(?SiteHelpdeskResponse_menuPosition $value): void {
        $this->menuPosition = $value;
    }

    /**
     * Sets the showInMenu property value. The showInMenu property
     * @param bool|null $value Value to set for the showInMenu property.
    */
    public function setShowInMenu(?bool $value): void {
        $this->showInMenu = $value;
    }

}
