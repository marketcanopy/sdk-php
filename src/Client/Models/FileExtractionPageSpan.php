<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class FileExtractionPageSpan implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var float|null $end Exclusive character offset in `markdown` where the page ends.
    */
    private ?float $end = null;
    
    /**
     * @var float|null $page 1-based page number.
    */
    private ?float $page = null;
    
    /**
     * @var float|null $start Inclusive character offset in `markdown` where the page starts.
    */
    private ?float $start = null;
    
    /**
     * Instantiates a new FileExtractionPageSpan and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FileExtractionPageSpan
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FileExtractionPageSpan {
        return new FileExtractionPageSpan();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the end property value. Exclusive character offset in `markdown` where the page ends.
     * @return float|null
    */
    public function getEnd(): ?float {
        return $this->end;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'end' => fn(ParseNode $n) => $o->setEnd($n->getFloatValue()),
            'page' => fn(ParseNode $n) => $o->setPage($n->getFloatValue()),
            'start' => fn(ParseNode $n) => $o->setStart($n->getFloatValue()),
        ];
    }

    /**
     * Gets the page property value. 1-based page number.
     * @return float|null
    */
    public function getPage(): ?float {
        return $this->page;
    }

    /**
     * Gets the start property value. Inclusive character offset in `markdown` where the page starts.
     * @return float|null
    */
    public function getStart(): ?float {
        return $this->start;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeFloatValue('end', $this->getEnd());
        $writer->writeFloatValue('page', $this->getPage());
        $writer->writeFloatValue('start', $this->getStart());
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
     * Sets the end property value. Exclusive character offset in `markdown` where the page ends.
     * @param float|null $value Value to set for the end property.
    */
    public function setEnd(?float $value): void {
        $this->end = $value;
    }

    /**
     * Sets the page property value. 1-based page number.
     * @param float|null $value Value to set for the page property.
    */
    public function setPage(?float $value): void {
        $this->page = $value;
    }

    /**
     * Sets the start property value. Inclusive character offset in `markdown` where the page starts.
     * @param float|null $value Value to set for the start property.
    */
    public function setStart(?float $value): void {
        $this->start = $value;
    }

}
