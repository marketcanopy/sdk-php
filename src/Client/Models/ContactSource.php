<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class ContactSource implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var ContactSource_connection|null $connection Who signs in: each person, the organization once, or nobody
    */
    private ?ContactSource_connection $connection = null;
    
    /**
     * @var string|null $label The plugin's name for the source
    */
    private ?string $label = null;
    
    /**
     * @var string|null $logoSvg The plugin's logo: an SVG document from its package, checked for size and script
    */
    private ?string $logoSvg = null;
    
    /**
     * @var string|null $moduleId The plugin's module: its Settings page connects and reconnects it
    */
    private ?string $moduleId = null;
    
    /**
     * @var string|null $moduleSlug The installed plugin that reads the source
    */
    private ?string $moduleSlug = null;
    
    /**
     * @var ContactSourceSync|null $sync The sync property
    */
    private ?ContactSourceSync $sync = null;
    
    /**
     * Instantiates a new ContactSource and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactSource
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactSource {
        return new ContactSource();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the connection property value. Who signs in: each person, the organization once, or nobody
     * @return ContactSource_connection|null
    */
    public function getConnection(): ?ContactSource_connection {
        return $this->connection;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'connection' => fn(ParseNode $n) => $o->setConnection($n->getEnumValue(ContactSource_connection::class)),
            'label' => fn(ParseNode $n) => $o->setLabel($n->getStringValue()),
            'logoSvg' => fn(ParseNode $n) => $o->setLogoSvg($n->getStringValue()),
            'moduleId' => fn(ParseNode $n) => $o->setModuleId($n->getStringValue()),
            'moduleSlug' => fn(ParseNode $n) => $o->setModuleSlug($n->getStringValue()),
            'sync' => fn(ParseNode $n) => $o->setSync($n->getObjectValue([ContactSourceSync::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the label property value. The plugin's name for the source
     * @return string|null
    */
    public function getLabel(): ?string {
        return $this->label;
    }

    /**
     * Gets the logoSvg property value. The plugin's logo: an SVG document from its package, checked for size and script
     * @return string|null
    */
    public function getLogoSvg(): ?string {
        return $this->logoSvg;
    }

    /**
     * Gets the moduleId property value. The plugin's module: its Settings page connects and reconnects it
     * @return string|null
    */
    public function getModuleId(): ?string {
        return $this->moduleId;
    }

    /**
     * Gets the moduleSlug property value. The installed plugin that reads the source
     * @return string|null
    */
    public function getModuleSlug(): ?string {
        return $this->moduleSlug;
    }

    /**
     * Gets the sync property value. The sync property
     * @return ContactSourceSync|null
    */
    public function getSync(): ?ContactSourceSync {
        return $this->sync;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('connection', $this->getConnection());
        $writer->writeStringValue('label', $this->getLabel());
        $writer->writeStringValue('logoSvg', $this->getLogoSvg());
        $writer->writeStringValue('moduleId', $this->getModuleId());
        $writer->writeStringValue('moduleSlug', $this->getModuleSlug());
        $writer->writeObjectValue('sync', $this->getSync());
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
     * Sets the connection property value. Who signs in: each person, the organization once, or nobody
     * @param ContactSource_connection|null $value Value to set for the connection property.
    */
    public function setConnection(?ContactSource_connection $value): void {
        $this->connection = $value;
    }

    /**
     * Sets the label property value. The plugin's name for the source
     * @param string|null $value Value to set for the label property.
    */
    public function setLabel(?string $value): void {
        $this->label = $value;
    }

    /**
     * Sets the logoSvg property value. The plugin's logo: an SVG document from its package, checked for size and script
     * @param string|null $value Value to set for the logoSvg property.
    */
    public function setLogoSvg(?string $value): void {
        $this->logoSvg = $value;
    }

    /**
     * Sets the moduleId property value. The plugin's module: its Settings page connects and reconnects it
     * @param string|null $value Value to set for the moduleId property.
    */
    public function setModuleId(?string $value): void {
        $this->moduleId = $value;
    }

    /**
     * Sets the moduleSlug property value. The installed plugin that reads the source
     * @param string|null $value Value to set for the moduleSlug property.
    */
    public function setModuleSlug(?string $value): void {
        $this->moduleSlug = $value;
    }

    /**
     * Sets the sync property value. The sync property
     * @param ContactSourceSync|null $value Value to set for the sync property.
    */
    public function setSync(?ContactSourceSync $value): void {
        $this->sync = $value;
    }

}
