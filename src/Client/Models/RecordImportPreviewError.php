<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class RecordImportPreviewError implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var RecordImportPreviewError_category|null $category The category property
    */
    private ?RecordImportPreviewError_category $category = null;
    
    /**
     * @var string|null $code The code property
    */
    private ?string $code = null;
    
    /**
     * @var string|null $field The field property
    */
    private ?string $field = null;
    
    /**
     * @var string|null $message The message property
    */
    private ?string $message = null;
    
    /**
     * @var float|null $rowNumber The rowNumber property
    */
    private ?float $rowNumber = null;
    
    /**
     * @var float|null $sourceLine The sourceLine property
    */
    private ?float $sourceLine = null;
    
    /**
     * @var string|null $value The value property
    */
    private ?string $value = null;
    
    /**
     * Instantiates a new RecordImportPreviewError and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return RecordImportPreviewError
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): RecordImportPreviewError {
        return new RecordImportPreviewError();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the category property value. The category property
     * @return RecordImportPreviewError_category|null
    */
    public function getCategory(): ?RecordImportPreviewError_category {
        return $this->category;
    }

    /**
     * Gets the code property value. The code property
     * @return string|null
    */
    public function getCode(): ?string {
        return $this->code;
    }

    /**
     * Gets the field property value. The field property
     * @return string|null
    */
    public function getField(): ?string {
        return $this->field;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'category' => fn(ParseNode $n) => $o->setCategory($n->getEnumValue(RecordImportPreviewError_category::class)),
            'code' => fn(ParseNode $n) => $o->setCode($n->getStringValue()),
            'field' => fn(ParseNode $n) => $o->setField($n->getStringValue()),
            'message' => fn(ParseNode $n) => $o->setMessage($n->getStringValue()),
            'rowNumber' => fn(ParseNode $n) => $o->setRowNumber($n->getFloatValue()),
            'sourceLine' => fn(ParseNode $n) => $o->setSourceLine($n->getFloatValue()),
            'value' => fn(ParseNode $n) => $o->setValue($n->getStringValue()),
        ];
    }

    /**
     * Gets the message property value. The message property
     * @return string|null
    */
    public function getMessage(): ?string {
        return $this->message;
    }

    /**
     * Gets the rowNumber property value. The rowNumber property
     * @return float|null
    */
    public function getRowNumber(): ?float {
        return $this->rowNumber;
    }

    /**
     * Gets the sourceLine property value. The sourceLine property
     * @return float|null
    */
    public function getSourceLine(): ?float {
        return $this->sourceLine;
    }

    /**
     * Gets the value property value. The value property
     * @return string|null
    */
    public function getValue(): ?string {
        return $this->value;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('category', $this->getCategory());
        $writer->writeStringValue('code', $this->getCode());
        $writer->writeStringValue('field', $this->getField());
        $writer->writeStringValue('message', $this->getMessage());
        $writer->writeFloatValue('rowNumber', $this->getRowNumber());
        $writer->writeFloatValue('sourceLine', $this->getSourceLine());
        $writer->writeStringValue('value', $this->getValue());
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
     * Sets the category property value. The category property
     * @param RecordImportPreviewError_category|null $value Value to set for the category property.
    */
    public function setCategory(?RecordImportPreviewError_category $value): void {
        $this->category = $value;
    }

    /**
     * Sets the code property value. The code property
     * @param string|null $value Value to set for the code property.
    */
    public function setCode(?string $value): void {
        $this->code = $value;
    }

    /**
     * Sets the field property value. The field property
     * @param string|null $value Value to set for the field property.
    */
    public function setField(?string $value): void {
        $this->field = $value;
    }

    /**
     * Sets the message property value. The message property
     * @param string|null $value Value to set for the message property.
    */
    public function setMessage(?string $value): void {
        $this->message = $value;
    }

    /**
     * Sets the rowNumber property value. The rowNumber property
     * @param float|null $value Value to set for the rowNumber property.
    */
    public function setRowNumber(?float $value): void {
        $this->rowNumber = $value;
    }

    /**
     * Sets the sourceLine property value. The sourceLine property
     * @param float|null $value Value to set for the sourceLine property.
    */
    public function setSourceLine(?float $value): void {
        $this->sourceLine = $value;
    }

    /**
     * Sets the value property value. The value property
     * @param string|null $value Value to set for the value property.
    */
    public function setValue(?string $value): void {
        $this->value = $value;
    }

}
