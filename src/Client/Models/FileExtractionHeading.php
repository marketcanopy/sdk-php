<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FileExtractionHeading implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<FileExtractionHeading>|null $children The headings nested beneath this one.
    */
    private ?array $children = null;
    
    /**
     * @var float|null $level Markdown heading level, 1-6.
    */
    private ?float $level = null;
    
    /**
     * @var float|null $offset Character offset in `markdown` where this heading's line begins.
    */
    private ?float $offset = null;
    
    /**
     * @var string|null $title The title property
    */
    private ?string $title = null;
    
    /**
     * Instantiates a new FileExtractionHeading and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FileExtractionHeading
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FileExtractionHeading {
        return new FileExtractionHeading();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the children property value. The headings nested beneath this one.
     * @return array<FileExtractionHeading>|null
    */
    public function getChildren(): ?array {
        return $this->children;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'children' => fn(ParseNode $n) => $o->setChildren($n->getCollectionOfObjectValues([FileExtractionHeading::class, 'createFromDiscriminatorValue'])),
            'level' => fn(ParseNode $n) => $o->setLevel($n->getFloatValue()),
            'offset' => fn(ParseNode $n) => $o->setOffset($n->getFloatValue()),
            'title' => fn(ParseNode $n) => $o->setTitle($n->getStringValue()),
        ];
    }

    /**
     * Gets the level property value. Markdown heading level, 1-6.
     * @return float|null
    */
    public function getLevel(): ?float {
        return $this->level;
    }

    /**
     * Gets the offset property value. Character offset in `markdown` where this heading's line begins.
     * @return float|null
    */
    public function getOffset(): ?float {
        return $this->offset;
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
        $writer->writeCollectionOfObjectValues('children', $this->getChildren());
        $writer->writeFloatValue('level', $this->getLevel());
        $writer->writeFloatValue('offset', $this->getOffset());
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
     * Sets the children property value. The headings nested beneath this one.
     * @param array<FileExtractionHeading>|null $value Value to set for the children property.
    */
    public function setChildren(?array $value): void {
        $this->children = $value;
    }

    /**
     * Sets the level property value. Markdown heading level, 1-6.
     * @param float|null $value Value to set for the level property.
    */
    public function setLevel(?float $value): void {
        $this->level = $value;
    }

    /**
     * Sets the offset property value. Character offset in `markdown` where this heading's line begins.
     * @param float|null $value Value to set for the offset property.
    */
    public function setOffset(?float $value): void {
        $this->offset = $value;
    }

    /**
     * Sets the title property value. The title property
     * @param string|null $value Value to set for the title property.
    */
    public function setTitle(?string $value): void {
        $this->title = $value;
    }

}
