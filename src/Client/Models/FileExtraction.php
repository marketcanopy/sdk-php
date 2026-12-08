<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FileExtraction implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<FileExtractionHeading>|null $headings The headings property
    */
    private ?array $headings = null;
    
    /**
     * @var string|null $markdown The document as normalized markdown. Extracted text, not the original layout.
    */
    private ?string $markdown = null;
    
    /**
     * @var array<FileExtractionPageSpan>|null $pageMap Present only where the source format has pages (PDF).
    */
    private ?array $pageMap = null;
    
    /**
     * Instantiates a new FileExtraction and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FileExtraction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FileExtraction {
        return new FileExtraction();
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
            'headings' => fn(ParseNode $n) => $o->setHeadings($n->getCollectionOfObjectValues([FileExtractionHeading::class, 'createFromDiscriminatorValue'])),
            'markdown' => fn(ParseNode $n) => $o->setMarkdown($n->getStringValue()),
            'pageMap' => fn(ParseNode $n) => $o->setPageMap($n->getCollectionOfObjectValues([FileExtractionPageSpan::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the headings property value. The headings property
     * @return array<FileExtractionHeading>|null
    */
    public function getHeadings(): ?array {
        return $this->headings;
    }

    /**
     * Gets the markdown property value. The document as normalized markdown. Extracted text, not the original layout.
     * @return string|null
    */
    public function getMarkdown(): ?string {
        return $this->markdown;
    }

    /**
     * Gets the pageMap property value. Present only where the source format has pages (PDF).
     * @return array<FileExtractionPageSpan>|null
    */
    public function getPageMap(): ?array {
        return $this->pageMap;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('headings', $this->getHeadings());
        $writer->writeStringValue('markdown', $this->getMarkdown());
        $writer->writeCollectionOfObjectValues('pageMap', $this->getPageMap());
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
     * Sets the headings property value. The headings property
     * @param array<FileExtractionHeading>|null $value Value to set for the headings property.
    */
    public function setHeadings(?array $value): void {
        $this->headings = $value;
    }

    /**
     * Sets the markdown property value. The document as normalized markdown. Extracted text, not the original layout.
     * @param string|null $value Value to set for the markdown property.
    */
    public function setMarkdown(?string $value): void {
        $this->markdown = $value;
    }

    /**
     * Sets the pageMap property value. Present only where the source format has pages (PDF).
     * @param array<FileExtractionPageSpan>|null $value Value to set for the pageMap property.
    */
    public function setPageMap(?array $value): void {
        $this->pageMap = $value;
    }

}
