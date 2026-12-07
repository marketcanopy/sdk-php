<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FormLink implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $formSlug The form's slug in its address
    */
    private ?string $formSlug = null;
    
    /**
     * @var string|null $id Form ID
    */
    private ?string $id = null;
    
    /**
     * @var string|null $orgSlug The organization's slug in the form's address
    */
    private ?string $orgSlug = null;
    
    /**
     * @var string|null $title The form's title, or its name
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new FormLink and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FormLink
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FormLink {
        return new FormLink();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'formSlug' => fn(ParseNode $n) => $o->setFormSlug($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'orgSlug' => fn(ParseNode $n) => $o->setOrgSlug($n->getStringValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
        ];
    }

    /**
     * Gets the formSlug property value. The form's slug in its address
     * @return string|null
    */
    public function getFormSlug(): ?string {
        return $this->formSlug;
    }

    /**
     * Gets the id property value. Form ID
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the orgSlug property value. The organization's slug in the form's address
     * @return string|null
    */
    public function getOrgSlug(): ?string {
        return $this->orgSlug;
    }

    /**
     * Gets the title property value. The form's title, or its name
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
        $writer->writeStringValue('formSlug', $this->getFormSlug());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('orgSlug', $this->getOrgSlug());
        $writer->writeStringValue('title', $this->getTitle());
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
     * Sets the formSlug property value. The form's slug in its address
     * @param string|null $value Value to set for the formSlug property.
    */
    public function setFormSlug(?string $value): void {
        $this->formSlug = $value;
    }

    /**
     * Sets the id property value. Form ID
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the orgSlug property value. The organization's slug in the form's address
     * @param string|null $value Value to set for the orgSlug property.
    */
    public function setOrgSlug(?string $value): void {
        $this->orgSlug = $value;
    }

    /**
     * Sets the title property value. The form's title, or its name
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

}
