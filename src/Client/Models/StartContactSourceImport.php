<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class StartContactSourceImport implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $defaultCountry Country a phone number without a + prefix is read in
    */
    private ?string $defaultCountry = null;
    
    /**
     * @var bool|null $keepInSync Import again every day, only what changed since the last run. Only for a source that supports it.
    */
    private ?bool $keepInSync = null;
    
    /**
     * @var array<StartContactSourceImport_overwrite>|null $overwrite Fields that replace a value an existing contact already has; every other field only fills blanks
    */
    private ?array $overwrite = null;
    
    /**
     * @var array<string>|null $tags Tag names added to every imported contact
    */
    private ?array $tags = null;
    
    /**
     * Instantiates a new StartContactSourceImport and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setDefaultCountry('US');
        $this->setKeepInSync(false);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return StartContactSourceImport
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): StartContactSourceImport {
        return new StartContactSourceImport();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the defaultCountry property value. Country a phone number without a + prefix is read in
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
            'keepInSync' => fn(ParseNode $n) => $o->setKeepInSync($n->getBooleanValue()),
            'overwrite' => fn(ParseNode $n) => $o->setOverwrite($n->getCollectionOfEnumValues(StartContactSourceImport_overwrite::class)),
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
     * Gets the keepInSync property value. Import again every day, only what changed since the last run. Only for a source that supports it.
     * @return bool|null
    */
    public function getKeepInSync(): ?bool {
        return $this->keepInSync;
    }

    /**
     * Gets the overwrite property value. Fields that replace a value an existing contact already has; every other field only fills blanks
     * @return array<StartContactSourceImport_overwrite>|null
    */
    public function getOverwrite(): ?array {
        return $this->overwrite;
    }

    /**
     * Gets the tags property value. Tag names added to every imported contact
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
        $writer->writeBooleanValue('keepInSync', $this->getKeepInSync());
        $writer->writeCollectionOfEnumValues('overwrite', $this->getOverwrite());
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
     * Sets the defaultCountry property value. Country a phone number without a + prefix is read in
     * @param string|null $value Value to set for the defaultCountry property.
    */
    public function setDefaultCountry(?string $value): void {
        $this->defaultCountry = $value;
    }

    /**
     * Sets the keepInSync property value. Import again every day, only what changed since the last run. Only for a source that supports it.
     * @param bool|null $value Value to set for the keepInSync property.
    */
    public function setKeepInSync(?bool $value): void {
        $this->keepInSync = $value;
    }

    /**
     * Sets the overwrite property value. Fields that replace a value an existing contact already has; every other field only fills blanks
     * @param array<StartContactSourceImport_overwrite>|null $value Value to set for the overwrite property.
    */
    public function setOverwrite(?array $value): void {
        $this->overwrite = $value;
    }

    /**
     * Sets the tags property value. Tag names added to every imported contact
     * @param array<string>|null $value Value to set for the tags property.
    */
    public function setTags(?array $value): void {
        $this->tags = $value;
    }

}
