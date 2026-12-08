<?php

namespace MarketCanopy\Sdk\Client\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class FieldInputConfig implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $autocomplete The autocomplete property
    */
    private ?string $autocomplete = null;
    
    /**
     * @var FieldBooleanLabels|null $booleanLabels For input.type='boolean' only. Controls display labels while storing true/false values.
    */
    private ?FieldBooleanLabels $booleanLabels = null;
    
    /**
     * @var array<string>|null $fileTypes For input.type=file
    */
    private ?array $fileTypes = null;
    
    /**
     * @var string|null $hint The hint property
    */
    private ?string $hint = null;
    
    /**
     * @var string|null $mask The mask property
    */
    private ?string $mask = null;
    
    /**
     * @var float|null $max The max property
    */
    private ?float $max = null;
    
    /**
     * @var float|null $maxFiles The maxFiles property
    */
    private ?float $maxFiles = null;
    
    /**
     * @var float|null $maxLength The maxLength property
    */
    private ?float $maxLength = null;
    
    /**
     * @var float|null $min The min property
    */
    private ?float $min = null;
    
    /**
     * @var float|null $minChars For input.type='search' (minimum characters before search triggers)
    */
    private ?float $minChars = null;
    
    /**
     * @var float|null $minLength The minLength property
    */
    private ?float $minLength = null;
    
    /**
     * @var string|null $placeholder The placeholder property
    */
    private ?string $placeholder = null;
    
    /**
     * @var string|null $placeholderOption Placeholder text shown as the first disabled option for select/radio/multi-select inputs. E.g., "Select an option" or "Choose a state".
    */
    private ?string $placeholderOption = null;
    
    /**
     * @var string|null $prefix The prefix property
    */
    private ?string $prefix = null;
    
    /**
     * @var float|null $rows The rows property
    */
    private ?float $rows = null;
    
    /**
     * @var string|null $source For input.type='search'
    */
    private ?string $source = null;
    
    /**
     * @var float|null $step The step property
    */
    private ?float $step = null;
    
    /**
     * @var string|null $suffix The suffix property
    */
    private ?string $suffix = null;
    
    /**
     * @var FieldInputConfig_type|null $type The type property
    */
    private ?FieldInputConfig_type $type = null;
    
    /**
     * Instantiates a new FieldInputConfig and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
        $this->setMinChars(2);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return FieldInputConfig
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): FieldInputConfig {
        return new FieldInputConfig();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the autocomplete property value. The autocomplete property
     * @return string|null
    */
    public function getAutocomplete(): ?string {
        return $this->autocomplete;
    }

    /**
     * Gets the booleanLabels property value. For input.type='boolean' only. Controls display labels while storing true/false values.
     * @return FieldBooleanLabels|null
    */
    public function getBooleanLabels(): ?FieldBooleanLabels {
        return $this->booleanLabels;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'autocomplete' => fn(ParseNode $n) => $o->setAutocomplete($n->getStringValue()),
            'booleanLabels' => fn(ParseNode $n) => $o->setBooleanLabels($n->getObjectValue([FieldBooleanLabels::class, 'createFromDiscriminatorValue'])),
            'fileTypes' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setFileTypes($val);
            },
            'hint' => fn(ParseNode $n) => $o->setHint($n->getStringValue()),
            'mask' => fn(ParseNode $n) => $o->setMask($n->getStringValue()),
            'max' => fn(ParseNode $n) => $o->setMax($n->getFloatValue()),
            'maxFiles' => fn(ParseNode $n) => $o->setMaxFiles($n->getFloatValue()),
            'maxLength' => fn(ParseNode $n) => $o->setMaxLength($n->getFloatValue()),
            'min' => fn(ParseNode $n) => $o->setMin($n->getFloatValue()),
            'minChars' => fn(ParseNode $n) => $o->setMinChars($n->getFloatValue()),
            'minLength' => fn(ParseNode $n) => $o->setMinLength($n->getFloatValue()),
            'placeholder' => fn(ParseNode $n) => $o->setPlaceholder($n->getStringValue()),
            'placeholderOption' => fn(ParseNode $n) => $o->setPlaceholderOption($n->getStringValue()),
            'prefix' => fn(ParseNode $n) => $o->setPrefix($n->getStringValue()),
            'rows' => fn(ParseNode $n) => $o->setRows($n->getFloatValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getStringValue()),
            'step' => fn(ParseNode $n) => $o->setStep($n->getFloatValue()),
            'suffix' => fn(ParseNode $n) => $o->setSuffix($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getEnumValue(FieldInputConfig_type::class)),
        ];
    }

    /**
     * Gets the fileTypes property value. For input.type=file
     * @return array<string>|null
    */
    public function getFileTypes(): ?array {
        return $this->fileTypes;
    }

    /**
     * Gets the hint property value. The hint property
     * @return string|null
    */
    public function getHint(): ?string {
        return $this->hint;
    }

    /**
     * Gets the mask property value. The mask property
     * @return string|null
    */
    public function getMask(): ?string {
        return $this->mask;
    }

    /**
     * Gets the max property value. The max property
     * @return float|null
    */
    public function getMax(): ?float {
        return $this->max;
    }

    /**
     * Gets the maxFiles property value. The maxFiles property
     * @return float|null
    */
    public function getMaxFiles(): ?float {
        return $this->maxFiles;
    }

    /**
     * Gets the maxLength property value. The maxLength property
     * @return float|null
    */
    public function getMaxLength(): ?float {
        return $this->maxLength;
    }

    /**
     * Gets the min property value. The min property
     * @return float|null
    */
    public function getMin(): ?float {
        return $this->min;
    }

    /**
     * Gets the minChars property value. For input.type='search' (minimum characters before search triggers)
     * @return float|null
    */
    public function getMinChars(): ?float {
        return $this->minChars;
    }

    /**
     * Gets the minLength property value. The minLength property
     * @return float|null
    */
    public function getMinLength(): ?float {
        return $this->minLength;
    }

    /**
     * Gets the placeholder property value. The placeholder property
     * @return string|null
    */
    public function getPlaceholder(): ?string {
        return $this->placeholder;
    }

    /**
     * Gets the placeholderOption property value. Placeholder text shown as the first disabled option for select/radio/multi-select inputs. E.g., "Select an option" or "Choose a state".
     * @return string|null
    */
    public function getPlaceholderOption(): ?string {
        return $this->placeholderOption;
    }

    /**
     * Gets the prefix property value. The prefix property
     * @return string|null
    */
    public function getPrefix(): ?string {
        return $this->prefix;
    }

    /**
     * Gets the rows property value. The rows property
     * @return float|null
    */
    public function getRows(): ?float {
        return $this->rows;
    }

    /**
     * Gets the source property value. For input.type='search'
     * @return string|null
    */
    public function getSource(): ?string {
        return $this->source;
    }

    /**
     * Gets the step property value. The step property
     * @return float|null
    */
    public function getStep(): ?float {
        return $this->step;
    }

    /**
     * Gets the suffix property value. The suffix property
     * @return string|null
    */
    public function getSuffix(): ?string {
        return $this->suffix;
    }

    /**
     * Gets the type property value. The type property
     * @return FieldInputConfig_type|null
    */
    public function getType(): ?FieldInputConfig_type {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('autocomplete', $this->getAutocomplete());
        $writer->writeObjectValue('booleanLabels', $this->getBooleanLabels());
        $writer->writeCollectionOfPrimitiveValues('fileTypes', $this->getFileTypes());
        $writer->writeStringValue('hint', $this->getHint());
        $writer->writeStringValue('mask', $this->getMask());
        $writer->writeFloatValue('max', $this->getMax());
        $writer->writeFloatValue('maxFiles', $this->getMaxFiles());
        $writer->writeFloatValue('maxLength', $this->getMaxLength());
        $writer->writeFloatValue('min', $this->getMin());
        $writer->writeFloatValue('minChars', $this->getMinChars());
        $writer->writeFloatValue('minLength', $this->getMinLength());
        $writer->writeStringValue('placeholder', $this->getPlaceholder());
        $writer->writeStringValue('placeholderOption', $this->getPlaceholderOption());
        $writer->writeStringValue('prefix', $this->getPrefix());
        $writer->writeFloatValue('rows', $this->getRows());
        $writer->writeStringValue('source', $this->getSource());
        $writer->writeFloatValue('step', $this->getStep());
        $writer->writeStringValue('suffix', $this->getSuffix());
        $writer->writeEnumValue('type', $this->getType());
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
     * Sets the autocomplete property value. The autocomplete property
     * @param string|null $value Value to set for the autocomplete property.
    */
    public function setAutocomplete(?string $value): void {
        $this->autocomplete = $value;
    }

    /**
     * Sets the booleanLabels property value. For input.type='boolean' only. Controls display labels while storing true/false values.
     * @param FieldBooleanLabels|null $value Value to set for the booleanLabels property.
    */
    public function setBooleanLabels(?FieldBooleanLabels $value): void {
        $this->booleanLabels = $value;
    }

    /**
     * Sets the fileTypes property value. For input.type=file
     * @param array<string>|null $value Value to set for the fileTypes property.
    */
    public function setFileTypes(?array $value): void {
        $this->fileTypes = $value;
    }

    /**
     * Sets the hint property value. The hint property
     * @param string|null $value Value to set for the hint property.
    */
    public function setHint(?string $value): void {
        $this->hint = $value;
    }

    /**
     * Sets the mask property value. The mask property
     * @param string|null $value Value to set for the mask property.
    */
    public function setMask(?string $value): void {
        $this->mask = $value;
    }

    /**
     * Sets the max property value. The max property
     * @param float|null $value Value to set for the max property.
    */
    public function setMax(?float $value): void {
        $this->max = $value;
    }

    /**
     * Sets the maxFiles property value. The maxFiles property
     * @param float|null $value Value to set for the maxFiles property.
    */
    public function setMaxFiles(?float $value): void {
        $this->maxFiles = $value;
    }

    /**
     * Sets the maxLength property value. The maxLength property
     * @param float|null $value Value to set for the maxLength property.
    */
    public function setMaxLength(?float $value): void {
        $this->maxLength = $value;
    }

    /**
     * Sets the min property value. The min property
     * @param float|null $value Value to set for the min property.
    */
    public function setMin(?float $value): void {
        $this->min = $value;
    }

    /**
     * Sets the minChars property value. For input.type='search' (minimum characters before search triggers)
     * @param float|null $value Value to set for the minChars property.
    */
    public function setMinChars(?float $value): void {
        $this->minChars = $value;
    }

    /**
     * Sets the minLength property value. The minLength property
     * @param float|null $value Value to set for the minLength property.
    */
    public function setMinLength(?float $value): void {
        $this->minLength = $value;
    }

    /**
     * Sets the placeholder property value. The placeholder property
     * @param string|null $value Value to set for the placeholder property.
    */
    public function setPlaceholder(?string $value): void {
        $this->placeholder = $value;
    }

    /**
     * Sets the placeholderOption property value. Placeholder text shown as the first disabled option for select/radio/multi-select inputs. E.g., "Select an option" or "Choose a state".
     * @param string|null $value Value to set for the placeholderOption property.
    */
    public function setPlaceholderOption(?string $value): void {
        $this->placeholderOption = $value;
    }

    /**
     * Sets the prefix property value. The prefix property
     * @param string|null $value Value to set for the prefix property.
    */
    public function setPrefix(?string $value): void {
        $this->prefix = $value;
    }

    /**
     * Sets the rows property value. The rows property
     * @param float|null $value Value to set for the rows property.
    */
    public function setRows(?float $value): void {
        $this->rows = $value;
    }

    /**
     * Sets the source property value. For input.type='search'
     * @param string|null $value Value to set for the source property.
    */
    public function setSource(?string $value): void {
        $this->source = $value;
    }

    /**
     * Sets the step property value. The step property
     * @param float|null $value Value to set for the step property.
    */
    public function setStep(?float $value): void {
        $this->step = $value;
    }

    /**
     * Sets the suffix property value. The suffix property
     * @param string|null $value Value to set for the suffix property.
    */
    public function setSuffix(?string $value): void {
        $this->suffix = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param FieldInputConfig_type|null $value Value to set for the type property.
    */
    public function setType(?FieldInputConfig_type $value): void {
        $this->type = $value;
    }

}
